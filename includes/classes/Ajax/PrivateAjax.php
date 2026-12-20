<?php


declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\Config\App;
use GDPlayer\Model\LoadBalancer;
use GDPlayer\Model\Video;
use GDPlayer\Model\VideoAlternative;
use GDPlayer\Model\VideoSource;
use GDPlayer\Service\InstanceCache;
use GDPlayer\Service\SystemInfo;
use Psr\Http\Message\ServerRequestInterface;
final class PrivateAjax extends\GDPlayer\Helper\AjaxHelper {
    private const MESSAGE_CACHE_CLEAR_FAIL = 'The cache failed to clear or does not exist';
    private const MESSAGE_CACHE_CLEAR_SUCCESS = 'The cache has been cleared successfully';
    private LoadBalancer $lb;
    private VideoAlternative $vAlt;
    private VideoSource $vSources;
    private Video $videos;
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->videos = new Video();
        $this->vAlt = new VideoAlternative();
        $this->vSources = new VideoSource();
        $this->lb = new LoadBalancer();
    }
    public function __debugInfo(): array {
        return App::info();
    }
    protected function clearLoadBalancer(): string {
        if (!\isLoadBalancer()) {
            return $this->toJson(0, self::MESSAGE_CACHE_CLEAR_FAIL, array());
        }
        $dataLB = $this->lb->setCriteria('link', BASE_URL)->getOne(array('id'));
        if (!empty($dataLB['id'])) {
            return $this->toJson(1, self::MESSAGE_CACHE_CLEAR_SUCCESS, array('clear_video_sources' => $this->vSources->setCriteria('sid', $dataLB['id'])->delete(), 'clear_video_files' => \deleteDir(App::CACHE_PATH . 'files/')));
        }
        return $this->toJson(0, self::MESSAGE_CACHE_CLEAR_FAIL, array());
    }
    protected function clearVideoCache(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_CACHE_CLEAR_FAIL);
        }
        $data = $this->videos->setCriteria('id', $this->data['id'])->getOne(array('host', 'host_id'));
        if (empty($data)) {
            return $this->toJson(1, self::MESSAGE_CACHE_CLEAR_SUCCESS);
        }
        $cleared = array('clear_video_sources' => $this->vSources->setMultiCriteria(array(array('host', $data['host'], '='), array('host_id', $data['host_id'], '=', 'AND')))->delete(), 'clear_video_player' => InstanceCache::deleteItemsByTags(array(App::OPTIONS_TAG, App::PLAYER_CONFIG_TAG, 'filesize')));
        $deleteAlt = array();
        $list = $this->vAlt->setCriteria('vid', $this->data['id'])->get(array('host', 'host_id'));
        foreach($list as $dt) {
            $deleteAlt[] = $this->vSources->setMultiCriteria(array(array('host', $dt['host'], '='), array('host_id', $dt['host_id'], '=', 'AND')))->delete();
        }
        $cleared['clear_alternative_sources'] = \in_array(true, $deleteAlt, true);
        return $this->toJson(1, self::MESSAGE_CACHE_CLEAR_SUCCESS, $cleared);
    }
    protected function serverStatus(): string {
        $group = (string)($this->data['group'] ?? '');
        $cacheKey = 'server-status-group-' . $group;
        $cache = InstanceCache::getItem($cacheKey);
        if ($cache?->isHit()) {
            return $this->toJson(1, '', $cache->get());
        }
        $sysInfo = new SystemInfo();
        switch($group) {
            case '1':
                $data = $sysInfo->getOSInfo();
                break;
            case '2':
                $data = array('ram' => $sysInfo->getRamUsage());
                break;
            case '3':
                $data = array('disk' => $sysInfo->getDiskUsage());
                break;
            case '4':
                $data = array('services' => $sysInfo->getServices());
                break;
            default:
                $data = array();
                break;
        }
        $cache?->set($data)->expiresAfter(DB_CACHE_TIMEOUT);
        InstanceCache::save($cache);
        return $this->toJson(1, '', $data);
    }
    public function response(): string {
        if ($this->isAdmin) {
            return $this->createJsonResponse($this->loadAction($this));
        }
        return $this->createJsonResponse($this->notAuthorize());
    }
}
