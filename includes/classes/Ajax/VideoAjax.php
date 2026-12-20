<?php
/* Deobfuscated with Pyxsoft Anti Malware - https://www.pyxsoft.com */

declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\Config\App;
use GDPlayer\Core\Hosting;
use GDPlayer\External\Maxmind;
use GDPlayer\Helper\MiscHelper;
use GDPlayer\Helper\SourceHelper;
use GDPlayer\Model\Subtitle;
use GDPlayer\Model\SubtitleManager;
use GDPlayer\Model\Video;
use GDPlayer\Model\VideoAlternative;
use GDPlayer\Model\ViewVideo;
use GDPlayer\Service\Upload;
use Psr\Http\Message\ServerRequestInterface;
final class VideoAjax extends\GDPlayer\Helper\AjaxHelper {
    private const MESSAGE_POSTER_REMOVE_FAIL = 'The poster failed to remove';
    private const MESSAGE_POSTER_REMOVE_SUCCESS = 'The poster has been successfully removed';
    private const MESSAGE_SUBTITLE_DELETE_FAIL = 'The subtitle failed to remove';
    private const MESSAGE_SUBTITLE_DELETE_SUCCESS = 'The subtitle has been successfully removed';
    private const MESSAGE_SUBTITLE_NOT_FOUND = 'The subtitle was not found';
    private const MESSAGE_SUBTITLE_UPDATE_FAIL = 'The subtitle file failed to update';
    private const MESSAGE_SUBTITLE_UPDATE_SUCCESS = 'The subtitle file has been successfully updated';
    private const MESSAGE_SUBTITLE_UPLOAD_FAIL = 'The subtitle file failed to upload';
    private const MESSAGE_SUBTITLE_UPLOAD_SUCCESS = 'The subtitle file has been successfully uploaded';
    private const MESSAGE_SUBTITLE_URL_INVALID = 'The subtitle URL is invalid';
    private const MESSAGE_VIDEO_DELETE_FAIL = 'The video failed to delete';
    private const MESSAGE_VIDEO_DELETE_SUCCESS = 'The video has been successfully deleted';
    private const MESSAGE_VIDEO_NOT_FOUND = 'The video was not found';
    private const MESSAGE_VIDEO_RENAME_EMPTY = 'The video title is invalid';
    private const MESSAGE_VIDEO_SAVE_FAIL = 'The new video failed to save';
    private const MESSAGE_VIDEO_SAVE_SUCCESS = 'The new video has been saved successfully';
    private const MESSAGE_VIDEO_UPDATE_FAIL = 'The video failed to update';
    private const MESSAGE_VIDEO_UPDATE_SUCCESS = 'The video has been successfully updated';
    private Hosting $hosting;
    private Subtitle $sub;
    private SubtitleManager $subMan;
    private VideoAlternative $vAlt;
    private Video $videos;
    private ViewVideo $vwVideo;
    protected array $listColumns = array('id', 'title', 'host', 'slug', 'status', 'dmca', 'id', 'views', 'name', 'created', 'updated', 'poster', 'host_id');
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->hosting = new Hosting();
        $this->sub = new Subtitle();
        $this->subMan = new SubtitleManager();
        $this->videos = new Video();
        $this->vAlt = new VideoAlternative();
        $this->vwVideo = new ViewVideo();
    }
    public function __debugInfo(): array {
        return App::info();
    }
    private function createDataList(array $list = array()): array {
        if (empty($list)) {
            return array();
        }
        $result = array();
        $e = BASE_URL . ($this->config->get('slug_embed') ?? 'e');
        $d = BASE_URL . ($this->config->get('slug_download') ?? 'd');
        $i = $this->config->get('iframe_code');
        if (!\is_string($i) || empty($i)) {
            $iframe = '<iframe frameborder="0" width="640" height="320" src="%s" allowfullscreen></iframe>';
        } else {
            $iframe = $i;
        }
        $iframe = \str_replace('{embed_url}', '%s', $iframe);
        foreach($list as $dt) {
            $newData = $dt;
            $newData['DT_RowId'] = $dt['id'];
            $newData['title'] = \sanitizeHtml($dt['title']);
            $newData['poster'] = \rawurldecode($dt['poster']);
            $newData['poster_url'] = MiscHelper::posterParser($newData['poster']);
            $newData['link'] = $this->hosting->setHost($dt['host'])->setID($dt['host_id'])->getDownloadLink();
            $slug = $dt['slug'];
            if (empty($dt['slug'])) {
                $slug = \createSlug();
                $this->videos->setCriteria('id', $dt['id'])->update(array('slug' => $slug));
                $newData['slug'] = $slug;
            }
            $newData['slug'] = $slug;
            $embedUrl = $e . App::SLASH . $slug;
            $newData['actions']['download'] = $d . App::SLASH . $slug;
            $newData['actions']['embed'] = $embedUrl;
            $newData['actions']['embed_code'] = \sanitizeHtml(\createIframe($embedUrl, $dt['title']));
            $result[] = $newData;
        }
        return $result;
    }
    private static function createSearchTitle(string $title = ''): array {
        $title = \sanitizeHtml($title);
        $queries = array('`host` = ?', '`host_id` = ?', '`title` = ?', '`title` LIKE ?');
        $params = array($title, $title, $title, $title . '%');
        $titles = \array_values(\array_filter(\explode(' ', $title)));
        if (\count($titles) > 1) {
            foreach($titles as $tt) {
                $queries[] = '`title` LIKE ?';
                $params[] = $tt . '%';
            }
        }
        $queries[] = '`vw_videos`.id IN (SELECT DISTINCT va.vid FROM `tb_videos_alternatives` va
        WHERE va.`host` = ? OR va.`host_id` = ?
        OR va.`host` LIKE ? OR va.`host_id` LIKE ?)';
        $params[] = $title;
        $params[] = $title;
        $params[] = $title . '%';
        $params[] = $title . '%';
        return array('sql' => '`vw_videos`.id IN (SELECT DISTINCT va.vid FROM `tb_videos_alternatives` va
        WHERE va.`host` = ? OR va.`host_id` = ?
        OR va.`host` LIKE ? OR va.`host_id` LIKE ?)', 'params' => $params);
    }
    protected function delete(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_VIDEO_NOT_FOUND);
        }
        $deleted = $this->tableValidation($this->data['id'], 'id', $this->videos)->delete();
        return $this->toJson((int)$deleted, $deleted ? self::MESSAGE_VIDEO_DELETE_SUCCESS : self::MESSAGE_VIDEO_DELETE_FAIL);
    }
    protected function deleteByHostnames(): string {
        if (!$this->isAdmin || empty($this->data['hostnames'])) {
            return $this->toJson(0, self::MESSAGE_VIDEO_DELETE_FAIL);
        }
        $deleted = array();
        foreach($this->data['hostnames'] as $hostname) {
            $deleted[] = $this->videos->setCriteria('host', $hostname)->delete();
        }
        $isDeleted = \in_array(true, $deleted, true);
        return $this->toJson((int)$isDeleted, $isDeleted ? self::MESSAGE_VIDEO_DELETE_SUCCESS : self::MESSAGE_VIDEO_DELETE_FAIL);
    }
    protected function deleteSubtitle(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_SUBTITLE_DELETE_FAIL);
        }
        $deleted = $this->tableValidation($this->data['id'], 'id', $this->sub)->delete();
        return $this->toJson((int)$deleted, $deleted ? self::MESSAGE_SUBTITLE_DELETE_SUCCESS : self::MESSAGE_SUBTITLE_DELETE_FAIL);
    }
    protected function dmcaTakedown(): string {
        if (empty($this->data['id']) || !isset($this->data['takedown']) || !$this->isAdmin) {
            return $this->toJson(0, self::MESSAGE_VIDEO_UPDATE_FAIL);
        }
        $updated = $this->tableValidation($this->data['id'], 'id', $this->videos)->update(array('dmca' => (int)$this->data['takedown'], 'updated' => \time()));
        return $this->toJson((int)$updated, $updated ? self::MESSAGE_VIDEO_UPDATE_SUCCESS : self::MESSAGE_VIDEO_UPDATE_FAIL);
    }
    protected function editSubtitle(): string {
        if (!empty($this->data['editSubId'])) {
            return $this->editSubtitleValidation($this->data['editSubType'] ?? 'url');
        }
        return $this->toJson(0, self::MESSAGE_SUBTITLE_NOT_FOUND);
    }
    protected function editSubtitleValidation(string $type = ''): string {
        $lang = $this->data['editSubLang'] ?? 'Unknown CC';
        if ($type === 'url' && \validateUrl($this->data['editSubURL'])) {
            $updated = $this->tableValidation($this->data['editSubId'], 'id', $this->sub)->update(array('link' => $this->data['editSubURL'], 'language' => $lang, 'updated' => \time()));
            if ($updated) {
                $result = $this->toJson(1, self::MESSAGE_SUBTITLE_UPDATE_SUCCESS, array('id' => $this->data['editSubId'], 'lang' => $lang, 'sub' => $this->data['editSubURL']));
            } else {
                $result = $this->toJson(0, self::MESSAGE_SUBTITLE_UPDATE_FAIL);
            }
            return $result;
        }
        if (!($type === 'file' && !empty($this->files['editSubFile']))) {
            return $this->toJson(0, self::MESSAGE_SUBTITLE_URL_INVALID);
        }
        $result = $this->toJson(0, self::MESSAGE_SUBTITLE_UPLOAD_FAIL);
        $subtitleFile = Upload::uploadSubtitleFile($this->files['editSubFile']);
        if ($subtitleFile) {
            $basename = \basename($subtitleFile);
            $filesize = \filesize($subtitleFile) ?: 0;
            $subtitleUrl = App::SUBTITLES_BASEURL . $basename;
            $updated = $this->tableValidation($this->data['editSubId'], 'id', $this->sub)->update(array('link' => $subtitleUrl, 'language' => $lang));
            if ($updated) {
                $time = \time();
                $this->subMan->insert(array('file_name' => $basename, 'file_size' => $filesize, 'file_type' => SourceHelper::getRealMimeType($subtitleFile), 'language' => $lang, 'created' => $time, 'updated' => $time, 'uid' => $this->currentUser['id'] ?? '0', 'host' => BASE_URL));
                $result = $this->toJson(1, self::MESSAGE_SUBTITLE_UPLOAD_SUCCESS, array('id' => $this->data['editSubId'], 'lang' => $lang, 'sub' => $subtitleUrl));
            }
        }
        return $result;
    }
    protected function getAlternatives(): string {
        if (empty($this->data['id'])) {
            return $this->notValid();
        }
        $hosts = array();
        $getVideo = $this->tableValidation($this->data['id'], 'id', $this->videos)->getOne(array('host', 'host_id'));
        if (!empty($getVideo)) {
            $this->hosting->setHost($getVideo['host']);
            $this->hosting->setID($getVideo['host_id']);
            $hosts[] = array('host' => $getVideo['host'], 'url' => $this->hosting->getDownloadLink());
        }
        $getVideoAlt = $this->vAlt->setCriteria('vid', $this->data['id'])->get(array('host', 'host_id'));
        foreach($getVideoAlt as $dt) {
            $this->hosting->setHost($dt['host']);
            $this->hosting->setID($dt['host_id']);
            $hosts[] = array('host' => $dt['host'], 'url' => $this->hosting->getDownloadLink());
        }
        return $this->toJson(1, 'OK', $hosts);
    }
    protected function getServer(): string {
        if (empty($this->data['id'])) {
            return $this->notAuthorize();
        }
        $id = $this->data['id'];
        $token = $this->security->encryptURL((new Maxmind())->getIP());
        $useTitleAsSlug = \validateBoolean($this->data['useTitleAsSlug'] ?? false);
        $uid = $this->currentUser['id'] ?? '0';
        $hosts = array();
        $qry = array();
        $qry['saved'] = true;
        $qry['token'] = $token;
        $qry['useTitleAsSlug'] = $useTitleAsSlug;
        if (\is_numeric($id)) {
            $data = $this->videos->setCriteria('id', $id)->getOne(array('uid', 'host'));
            if (!empty($data['host'])) {
                $hosts[] = $data['host'];
            }
            if (!empty($data['uid'])) {
                $uid = $data['uid'];
            }
            $qry['source'] = 'db';
            $qry['id'] = $id;
            $qry['uid'] = $uid;
            $alternatives = \array_column($this->vAlt->setCriteria('vid', $id)->get(array('host')), 'host');
            $hosts = array(...$hosts, ...$alternatives);
        } elseif(\validateUrl($id)) {
            $this->hosting->setURL($id);
            $id = $this->hosting->getID();
            $host = $this->hosting->getHost();
            $hosts[] = $host;
            $qry['host'] = $host;
            $qry['id'] = $id;
            $qry['uid'] = $this->currentUser['id'] ?? '0';
        }
        if (empty($qry['id'])) {
            return $this->toJson(0, self::MESSAGE_VIDEO_NOT_FOUND);
        }
        $baseURL = \getLoadBalancerRand();
        $apiUrl = $baseURL . 'api/?';
        $apiUrl .= $this->security->encryptURL(\http_build_query($qry));
        $apiUrl .= '-,' . $this->security->encryptURL('kntlMmkLuCoeg');
        return $this->toJson(1, 'OK', $apiUrl);
    }
    protected function getSubtitles(): string {
        if (empty($this->data['id'])) {
            return $this->notValid();
        }
        $data = array();
        $list = $this->tableValidation($this->data['id'], 'vid', $this->sub)->get(array('id', 'language', 'link'));
        foreach($list as $dt) {
            if (\validateUrl($dt['link'])) {
                $data[] = array('name' => $dt['language'], 'url' => $dt['link']);
            } else {
                $link = \decode($dt['link']);
                if ($link) {
                    $this->tableValidation($this->data['id'], 'vid', $this->sub)->update(array('link' => $link));
                    $data[] = array('name' => $dt['language'], 'url' => $link);
                }
            }
        }
        return $this->toJson(1, 'OK', $data);
    }
    protected function removePoster(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_VIDEO_NOT_FOUND);
        }
        $updated = false;
        $getVideo = $this->tableValidation($this->data['id'], 'id', $this->videos)->getOne(array('poster'));
        if (!empty($getVideo)) {
            if (!\validateUrl($getVideo['poster'])) {
                @\unlink(App::IMAGES_PATH . $getVideo['poster']);
            }
            $updated = $this->tableValidation($this->data['id'], 'id', $this->videos)->update(array('poster' => ''));
        }
        return $this->toJson((int)$updated, $updated ? self::MESSAGE_POSTER_REMOVE_SUCCESS : self::MESSAGE_POSTER_REMOVE_FAIL);
    }
    protected function rename(): string {
        if (empty($this->data['name'])) {
            return $this->toJson(0, self::MESSAGE_VIDEO_RENAME_EMPTY);
        }
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_VIDEO_NOT_FOUND);
        }
        $updated = $this->videos->setCriteria('id', $this->data['id'])->update(array('title' => $this->data['name'], 'updated' => \time()));
        if ($updated) {
            $result = $this->toJson(1, self::MESSAGE_VIDEO_UPDATE_SUCCESS);
        } else {
            $result = $this->toJson(0, self::MESSAGE_VIDEO_UPDATE_FAIL);
        }
        return $result;
    }
    protected function renameMulti(): string {
        \parse_str($this->data['data'] ?? '', $input);
        $input = \array_filter($input, fn($val, $key) => \is_string($val) && \is_string($key), \ARRAY_FILTER_USE_BOTH);
        if (empty($input) || empty($input['ids'])) {
            return $this->toJson(0, self::MESSAGE_VIDEO_RENAME_EMPTY);
        }
        $updated = array();
        $searchX = $input['renameReplaceX'] ?? '';
        $replaceY = $input['renameReplaceY'] ?? '';
        $ids = \array_map(trim(...), \explode(',', $input['ids']));
        $videos = $this->videos->getWhereIn('id', $ids, array('id', 'title'));
        foreach($videos as $dt) {
            $title = $input['renamePrefix'] . $dt['title'];
            $title .= $input['renamePostfix'];
            $title = \strtr($title, array($searchX => $replaceY));
            $updated[] = $this->videos->setCriteria('id', $dt['id'])->update(array('title' => $title, 'updated' => \time()));
        }
        $isUpdated = \in_array(true, $updated, true);
        return $this->toJson((int)$isUpdated, $isUpdated ? self::MESSAGE_VIDEO_UPDATE_SUCCESS : self::MESSAGE_VIDEO_UPDATE_FAIL);
    }
    protected function searchSubtitles(): string {
        $result = array();
        $this->subMan->setLimit(0, 10);
        if (!($this->isAdmin)) {
            $this->subMan->setCriteria('uid', $this->currentUser['id'] ?? '0');
        }
        if (!empty($this->data['q'])) {
            $this->data['q'] .= '%';
            if ($this->isAdmin) {
                $this->subMan->setCriteria('file_name', $this->data['q'], 'LIKE');
            } else {
                $this->subMan->setCriteria('file_name', $this->data['q'], 'LIKE', 'AND');
            }
            $this->subMan->setCriteria('language', $this->data['q'], 'LIKE', 'OR');
        }
        $list = $this->subMan->get(array('file_name', 'host', 'language'));
        foreach($list as $dt) {
            $host = \rtrim(MiscHelper::replaceURLScheme($dt['host']), App::SLASH);
            $result[] = array('id' => $dt['file_name'], 'label' => $dt['language'], 'value' => $host . '/uploads/subtitles/' . $dt['file_name']);
        }
        return $this->toCustomJson($result);
    }
    protected function updateStatus(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_VIDEO_NOT_FOUND);
        }
        $updated = $this->tableValidation($this->data['id'], 'id', $this->videos)->update(array('status' => empty($this->data['sources']) ? 1 : 0));
        return $this->toJson((int)$updated, $updated ? self::MESSAGE_VIDEO_SAVE_SUCCESS : self::MESSAGE_VIDEO_SAVE_FAIL);
    }
    public function list(): string {
        if ($this->currentUser === null) {
            return $this->createJsonResponse($this->toDataTablesJson());
        }
        $qry = $this->extractDatatablesQry($this->data, $this->listColumns, 'updated', 'desc');
        $qry['orderDir'] = \sanitizeHtml($this->data['order'][0]['dir'] ?? 'ASC');
        $sql = 'SELECT `id`,
    `title`,
    `host`,
    `status`,
    `dmca`,
    `views`,
    `name`,
    `created`,
    `updated`,
    `poster`,
    `host_id`,
    `slug`,
    EXISTS
(SELECT 1
FROM `tb_videos_alternatives` `alt`
WHERE (`alt`.`vid` = `vw_videos`.`id`)) AS `has_alt`,
    EXISTS
(SELECT 1
FROM `tb_subtitles` `sub`
WHERE (`sub`.`vid` = `vw_videos`.`id`)) AS `has_sub`
FROM
(SELECT `v`.`id`,
        `v`.`title`,
        `v`.`host`,
        `v`.`host_id`,
        `v`.`uid`,
        `v`.`created`,
        `v`.`updated`,
        `v`.`poster`,
        `v`.`status`,
        `v`.`views`,
        `v`.`dmca`,
        `v`.`slug`,
        `u`.`name`
FROM `tb_videos` `v`
JOIN `tb_users` `u` ON `u`.`id` = `v`.`uid`) `vw_videos`
WHERE';
        $params = array();
        $sqlNum = 'SELECT COUNT(*) AS jml
FROM
(SELECT `v`.`id`,
        `v`.`title`,
        `v`.`host`,
        `v`.`host_id`,
        `v`.`uid`,
        `v`.`created`,
        `v`.`updated`,
        `v`.`poster`,
        `v`.`status`,
        `v`.`views`,
        `v`.`dmca`,
        `v`.`slug`,
        `u`.`name`
FROM `tb_videos` `v`
JOIN `tb_users` `u` ON `u`.`id` = `v`.`uid`) `vw_videos`
WHERE';
        if ($this->isAdmin && !empty($this->data['uid'])) {
            $uid = (int)$this->data['uid'];
            $sql .= ' `uid` = ?';
            $sqlNum .= ' `uid` = ?';
            $params[] = $uid;
        } elseif(!$this->isAdmin) {
            $sql .= ' `uid` = ?';
            $sqlNum .= ' `uid` = ?';
            $params[] = $this->currentUser['id'] ?? '0';
        }
        if (!empty($qry['search'])) {
            $searchQuery = self::createSearchTitle($qry['search']);
            $sqlSearch = \sprintf(' AND (%s OR `id` = ? OR `host` LIKE ? OR `host_id` LIKE ?
                OR `name` LIKE ? OR `poster` LIKE ? OR `slug` LIKE ?)', $searchQuery['sql']);
            $sql .= $sqlSearch;
            $sqlNum .= $sqlSearch;
            $params = array(...$params, ...$searchQuery['params']);
            $params[] = $qry['search'];
            $likeSearch = $qry['search'] . '%';
            $params[] = $likeSearch;
            $params[] = $likeSearch;
            $params[] = $likeSearch;
            $params[] = $likeSearch;
            $params[] = $likeSearch;
        }
        if (isset($this->data['status']) && $this->data['status'] !== 'null') {
            $sql .= ' AND `status` = ?';
            $sqlNum .= ' AND `status` = ?';
            $params[] = (int)$this->data['status'];
        }
        if (isset($this->data['dmca']) && $this->data['dmca'] !== 'null') {
            $sql .= ' AND `dmca` = ?';
            $sqlNum .= ' AND `dmca` = ?';
            $params[] = (int)$this->data['dmca'];
        }
        $sqlOrder = \sprintf(' ORDER BY %s %s', $qry['orderBy'], $qry['orderDir']);
        if (isset($this->data['pupular']) && \validateBoolean($this->data['pupular'])) {
            $sqlOrder = ' ORDER BY views DESC';
        } elseif(isset($this->data['recent']) && \validateBoolean($this->data['recent'])) {
            $sqlOrder = ' ORDER BY created DESC';
        }
        $sql .= $sqlOrder;
        $sql .= \sprintf(' LIMIT %d, %d', $qry['start'], $qry['length']);
        $replace = array('WHERE AND' => 'WHERE', 'WHERE ORDER' => 'ORDER', 'WHERE LIMIT' => 'LIMIT');
        $sql = \rtrim(\strtr($sql, $replace), ' WHERE');
        $stmt = $this->vwVideo->rawSelect($sql, $params);
        $fetchAllData = array();
        if ($stmt) {
            $fetchAllData = $stmt->fetchAll();
            $stmt->closeCursor();
        }
        $stmt = null;
        $data = $this->createDataList($fetchAllData);
        $sql = \rtrim(\strtr($sqlNum, $replace), ' WHERE');
        $stmt = $this->vwVideo->rawSelect($sql, $params);
        $filtered = 0;
        if ($stmt) {
            $filtered = (int)$stmt->fetchColumn();
            $stmt->closeCursor();
        }
        $stmt = null;
        return $this->createJsonResponse($this->toDataTablesJson($data, $this->videos->getTotalRows(), $filtered));
    }
    public function response(): string {
        return $this->defaultResponse($this);
    }
}
