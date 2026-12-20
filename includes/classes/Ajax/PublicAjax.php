<?php


declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\Config\App;
use GDPlayer\Core\Core;
use GDPlayer\Core\Hosting;
use GDPlayer\External\GoogleDriveRestAPI;
use GDPlayer\External\Maxmind;
use GDPlayer\Helper\MiscHelper;
use GDPlayer\Model\GDriveAuth;
use GDPlayer\Model\LoadBalancer;
use GDPlayer\Model\Stat;
use GDPlayer\Model\StatUA;
use GDPlayer\Model\Subtitle;
use GDPlayer\Model\SubtitleManager;
use GDPlayer\Model\User;
use GDPlayer\Model\Video;
use GDPlayer\Model\VideoAlternative;
use GDPlayer\Model\VideoSource;
use GDPlayer\Service\Upload;
use Psr\Http\Message\ServerRequestInterface;
use Sqids\Sqids;
final class PublicAjax extends\GDPlayer\Helper\AjaxHelper {
    private const MESSAGE_CACHE_CLEAR_FAIL = 'Failed to clear the cache of the video or the video does not exist';
    private const MESSAGE_CACHE_CLEAR_SUCCESS = 'The video cache cleared successfully';
    private const MESSAGE_CREATE_PLAYER_FAIL = 'Insert the video URL first';
    private const MESSAGE_EMAIL_EXIST = 'The email address is already registered';
    private const MESSAGE_FEATURE_DISABLE = 'This feature is disabled';
    private const MESSAGE_GDRIVE_BYPASS_FAIL = 'Cannot bypass the file, try later';
    private const MESSAGE_GDRIVE_BYPASS_SUCCESS = 'The file has been successfully bypassed';
    private const MESSAGE_STAT_FAIL = 'Total daily visits have been exceeded';
    private const MESSAGE_STAT_SUCCESS = 'Total daily visits successfully created';
    private const MESSAGE_USERNAME_EXIST = 'The username is already registered';
    private const MESSAGE_VIDEO_SAVE_FAIL = 'The new video failed to save';
    private const MESSAGE_VIDEO_SAVE_SUCCESS = 'The new video has been saved successfully';
    private LoadBalancer $balancer;
    private Core $core;
    private string $downloadSlug = 'd';
    private string $embed2Slug = 'r';
    private string $embedSlug = 'e';
    private GoogleDriveRestAPI $gdAPINew;
    private GDriveAuth $gdAuth;
    private Hosting $hosting;
    private Stat $stats;
    private StatUA $statsUA;
    private Subtitle $sub;
    private SubtitleManager $subMan;
    private User $users;
    private VideoAlternative $vAlt;
    private VideoSource $vSources;
    private Video $videos;
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->core = new Core();
        $this->gdAPINew = new GoogleDriveRestAPI();
        $this->hosting = new Hosting();
        $this->gdAuth = new GDriveAuth();
        $this->balancer = new LoadBalancer();
        $this->stats = new Stat();
        $this->statsUA = new StatUA();
        $this->sub = new Subtitle();
        $this->subMan = new SubtitleManager();
        $this->users = new User();
        $this->videos = new Video();
        $this->vAlt = new VideoAlternative();
        $this->vSources = new VideoSource();
        $this->downloadSlug = (string)($this->config->get('slug_download') ?? 'd');
        $this->embedSlug = (string)($this->config->get('slug_embed') ?? 'e');
        $this->embed2Slug = (string)($this->config->get('slug_request') ?? 'd');
    }
    public function __debugInfo(): array {
        return App::info();
    }
    private function saveBulkSubtitles(int $vid = 0, array $tracks = array()): int {
        $result = 0;
        if (empty($vid) || empty($tracks)) {
            return 0;
        }
        $time = \time();
        foreach($tracks as $tr) {
            if (\validateUrl($tr['file'])) {
                $sid = (int)$this->sub->insert(array('link' => $tr['file'], 'language' => $tr['label'], 'vid' => $vid, 'created' => $time, 'updated' => $time, 'uid' => $this->currentUser['id'] ?? '0'));
                if ($sid > 0) {
                    $result++;
                }
            }
        }
        return $result;
    }
    private function saveStat(int $videoId = 0, int $currentViews = 0): int {
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $max = $this->config->get('visit_counter');
        if (empty($max)) {
            $max = 1;
        }
        $getUA = $this->statsUA->setCriteria('ua', $ua)->getOne('id');
        if (empty($getUA)) {
            $savedId = $this->statsUA->insert(array('ua' => $ua));
            $uaId = $savedId ? (int)$savedId : 0;
        } else {
            $uaId = $getUA['id'];
        }
        $mx = new Maxmind();
        $clientIp = $mx->getIP();
        $ipInfo = $mx->getASNInfo($clientIp);
        $created = \time();
        $num = $this->stats->setMultiCriteria(array(array('ip', $clientIp), array('vid', $videoId, '=', 'AND'), array('created', $created, '>=', 'AND')))->getNumRows();
        if (!($num < $max)) {
            return 0;
        }
        $this->videos->setCriteria('id', $videoId)->update(array('views' => $currentViews + 1));
        return (int)$this->stats->insert(array('vid' => $videoId, 'ip' => $clientIp, 'ua' => $uaId, 'created' => $created, 'asn' => $ipInfo['autonomous_system_number'] ?? null, 'country' => $ipInfo['country']['code'] ?? null));
    }
    protected function checkEmail(string $email = ''): string {
        $this->users->setCriteria('email', $email, '=');
        if (isset($this->currentUser['id'])) {
            $this->users->setCriteria('id', $this->currentUser['id'], '<>', 'AND');
        }
        if (!$this->users->hasData()) {
            return $this->toJson(1);
        }
        return $this->toJson(0, self::MESSAGE_EMAIL_EXIST);
    }
    protected function checkUsername(string $username = ''): string {
        $this->users->setCriteria('user', $username, '=');
        if (isset($this->currentUser)) {
            $this->users->setCriteria('id', $this->currentUser['id'], '<>', 'AND');
        }
        if (!$this->users->hasData()) {
            return $this->toJson(1);
        }
        return $this->toJson(0, self::MESSAGE_USERNAME_EXIST);
    }
    protected function clearVideoCache(): string {
        if (empty($this->data['data'])) {
            return $this->toJson(0, self::MESSAGE_CACHE_CLEAR_FAIL, array());
        }
        $videoList = array();
        $qry = MiscHelper::decryptData($this->data['data']);
        $alt = (int)($qry['alt'] ?? -1);
        if ($alt > 0) {
            $videoList[] = $this->vAlt->setCriteria('id', $qry['alt'])->getOne('host,host_id');
        }
        if (!empty($qry['source'])) {
            $videoList[] = $this->videos->setCriteria('id', $qry['id'])->getOne('host,host_id');
        }
        if (!empty($qry['host']) && !empty($qry['id'])) {
            if (\validateUrl($qry['id'])) {
                $this->hosting->setURL(\sanitizeUrl($qry['id']));
                $videoList[] = array('host' => $this->hosting->getHost(), 'host_id' => $this->hosting->getID());
            } else {
                $videoList[] = array('host' => $qry['host'], 'host_id' => $qry['id']);
            }
        }
        $videoList = \array_filter($videoList);
        $cleared = array();
        foreach($videoList as $dt) {
            $cleared['clear_video_sources'] = $this->vSources->setCriteria('host', $dt['host'])->setCriteria('host_id', $dt['host_id'], '=', 'AND')->delete();
        }
        return $this->toJson(1, self::MESSAGE_CACHE_CLEAR_SUCCESS, $cleared);
    }
    protected function createPlayer(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(1, self::MESSAGE_CREATE_PLAYER_FAIL);
        }
        $qry = array();
        $this->hosting->setURL(\sanitizeUrl($this->data['id']));
        $qry['host'] = $this->hosting->getHost();
        $qry['id'] = $this->hosting->getID();
        if (!empty($this->data['aid'])) {
            $this->hosting->setURL(\sanitizeUrl($this->data['aid']));
            $qry['ahost'] = $this->hosting->getHost();
            $qry['aid'] = \rawurldecode($this->hosting->getID());
        }
        $subtitlesUrls = array();
        $subtitlesLabelsUrls = array();
        $saveSubtitles = $this->subMan->saveMultipleSubtitlesUrls2();
        if (!empty($saveSubtitles)) {
            $subtitlesUrls = \array_column($saveSubtitles, 'file');
            $subtitlesLabelsUrls = \array_column($saveSubtitles, 'label');
        }
        $subtitlesFiles = array();
        $subtitlesLabelsFiles = array();
        $uploadSubtitles = $this->subMan->uploadMultipleSubtitlesFiles2();
        if (!empty($uploadSubtitles)) {
            $subtitlesFiles = \array_column($uploadSubtitles, 'file');
            $subtitlesLabelsFiles = \array_column($uploadSubtitles, 'label');
        }
        $qry['sub'] = array(...$subtitlesFiles, ...$subtitlesUrls);
        $qry['lang'] = array(...$subtitlesLabelsFiles, ...$subtitlesLabelsUrls);
        if (isset($this->data['subs']) && \validateUrl($this->data['subs'])) {
            $qry['subs'] = $this->data['subs'];
        }
        $qry['poster'] = '';
        if (!empty($this->files['poster-file']['tmp_name'][0])) {
            $posterFile = Upload::uploadPoster($this->files['poster-file']);
            if ($posterFile) {
                $qry['poster'] = \basename($posterFile);
            }
        } elseif(!empty($this->data['poster'])) {
            $qry['poster'] = \sanitizeUrl($this->data['poster']);
        }
        if (isset($this->currentUser['id']) && \is_numeric($this->currentUser['id'])) {
            $qry['uid'] = (new Sqids())->encode(array((int)$this->currentUser['id']));
        }
        $qs = \buildQueryNoIndex($qry);
        $qryEncoded = $this->security->encryptURL($qs);
        $embedUrl = BASE_URL . $this->embedSlug . '/?' . $qryEncoded;
        return $this->toJson(1, '', array('embed_url' => $embedUrl, 'download_url' => BASE_URL . $this->downloadSlug . '/?' . $qryEncoded, 'request_url' => BASE_URL . $this->embed2Slug . '/?' . $qs, 'embed_code' => \createIframe($embedUrl)));
    }
    protected function gdriveBypassLimit(): string {
        if (!\validateBoolean($this->config->get('enable_gsharer'))) {
            return $this->toJson(0, self::MESSAGE_FEATURE_DISABLE);
        }
        $list = $this->gdAuth->setCriteria('status', 1)->get('email');
        foreach($list as $dt) {
            $this->gdAPINew->setEmail($dt['email']);
            $this->gdAPINew->setFileID($this->data['gdrive_id']);
            $file = $this->gdAPINew->copy();
            if ($file) {
                return $this->toJson(1, self::MESSAGE_GDRIVE_BYPASS_SUCCESS, array('link' => "https://drive.google.com/file/d/{$file['id']}/view", 'id' => $file['id']));
            }
        }
        return $this->toJson(0, self::MESSAGE_GDRIVE_BYPASS_FAIL);
    }
    protected function getLoadBalancerList(): string {
        $list = \array_column($this->balancer->setCriteria('status', 1)->get('link'), 'link');
        $list[] = $this->config->get('main_site') ?? '';
        return $this->toJson(1, 'OK', \array_values(\array_filter(\array_unique($list))));
    }
    protected function publicValidation(): bool {
        $withoutValidation = array('checkEmail', 'checkUsername', 'systemChecker', 'statCounter', 'getLoadBalancerList');
        $withRecaptchaValidation = array('createPlayer', 'gdriveBypassLimit');
        if (\in_array($this->action, $withoutValidation, true) || \in_array($this->action, $withRecaptchaValidation, true) && \recaptchaValidation($this->data['g-recaptcha-response'] ?? '')) {
            return true;
        }
        if (!empty($this->token) && \str_contains($this->token, '-,')) {
            $ex = \explode('-,', $this->token);
            $this->token = $ex[0];
        }
        return $this->currentUser ? true : \corsPolicyValidation($this->token);
    }
    protected function saveBulkProcess(): string {
        $offset = (int)($this->data['offset'] ?? 0);
        $total = (int)($this->data['total'] ?? 0);
        $time = \time();
        $dataResult = array('id' => 0, 'has_sub' => false, 'has_alt' => false, 'title' => '', 'image' => '', 'poster' => '', 'created' => $time, 'status' => 1, 'actions' => array(), 'slug' => '');
        $result = array('data' => $dataResult, 'offset' => $offset, 'next' => $offset + 1, 'total' => $total);
        if ($this->currentUser === null || empty($this->data['data']) || !\validateUrl($this->data['data']) || empty($total)) {
            return $this->toJson(0, self::MESSAGE_VIDEO_SAVE_FAIL, $result);
        }
        $dataResult['link'] = $this->data['data'];
        $this->hosting->setURL(\sanitizeUrl($this->data['data']));
        $host = $this->hosting->getHost();
        $hostId = $this->hosting->getID();
        $this->core->setQuery(array('host' => $host, 'id' => $hostId));
        $dataVideo = $this->core->getResult();
        $status = !empty($dataVideo['sources']) ? 0 : 1;
        $title = $dataVideo['title'] ?? '';
        $poster = $dataVideo['image'] ?? '';
        $dataResult['host'] = $host;
        $dataResult['host_id'] = $hostId;
        $dataResult['poster'] = $poster;
        $dataResult['status'] = $status;
        $dataResult['title'] = $title;
        $slug = \validateBoolean($this->data['useTitle']) && !empty($title) ? \slugify($title) : \randomString();
        $slug = \createSlug(\strlen($slug), $slug);
        $dataResult['slug'] = $slug;
        $vid = $this->videos->insert(array('title' => $title, 'host' => $host, 'host_id' => $hostId, 'uid' => $this->currentUser['id'] ?? '0', 'poster' => $poster, 'created' => $time, 'updated' => $time, 'status' => $status, 'views' => 0, 'dmca' => 0, 'slug' => $slug));
        if (!$vid) {
            return $this->toJson(0, self::MESSAGE_VIDEO_SAVE_FAIL, $result);
        }
        $dataResult['id'] = $vid;
        $dataResult['has_sub'] = $this->saveBulkSubtitles((int)$vid, $dataVideo['tracks']) > 0;
        $mainUrl = $this->config->get('main_site') ?? BASE_URL;
        $embedUrl = $mainUrl . $this->embedSlug . App::SLASH . $slug;
        $dataResult['actions'] = array('embed' => $embedUrl, 'download' => $mainUrl . $this->downloadSlug . App::SLASH . $slug, 'embed_code' => \sanitizeHtml(\createIframe($embedUrl, $title)));
        return $this->toJson(1, self::MESSAGE_VIDEO_SAVE_SUCCESS, array('data' => $dataResult, 'offset' => $offset, 'next' => $offset + 1, 'total' => $total));
    }
    protected function statCounter(): string {
        if (empty($this->data['data'])) {
            return $this->toJson(0, self::MESSAGE_STAT_FAIL, false);
        }
        $videoInfo = array();
        $qry = MiscHelper::decryptData($this->data['data']);
        $alt = (int)($qry['alt'] ?? -1);
        $columns = array('id', 'views');
        if (isset($qry['source'])) {
            $videoInfo = $this->videos->setCriteria('id', $qry['id'])->getOne($columns);
        } elseif($alt > 0) {
            $altData = $this->vAlt->setCriteria('vid', $qry['alt'])->getOne('vid');
            if (!empty($altData['vid'])) {
                $videoInfo = $this->videos->setCriteria('id', $altData['vid'])->getOne($columns);
            }
        } else {
            $newQry = array('host' => '', 'id' => '');
            if (isset($qry['id']) && \validateUrl($qry['id'])) {
                $this->hosting->setURL(\sanitizeUrl($qry['id']));
                $newQry['host'] = $this->hosting->getHost();
                $newQry['id'] = $this->hosting->getID();
            } elseif(!empty($qry['id'])) {
                $newQry['host'] = $qry['host'];
                $newQry['id'] = $qry['id'];
            }
            $videoInfo = $this->videos->setMultiCriteria(array(array('host', $newQry['host'], '='), array('host_id', $newQry['id'], '=', 'AND')))->getOne($columns);
        }
        $statId = 0;
        if (!empty($videoInfo)) {
            $statId = $this->saveStat($videoInfo['id'], $videoInfo['views']);
        }
        if (!($statId > 0)) {
            return $this->toJson(0, self::MESSAGE_STAT_FAIL, 0);
        }
        return $this->toJson(1, self::MESSAGE_STAT_SUCCESS, $statId);
    }
    public function response(): string {
        if ($this->publicValidation()) {
            return $this->createJsonResponse($this->loadAction($this));
        }
        return $this->createJsonResponse($this->notAuthorize());
    }
}
