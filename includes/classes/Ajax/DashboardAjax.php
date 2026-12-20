<?php
/* By andyaxceldcc code 

declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\Config\App;
use GDPlayer\Core\Hosting;
use GDPlayer\Model\GDriveAuth;
use GDPlayer\Model\LoadBalancer;
use GDPlayer\Model\Stat;
use GDPlayer\Model\Video;
use GDPlayer\Model\VideoSource;
use GDPlayer\Service\InstanceCache;
use Psr\Http\Message\ServerRequestInterface;
use UAParser\Parser;
final class DashboardAjax extends\GDPlayer\Helper\AjaxHelper {
    private LoadBalancer $balancer;
    private string $baseUrl = '';
    private array $createdSql = array();
    private string $filter = 'today';
    private Hosting $hosting;
    private string $slugDownload = '';
    private string $slugEmbed = '';
    private Stat $stat;
    private string $userTimezone = 'UTC';
    private VideoSource $vSources;
    private Video $videos;
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->hosting = new Hosting();
        $this->balancer = new LoadBalancer();
        $this->stat = new Stat();
        $this->videos = new Video();
        $this->vSources = new VideoSource();
        $config = $this->config->getMulti(array('main_site', 'slug_embed', 'slug_download', 'vw_views_version'));
        $this->baseUrl = !empty($config['main_site']) ? $config['main_site'] : BASE_URL;
        $this->slugDownload = !empty($config['slug_download']) ? $config['slug_download'] : 'd';
        $this->slugEmbed = !empty($config['slug_embed']) ? $config['slug_embed'] : 'e';
        $appTimezone = $this->config->get('timezone') ?? 'UTC';
        $this->userTimezone = !empty($this->data['timezone']) ? $this->data['timezone'] : $appTimezone;
        \date_default_timezone_set($this->userTimezone);
        $dateTime = new \DateTimeImmutable();
        $today = $dateTime->modify('today')->setTime(0, 0)->getTimestamp();
        $yesterday = $dateTime->modify('yesterday')->setTime(0, 0)->getTimestamp();
        $thisMonth = \strtotime(\date('Y-m') . '-01 00:00:00');
        $thisYear = \strtotime(\date('Y') . '-01-01 00:00:00');
        $lastSaturday = $dateTime->modify('last saturday')->setTime(0, 0)->getTimestamp();
        $lastSunday = $dateTime->modify('last sunday')->setTime(0, 0)->getTimestamp();
        $lastMonth = $dateTime->modify('first day of last month')->setTime(0, 0)->getTimestamp();
        $lastDayLastMonth = $dateTime->modify('last day of last month')->setTime(0, 0)->getTimestamp();
        $last7days = $dateTime->modify('-7 days')->setTime(0, 0)->getTimestamp();
        $last30days = $dateTime->modify('-30 days')->setTime(0, 0)->getTimestamp();
        $last60days = $dateTime->modify('-60 days')->setTime(0, 0)->getTimestamp();
        $last3months = $dateTime->modify('first day of -3 months')->setTime(0, 0)->getTimestamp();
        $last6months = $dateTime->modify('first day of -6 months')->setTime(0, 0)->getTimestamp();
        $lastYear = $dateTime->modify('first day of January last year')->setTime(0, 0)->getTimestamp();
        $this->createdSql = array('today' => "s.`created` >= {$today}", 'yesterday' => "s.`created` BETWEEN {$yesterday} AND {$today}", 'this_month' => "s.`created` >= {$thisMonth}", 'this_year' => "s.`created` >= {$thisYear}", 'last_weekend' => "s.`created` BETWEEN {$lastSaturday} AND {$lastSunday}", 'last_month' => "s.`created` BETWEEN {$lastMonth} AND {$lastDayLastMonth}", '7_days' => "s.`created` >= {$last7days}", '30_days' => "s.`created` >= {$last30days}", '60_days' => "s.`created` >= {$last60days}", '3_months' => "s.`created` >= {$last3months}", '6_months' => "s.`created` >= {$last6months}", 'last_year' => "s.`created` BETWEEN {$lastYear} AND {$thisYear}");
        $range = '';
        $this->filter = $this->data['filter'] ?? 'today';
        if (\str_contains($this->filter, ' - ')) {
            list($startDate, $endDate) = \array_pad(\explode(' - ', $this->filter), 2, '');
            $startRange = \strtotime($startDate . ' 00:00:00');
            $endRange = !empty($endDate) ? \strtotime($endDate . ' 23:59:59') : \strtotime($startDate . ' 23:59:59');
            $range = "s.`created` BETWEEN {$startRange} AND {$endRange}";
        }
        if (!empty($range)) {
            $this->createdSql[$this->filter] = $range;
        }
        \date_default_timezone_set('UTC');
    }
    public function __debugInfo(): array {
        return App::info();
    }
    private static function createCacheKey(string $tag, string $sql, ?array $params = null): string {
        return $tag . \createHash(array('qry' => $sql, 'params' => $params));
    }
    private function createStatSqlWhereWithParams(): array {
        if (isset($this->createdSql[$this->filter])) {
            $sql = $this->createdSql[$this->filter];
        } else {
            $sql = $this->createdSql['today'];
        }
        $params = array();
        if ($this->isAdminShowUserData) {
            $sql .= ' AND v.`uid` = ?';
            $params[] = (int)$this->data['uid'];
        } elseif($this->isUserShowTheirData) {
            $sql .= ' AND v.`uid` = ?';
            $params[] = $this->currentUser['id'] ?? '0';
        }
        return array('sql' => $sql, 'params' => $params);
    }
    private function getPopularData(string $sql, array $params, string $tag): array {
        $list = array();
        $cacheKey = self::createCacheKey("popular-{$tag}_data_", $sql, $params);
        $cache = InstanceCache::getItem($cacheKey);
        if ($cache?->isHit()) {
            $list = $cache->get();
        } else {
            $stmt = $this->stat->rawSelect($sql, $params);
            if ($stmt) {
                $list = $stmt->fetchAll();
                $stmt->closeCursor();
            }
            $stmt = null;
            $cache?->set($list)->expiresAfter(DB_CACHE_TIMEOUT);
            InstanceCache::save($cache);
        }
        return $list;
    }
    private function getRecordsTotal(string $tag): int {
        $recordsTotal = 0;
        $sqlTotal = \sprintf('SELECT COUNT(1) FROM (
            SELECT s.`%s`, COUNT(1) AS views FROM `tb_stats` s WHERE %s GROUP BY s.`%s`
            ) AS recordsTotal', $tag, $this->createdSql[$this->filter], $tag);
        $cacheKey = self::createCacheKey("popular-{$tag}_recordsTotal_", $sqlTotal);
        $cache = InstanceCache::getItem($cacheKey);
        if ($cache?->isHit()) {
            $recordsTotal = (int)$cache->get();
        } else {
            $stmt = $this->stat->rawSelect($sqlTotal);
            if ($stmt) {
                $recordsTotal = (int)$stmt->fetchColumn();
                $stmt->closeCursor();
            }
            $stmt = null;
            $cache?->set($recordsTotal)->expiresAfter(DB_CACHE_TIMEOUT);
            InstanceCache::save($cache);
        }
        return $recordsTotal;
    }
    private function getVideoList(string $sql, ?array $params, string $tag): array {
        $cacheKey = self::createCacheKey("{$tag}-videos_", $sql, $params);
        $cache = InstanceCache::getItem($cacheKey);
        if ($cache?->isHit()) {
            return $cache->get();
        }
        $data = $this->getVideoListFromDB($sql, $params);
        $cache?->set($data)->expiresAfter(DB_CACHE_TIMEOUT);
        InstanceCache::save($cache);
        return $data;
    }
    private function getVideoListFromDB(string $sql, ?array $params): array {
        $data = array();
        $model = \str_contains($sql, 'FROM `vw_videos`') ? $this->videos : $this->stat;
        $stmt = $model->rawSelect($sql, $params);
        $list = array();
        if ($stmt) {
            $list = $stmt->fetchAll();
            $stmt->closeCursor();
        }
        $stmt = null;
        foreach($list as $row) {
            $dt = $row;
            $dt['has_alt'] = ($row['has_alt'] ?? 0) > 0;
            $dt['has_sub'] = ($row['has_sub'] ?? 0) > 0;
            $dt['link'] = $this->hosting->setHost($row['host'])->setID($row['host_id'])->getDownloadLink();
            $embedUrl = $this->baseUrl . $this->slugEmbed . App::SLASH . $row['slug'];
            $dt['actions'] = array('embed' => \sanitizeUrl($embedUrl), 'download' => \sanitizeUrl($this->baseUrl . $this->slugDownload . App::SLASH . $row['slug']), 'embed_code' => \sanitizeHtml(\createIframe($embedUrl, $dt['title'])));
            $data[] = $dt;
        }
        return $data;
    }
    private function statsHelper(): array {
        $whereHelper = $this->createStatSqlWhereWithParams();
        $sqlWhere = "WHERE {$whereHelper['sql']}";
        $params = $whereHelper['params'];
        $start = (int)($this->data['start'] ?? 0);
        $sqlOrder = " ORDER BY views DESC LIMIT {$start}, 10";
        return array('sqlWhere' => $sqlWhere, 'sqlParams' => $params, 'sqlOrder' => $sqlOrder);
    }
    protected function popularASN(): string {
        $helper = $this->statsHelper();
        $sql = 'SELECT s.`asn` AS id, a.`name` AS `name`, COUNT(1) AS views FROM `tb_stats` s LEFT JOIN `tb_maxmind_asn` a ON a.`id` = s.`asn` ' . $helper['sqlWhere'] . ' GROUP BY s.`asn` HAVING COUNT(*) > 0' . $helper['sqlOrder'];
        $data = $this->getPopularData($sql, $helper['sqlParams'], 'asn');
        $recordsTotal = $this->getRecordsTotal('asn');
        return $this->createJsonResponse($this->toDataTablesJson($data, $recordsTotal, $recordsTotal));
    }
    protected function popularBrowsers(): string {
        $helper = $this->statsHelper();
        $sql = 'SELECT ua.`ua` AS ua_name, COUNT(1) AS views FROM `tb_stats` s LEFT JOIN `tb_stats_ua` ua ON ua.`id` = s.`ua` ' . $helper['sqlWhere'] . ' GROUP BY s.`ua` HAVING COUNT(*) > 0' . $helper['sqlOrder'];
        $data = array();
        $list = $this->getPopularData($sql, $helper['sqlParams'], 'browsers');
        $parser = Parser::create();
        foreach($list as $row) {
            $uaInfo = $parser->parse($row['ua_name']);
            $data[] = array('ua_name' => $row['ua_name'], 'views' => (int)$row['views'], 'name' => $uaInfo->ua->toString(), 'device' => $uaInfo->device->toString(), 'os' => $uaInfo->os->family);
        }
        $recordsTotal = $this->getRecordsTotal('ua');
        return $this->createJsonResponse($this->toDataTablesJson($data, $recordsTotal, $recordsTotal));
    }
    protected function popularCountries(): string {
        $helper = $this->statsHelper();
        $sql = 'SELECT s.`country` AS `name`, COUNT(1) AS views FROM `tb_stats` s ' . $helper['sqlWhere'] . ' GROUP BY s.`country` HAVING COUNT(*) > 0' . $helper['sqlOrder'];
        $data = $this->getPopularData($sql, $helper['sqlParams'], 'countries');
        $recordsTotal = $this->getRecordsTotal('country');
        return $this->createJsonResponse($this->toDataTablesJson($data, $recordsTotal, $recordsTotal));
    }
    protected function popularVideos(): string {
        $sql = 'SELECT v.`id`,v.`title`,v.`host`,v.`host_id`,v.`slug`,v.`name`,v.`created`,v.`has_alt`,';
        $sql .= 'COUNT(1) AS views FROM `tb_stats` s LEFT JOIN `vw_videos` v ON v.`id` = s.`vid` WHERE ';
        $whereHelper = $this->createStatSqlWhereWithParams();
        $sql .= $whereHelper['sql'];
        $params = $whereHelper['params'];
        $sql .= ' GROUP BY s.`vid`,v.`id`,v.`title`,v.`host`,v.`host_id`,v.`slug`,v.`name`,v.`created`, v.has_alt';
        $sql .= ' ORDER BY views DESC LIMIT 10;';
        $data = $this->getVideoList($sql, $params, 'popular');
        $recordsTotal = \count($data);
        return $this->createJsonResponse($this->toDataTablesJson($data, $recordsTotal, $recordsTotal));
    }
    protected function recentVideos(): string {
        $sql = 'SELECT `id`,
            `title`,
            `host`,
            `host_id`,
            `slug`,
            `name`,
            `created`,
            `views`,
            `slug`,
            exists
        (SELECT 1
        FROM `tb_videos_alternatives` `alt`
        WHERE (`alt`.`vid` = `vw_videos`.`id`)) AS `has_alt`
        FROM
        (SELECT `v`.`id`,
                `v`.`title`,
                `v`.`host`,
                `v`.`host_id`,
                `v`.`slug`,
                `v`.`created`,
                `v`.`views`,
                `v`.`uid`,
                `u`.`name`
        FROM `tb_videos` `v`
        JOIN `tb_users` `u` ON `u`.`id` = `v`.`uid`) `vw_videos`';
        $params = array();
        if ($this->isAdminShowUserData) {
            $sql .= ' WHERE `uid` = ?';
            $params[] = (int)$this->data['uid'];
        } elseif($this->isUserShowTheirData) {
            $sql .= ' WHERE `uid` = ?';
            $params[] = $this->currentUser['id'] ?? '0';
        }
        $sql .= ' ORDER BY `created` DESC LIMIT 10;';
        $data = $this->getVideoList($sql, $params, 'recent');
        $recordsTotal = \count($data);
        return $this->createJsonResponse($this->toDataTablesJson($data, $recordsTotal, $recordsTotal));
    }
    protected function serversStatus(): string {
        if (!$this->isAdmin) {
            return $this->notAuthorize();
        }
        $result = array();
        $result['Main Server'] = $this->vSources->setCriteria('sid', 0)->setCriteria('sid', null, '=', 'OR')->getNumRows();
        $list = $this->balancer->setCriteria('status', 1)->get(array('id', 'name'));
        foreach($list as $dt) {
            $result[$dt['name']] = $this->vSources->setCriteria('sid', $dt['id'])->getNumRows();
        }
        return $this->toJson(1, '', $result);
    }
    protected function videosStatus(): string {
        $sqlParams = array();
        $sql = 'SELECT COUNT(CASE WHEN `status` = 0 THEN 1 END) AS good, ';
        $sql .= 'COUNT(CASE WHEN `status` = 1 THEN 1 END) AS broken, ';
        $sql .= 'COUNT(CASE WHEN `status` = 2 THEN 1 END) AS warning, ';
        $sql .= 'COUNT(CASE WHEN `id` > 0 THEN 1 END) AS total FROM `tb_videos`';
        if ($this->isAdminShowUserData) {
            $sql .= ' WHERE uid = ?;';
            $sqlParams[] = (int)$this->data['uid'];
        } elseif($this->isUserShowTheirData) {
            $sql .= ' WHERE uid = ?;';
            $sqlParams[] = $this->currentUser['id'] ?? '0';
        }
        $result = array();
        $cacheKey = self::createCacheKey('videos-status_', $sql, $sqlParams);
        $cache = InstanceCache::getItem($cacheKey);
        if ($cache?->isHit()) {
            $result = $cache->get();
        } else {
            $good = 0;
            $broken = 0;
            $warning = 0;
            $total = 0;
            $stmt = $this->videos->rawSelect($sql, $sqlParams);
            $data = array();
            if ($stmt) {
                $data = $stmt->fetch();
                $stmt->closeCursor();
            }
            $stmt = null;
            if (!empty($data)) {
                $data = \array_map(intval(...), $data);
                $good = $data['good'];
                $broken = $data['broken'];
                $warning = $data['warning'];
                $total = $data['total'];
            }
            $result['total_videos'] = $total;
            $result['total_servers'] = $this->balancer->getTotalRows();
            $result['total_gdrives'] = (new GDriveAuth())->getTotalRows();
            $result['good'] = $good;
            $result['broken'] = $broken;
            $result['warning'] = $warning;
            $cache?->set($result)->expiresAfter(DB_CACHE_TIMEOUT);
            InstanceCache::save($cache);
        }
        return $this->toJson(1, '', $result);
    }
    protected function views(): string {
        $sql = 'SELECT COUNT(1) AS `value`, s.`created` FROM `tb_stats` s ';
        $sql .= '';
        $whereHelper = $this->createStatSqlWhereWithParams();
        $sql .= "WHERE {$whereHelper['sql']}";
        $params = $whereHelper['params'];
        $sql .= ' GROUP BY s.`created`';
        $cacheKey = self::createCacheKey('views_', $sql, $params);
        $cache = InstanceCache::getItem($cacheKey);
        if ($cache?->isHit()) {
            return $this->toJson(1, 'OK', $cache->get());
        }
        \date_default_timezone_set($this->userTimezone);
        $newList = array();
        $extractHelper = array();
        $stmt = $this->stat->rawSelect($sql, $params);
        $list = array();
        if ($stmt) {
            $list = $stmt->fetchAll();
            $stmt->closeCursor();
        }
        $stmt = null;
        foreach($list as $row) {
            $date = \date('Y-m-d', $row['created']);
            if (isset($extractHelper[$date])) {
                $extractHelper[$date] += $row['value'];
            } else {
                $extractHelper[$date] = $row['value'];
            }
            $newList[$date] = array(\strtotime($date), $extractHelper[$date]);
        }
        $result = \array_values($newList);
        $cache?->set($result)->expiresAfter(DB_CACHE_TIMEOUT);
        InstanceCache::save($cache);
        \date_default_timezone_set('UTC');
        return $this->toJson(1, 'OK', $result);
    }
    public function response(): string {
        return $this->defaultResponse($this);
    }
}
