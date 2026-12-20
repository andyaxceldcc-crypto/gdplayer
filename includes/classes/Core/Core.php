<?php
/* Deobfuscated with Pyxsoft Anti Malware - https://www.pyxsoft.com */

declare(strict_types = 1) ;
namespace GDPlayer\Core;
use GDPlayer\Config\App;
use GDPlayer\Config\BinFile;
use GDPlayer\External\Maxmind;
use GDPlayer\Helper\CoreHelper;
use GDPlayer\Model\LoadBalancer;
use GDPlayer\Model\VideoSource;
use GDPlayer\Service\InstanceCache;
final class Core {
    private BinFile $binConfig;
    private string $clientIp = '';
    private array $criteriaArray = array();
    private string $email = '';
    private bool $isDownloadable = false;
    private LoadBalancer $lb;
    private array $resultFormat = array('sources' => array(), 'tracks' => array(), 'referer' => '', 'title' => '', 'email' => '', 'image' => '', 'cookies' => array(), 'filmstrip' => '', 'clientip' => '');
    private ?int $serverId = null;
    private string $serverIp = '';
    private string $userAgent = USER_AGENT;
    private string $userLanguage = App::ACCEPT_LANGUAGE;
    private string $vHost = 'direct';
    private string $vID = '';
    private VideoSource $vSources;
    public function __construct(array $query = array()) {
        \session_write_close();
        $this->binConfig = new BinFile();
        $this->vSources = new VideoSource();
        $this->lb = new LoadBalancer();
        $this->clientIp = (new Maxmind())->getIP();
        $dataLB = $this->lb->setCriteria('link', BASE_URL)->getOne(array('id'));
        $this->serverId = isset($dataLB['id']) ? (int)$dataLB['id'] : null;
        if (!empty($query)) {
            $this->setQuery($query);
        }
    }
    public function __debugInfo(): array {
        return App::info();
    }
    private function filterDataSources(): array {
        $videoSources = $this->getDataSources();
        if (empty($videoSources['data'])) {
            $this->vSources->setMultiCriteria($this->criteriaArray)->delete();
            return array();
        }
        $data = \customJsonDecode($videoSources['data']);
        if (!empty($data['sources'])) {
            if (\isGoogleHls($this->vHost) && !empty($data['sources'][0]['type']) && !\str_contains($data['sources'][0]['type'], 'mp4') && !empty($this->criteriaArray)) {
                $this->vSources->setMultiCriteria($this->criteriaArray)->delete();
            }
            return $data;
        }
        $this->vSources->setMultiCriteria($this->criteriaArray)->delete();
        return array();
    }
    private function getBrowserInfo(): void {
        if (\in_array($this->vHost, \directHosts(), true)) {
            $this->userLanguage = \getBrowserLanguage();
            $this->userAgent = \getBrowserUserAgent();
        }
    }
    private function getOriginalSources(): array {
        $result = $this->resultFormat;
        $classHost = \ucfirst($this->vHost);
        $className = "GDPlayer\\Hosting\\{$classHost}";
        if (\class_exists($className) && \is_subclass_of($className, CoreHelper::class, true)) {
            $class = new $className($this->vID);
            $class->setHost($classHost)->setDownloadable($this->isDownloadable)->setEmail($this->email);
            $sources = $class->getSources();
            if (!empty($sources)) {
                $this->serverIp = $class->getNetworkInterface();
                $result = array('sources' => $sources, 'tracks' => $class->getTracks(), 'referer' => $class->getReferer(), 'title' => $class->getTitle(), 'email' => $class->getEmail(), 'image' => $class->getImage(), 'cookies' => $class->getCookies(), 'filmstrip' => $class->getFilmstrip(), 'clientip' => $this->clientIp);
            }
        }
        return $result;
    }
    public function getDataSources(): array {
        $this->getBrowserInfo();
        $this->criteriaArray = array(array('host', $this->vHost, '='), array('host_id', $this->vID, '=', 'AND'), array('expired', \time(), '>', 'AND'), array('dl', (int)$this->isDownloadable, '=', 'AND'), array('ua', $this->userAgent, '=', 'AND'), array('lang', $this->userLanguage, '=', 'AND'));
        if (!empty($this->serverId)) {
            $this->criteriaArray[] = array('sid', $this->serverId, '=', 'AND');
        }
        if (\in_array($this->vHost, \directHosts(), true)) {
            $this->criteriaArray[] = array('cip', $this->clientIp, '=', 'AND');
        }
        return $this->vSources->setMultiCriteria($this->criteriaArray)->setOrderBy('id', 'DESC')->getOne(array('data', 'lang', 'ua', 'created', 'expired'));
    }
    public function getResult(): array {
        $this->getBrowserInfo();
        $dataSources = $this->filterDataSources();
        if (!empty($dataSources)) {
            return $dataSources;
        }
        $originalSources = $this->getOriginalSources();
        if (!empty($originalSources['sources'])) {
            $time = \time();
            $this->vSources->insert(array('host' => $this->vHost, 'host_id' => $this->vID, 'data' => \json_encode($originalSources), 'dl' => (int)$this->isDownloadable, 'sid' => $this->serverId, 'created' => $time, 'expired' => $time + $this->getTimeout($this->vHost), 'ua' => $this->userAgent, 'lang' => \substr($this->userLanguage, 0, 50), 'cip' => $this->clientIp, 'ip' => $this->serverIp));
        }
        return $originalSources;
    }
    public function getTimeout(string $host = 'gdrive'): int {
        $cache = InstanceCache::getItem('timeout-host_' . $host);
        if ($cache?->isHit()) {
            return (int)$cache->get();
        }
        $expires = $this->binConfig->getTimeoutHosts();
        $expiresKeys = \array_keys($expires);
        $expKey = \array_search($host, \array_column($expires, 0), true);
        $expKey = $expKey !== false ? $expiresKeys[$expKey] : '3-hour';
        list($expNum, $expUnit) = \sscanf($expKey, '%f-%s') ?: array(3, 'hour');
        $timeUnits = array('day' => 86400, 'month' => 2592000, 'year' => 31104000, 'hour' => 3600, 'minute' => 60, 'second' => 1);
        $result = (int)(isset($timeUnits[$expUnit]) ? $expNum * $timeUnits[$expUnit] : 3600);
        $cache?->set($result)->addTag('timeout-hosts')->expiresAfter(CACHE_TIMEOUT);
        InstanceCache::save($cache);
        return $result;
    }
    public function setDownload(bool $isDownloadable = true): self {
        $this->isDownloadable = $isDownloadable && \in_array($this->vHost, $this->binConfig->getHLSMP4Hosts(), true);
        return $this;
    }
    public function setQuery(array $qry = array()): self {
        if (empty($qry['host']) || empty($qry['id'])) {
            return $this;
        }
        if (!empty($qry['email'])) {
            $email = \rawurldecode($qry['email']);
            $this->email = \sanitizeEmail($email);
        }
        $this->vHost = \strtr(\trim($qry['host']), array('filelions' => 'earnvids', 'vidhide' => 'earnvids', 'streamwish' => 'streamhg'));
        $this->vID = $qry['id'];
        return $this;
    }
}
