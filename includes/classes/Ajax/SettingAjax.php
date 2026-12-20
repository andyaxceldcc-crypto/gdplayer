<?php
/* Deobfuscated with Pyxsoft Anti Malware - https://www.pyxsoft.com */

declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\Config\App;
use GDPlayer\Model\TmpVideoSource;
use GDPlayer\Model\Video;
use GDPlayer\Model\VideoSource;
use GDPlayer\Presentation\HTML;
use GDPlayer\Service\Background;
use GDPlayer\Service\HeadlessChrome;
use GDPlayer\Service\InstanceCache;
use Psr\Http\Message\ServerRequestInterface;
final class SettingAjax extends\GDPlayer\Helper\AjaxHelper {
    private const MESSAGE_BLACKLIST_FAIL = 'The blacklisted videos failed to deactivate';
    private const MESSAGE_BLACKLIST_SUCCESS = 'The blacklisted videos have been successfully deactivated';
    private const MESSAGE_CACHE_CLEAR_FAIL = 'The cache failed to clear';
    private const MESSAGE_CACHE_CLEAR_SUCCESS = 'The cache has been cleared successfully';
    private const MESSAGE_DEPENDENCY_FAIL = 'Some php functions and applications are not enabled/installed yet';
    private const MESSAGE_DEPENDENCY_SUCCESS = 'Supported php functions and applications have been enabled/installed';
    private const MESSAGE_LICENSE_SAVE_FAIL = 'GDPlayer license failed to save';
    private const MESSAGE_LICENSE_SAVE_SUCCESS = 'GDPlayer license has been successfully saved';
    private const MESSAGE_RESET_FAIL = 'The bypassed hosts failed to reset';
    private const MESSAGE_RESET_SUCCESS = 'The bypassed hosts have been successfully reset';
    private const MESSAGE_VAST_CREATE_FAIL = 'VAST ad file failed to generate';
    private const MESSAGE_VAST_CREATE_SUCCESS = 'VAST ad file has been generated successfully';
    private const MESSAGE_VAST_DELETE_FAIL = 'The VAST ad file failed to delete';
    private const MESSAGE_VAST_DELETE_SUCCESS = 'The VAST ad file has been successfully deleted';
    private const TRUNCATE_SOURCES = 'TRUNCATE `tb_videos_sources`;';
    private const TRUNCATE_TMP = 'TRUNCATE `tmp_videos_sources`;';
    private Background $background;
    private TmpVideoSource $tmpVideos;
    private string $uploadsDir = '';
    private VideoSource $vSources;
    private Video $videos;
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->background = new Background();
        $this->tmpVideos = new TmpVideoSource();
        $this->videos = new Video();
        $this->vSources = new VideoSource();
        $this->uploadsDir = App::UPLOADS_PATH;
    }
    public function __debugInfo(): array {
        return App::info();
    }
    protected function clearAllCache(): string {
        return $this->toJson(1, self::MESSAGE_CACHE_CLEAR_SUCCESS, array('kill_background_process' => $this->background->stopDownload(), 'clear_tmp_video_sources' => $this->tmpVideos->rawQuery(self::TRUNCATE_TMP), 'clear_video_sources' => $this->vSources->rawQuery(self::TRUNCATE_SOURCES), 'clear_cache_files' => $this->deleteDir(), 'clear_cache_driver' => InstanceCache::clear()));
    }
    protected function clearLoadBalancer(): string {
        if (!empty($this->data['id'])) {
            return $this->toJson(1, self::MESSAGE_CACHE_CLEAR_SUCCESS, array('kill_background_process' => $this->background->stopDownload(), 'clear_video_sources' => $this->vSources->setCriteria('sid', $this->data['id'])->delete()));
        }
        return $this->toJson(0, self::MESSAGE_CACHE_CLEAR_FAIL, array());
    }
    protected function clearSettingsCache(): string {
        return $this->toJson(1, self::MESSAGE_CACHE_CLEAR_SUCCESS, array('clear_settings' => $this->config->clearCache(), 'clear_tmp_files' => \deleteTmpDir()));
    }
    protected function clearVideosCache(): string {
        return $this->toJson(1, self::MESSAGE_CACHE_CLEAR_SUCCESS, array('kill_background_process' => $this->background->stopDownload(), 'clear_tmp_video_sources' => $this->tmpVideos->rawQuery(self::TRUNCATE_TMP), 'clear_video_sources' => $this->vSources->rawQuery(self::TRUNCATE_SOURCES), 'clear_video_player' => InstanceCache::deleteItemsByTag('filesize'), 'clear_cache_files' => \deleteDir(App::CACHE_PATH . 'files')));
    }
    protected function clearVideosFiles(): string {
        return $this->toJson(1, self::MESSAGE_CACHE_CLEAR_SUCCESS, array('kill_background_process' => $this->background->stopDownload(), 'clear_images_files' => \deleteDir(App::SUBTITLES_PATH . 'tmp'), 'clear_subtitles_files' => \deleteDir(App::IMAGES_PATH . 'tmp'), 'clear_cache_files' => \deleteDir(App::CACHE_PATH . 'files')));
    }
    protected function createCustomVast(): string {
        if (empty($this->data['adFilename']) || empty($this->data['adClickThrough']) || empty($this->data['adMediaFile'])) {
            return $this->toJson(0, self::MESSAGE_VAST_CREATE_FAIL);
        }
        $offset = \convertToDurationTimeFormat((int)$this->data['adSkipOffset']);
        $duration = \convertToDurationTimeFormat((int)$this->data['adDuration']);
        $content = HTML::getTemplate(App::TEMPLATES_PATH . 'widget/vast.twig', array('siteName' => $this->config->get('site_name') ?? 'GDPlayer', 'adClickThrough' => $this->data['adClickThrough'], 'adMediaFile' => $this->data['adMediaFile'], 'adTitle' => $this->data['adTitle'], 'adDuration' => $duration, 'adSkipOffset' => 'skipoffset="' . $offset . '"'));
        $fileName = \pathinfo($this->data['adFilename'], \PATHINFO_FILENAME) . '.xml';
        $vastXml = BASE_URL . 'uploads/' . $fileName;
        \createDir($this->uploadsDir);
        $vastFile = $this->uploadsDir . $fileName;
        if (\file_exists($vastFile)) {
            \unlink($vastFile);
        }
        $created = \createFile($vastFile, $content);
        if (!$created) {
            return $this->toJson(0, self::MESSAGE_VAST_CREATE_FAIL);
        }
        $vastList = \customJsonDecode($this->config->get('custom_vast') ?? '[]');
        $vastList[] = $fileName;
        $this->config->save('custom_vast', \json_encode($vastList) ?: '[]');
        return $this->toJson(1, self::MESSAGE_VAST_CREATE_SUCCESS, $vastXml);
    }
    protected function deleteCustomVast(): string {
        if (empty($this->data['file_name'])) {
            return $this->toJson(0, self::MESSAGE_VAST_DELETE_FAIL);
        }
        $deleted = false;
        $fileName = \basename($this->data['file_name']);
        $vastFile = $this->uploadsDir . $fileName;
        if (\file_exists($vastFile)) {
            $deleted = \unlink($vastFile);
        }
        $updated = false;
        if ($deleted) {
            $vastList = \array_filter(\customJsonDecode($this->config->get('custom_vast') ?? '[]'), fn($vast) => !\str_contains($vast, $fileName));
            $updated = $this->config->save('custom_vast', \json_encode($vastList)) ? true : false;
        }
        return $this->toJson((int)$updated, $updated ? self::MESSAGE_VAST_DELETE_SUCCESS : self::MESSAGE_VAST_DELETE_FAIL);
    }
    protected function deleteDir(): bool {
        $deleted = array(\deleteTmpDir());
        $deleted[] = \deleteDir(App::CACHE_PATH);
        $deleted[] = \deleteDir(App::UPLOADS_PATH . 'images/tmp');
        $deleted[] = \deleteDir(App::UPLOADS_PATH . 'subtitles/tmp');
        return \in_array(true, $deleted, true);
    }
    protected function disableBlacklistedVideos(): string {
        $data = $this->config->get('word_blacklisted');
        if (!\is_string($data) || empty($data)) {
            return $this->toJson(1, self::MESSAGE_BLACKLIST_SUCCESS);
        }
        $list = \array_values(\array_unique(\array_filter(\explode('
', \str_replace('
', '
', \strtolower($data))))));
        $updated = false;
        $multiCriteria = array();
        foreach($list as $i => $row) {
            if ($i > 0) {
                $multiCriteria[] = array('title', "{$row}%", 'LIKE', 'OR');
            } else {
                $multiCriteria[] = array('title', "{$row}%", 'LIKE');
            }
        }
        $updated = $this->videos->setMultiCriteria($multiCriteria)->update(array('dmca' => 1, 'status' => 1));
        $list = $this->videos->setMultiCriteria($multiCriteria)->get('host,host_id');
        foreach($list as $row) {
            $this->vSources->setMultiCriteria(array(array('host', $row['host']), array('host_id', $row['host_id'], '=', 'AND')))->delete();
        }
        return $this->toJson((int)$updated, $updated ? self::MESSAGE_BLACKLIST_SUCCESS : self::MESSAGE_BLACKLIST_FAIL);
    }
    protected function getDependencies(): string {
        $ext['ioncube'] = \extension_loaded('ionCube Loader');
        $ext['symlink'] = \function_exists('symlink');
        $ext['popen'] = \function_exists('popen');
        $ext['pclose'] = \function_exists('pclose');
        $ext['exec'] = \function_exists('exec');
        $ext['shell_exec'] = \function_exists('shell_exec');
        $ext['putenv'] = \function_exists('putenv');
        $ext['proc_open'] = \function_exists('proc_open');
        $ext['proc_close'] = \function_exists('proc_close');
        $ext['proc_get_status'] = \function_exists('proc_get_status');
        $ext['chrome'] = (new HeadlessChrome())->getInstance();
        $loaded = \in_array(false, \array_values($ext), true) ? false : true;
        return $this->toJson((int)$loaded, $loaded ? self::MESSAGE_DEPENDENCY_SUCCESS : self::MESSAGE_DEPENDENCY_FAIL, $ext);
    }
    protected function hideExtDialog(): string {
        InstanceCache::setItem('hide-ext-dialog', true, 2592000);
        return $this->toJson(1, self::MESSAGE_DEPENDENCY_SUCCESS);
    }
    protected function resetHosts(): string {
        $hosts = $this->binConfig->getBypassedHosts(true);
        $updated = $this->config->save('bypass_host', $hosts);
        return $this->toJson(1, $updated ? self::MESSAGE_RESET_SUCCESS : self::MESSAGE_RESET_FAIL, $hosts);
    }
    protected function saveLicense(): string {
        if (\trim($this->data['gdplayer_license']) === '') {
            return \json_encode(array('status' => 'fail', 'message' => self::MESSAGE_LICENSE_SAVE_FAIL), \JSON_UNESCAPED_UNICODE) ?: '{}';
        }
        $saved = $this->config->save('gdplayer_license', $this->data['gdplayer_license']);
        $status = 'fail';
        $message = self::MESSAGE_LICENSE_SAVE_FAIL;
        if ($saved) {
            $status = 'ok';
            $message = self::MESSAGE_LICENSE_SAVE_SUCCESS;
        }
        return \json_encode(array('status' => $status, 'message' => $message), \JSON_UNESCAPED_UNICODE) ?: '{}';
    }
    public function response(): string {
        return $this->defaultResponse($this, true);
    }
}
