<?php
/* Deobfuscated with Pyxsoft Anti Malware - https://www.pyxsoft.com */

declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\Config\App;
use GDPlayer\Core\Hosting;
use GDPlayer\Helper\MiscHelper;
use GDPlayer\Logging\Logger;
use GDPlayer\Model\Subtitle;
use GDPlayer\Model\Video;
use GDPlayer\Model\VideoAlternative;
use Psr\Http\Message\ServerRequestInterface;
final class VideoImportAjax extends\GDPlayer\Helper\AjaxHelper {
    private const BATCH_FLUSH_SIZE = 250;
    private const MESSAGE_VIDEO_IMPORT_FAIL = 'New video list failed to import';
    private const MESSAGE_VIDEO_IMPORT_SUCCESS = 'The new video list has been successfully imported';
    private Hosting $hosting;
    private Subtitle $sub;
    private VideoAlternative $vAlt;
    private Video $videos;
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->hosting = new Hosting();
        $this->sub = new Subtitle();
        $this->videos = new Video();
        $this->vAlt = new VideoAlternative();
    }
    public function __debugInfo(): array {
        return App::info();
    }
    private static function csvExtractSubtitles(array $row = array(), array $subtitleUrlIndexes = array(), array $subtitleLabelIndexes = array()): array {
        $subtitles = array();
        foreach($subtitleUrlIndexes as $index => $urlIndex) {
            if (!empty($row[$index])) {
                $subtitles[$index]['url'] = $row[$urlIndex];
            }
        }
        foreach($subtitleLabelIndexes as $index => $labelIndex) {
            if (!empty($subtitles[$index]['url'])) {
                $subtitles[$index]['label'] = !empty($row[$labelIndex]) ? $row[$labelIndex] : 'Unknown CC';
            }
        }
        return \array_values(\array_filter($subtitles, fn($v) => !empty($v['url'])));
    }
    private static function csvExtractVideos(array $row = array(), array $videosUrlIndexes = array()): array {
        $videos = array();
        foreach($videosUrlIndexes as $index => $videoIndex) {
            if (!empty($row[$index])) {
                $videos[$index] = $row[$videoIndex];
            }
        }
        return \array_values(\array_filter($videos));
    }
    private static function csvExtractor(string $filename = ''): \Generator {
        $fp = @\fopen($filename, 'r');
        if (!$fp) {
            return;
        }
        \stream_set_blocking($fp, false);
        \stream_set_read_buffer($fp, 0);
        \stream_set_chunk_size($fp, SMALL_BUFFER_SIZE);
        $headers = \fgetcsv($fp);
        if (!$headers) {
            \fclose($fp);
            return;
        }
        $headers = \array_map(fn($v) => (string)($v ?? ''), $headers);
        $subtitleLabelIndexes = array();
        $subtitleUrlIndexes = array();
        $videosUrlIndexes = array();
        foreach($headers as $index => $value) {
            if ($value === 'video_url') {
                $videosUrlIndexes[] = (int)$index;
            } elseif($value === 'subtitle_label') {
                $subtitleLabelIndexes[] = (int)$index;
            } elseif($value === 'subtitle_url') {
                $subtitleUrlIndexes[] = (int)$index;
            }
        }
        if (empty($videosUrlIndexes)) {
            \fclose($fp);
            return;
        }
        $cHeaders = \count($headers);
        while(($row = \fgetcsv($fp)) !== false) {
            $videos = self::csvExtractVideos($row, $videosUrlIndexes);
            $subtitles = self::csvExtractSubtitles($row, $subtitleUrlIndexes, $subtitleLabelIndexes);
            if (\count($row) < $cHeaders) {
                $row = \array_pad($row, $cHeaders, '');
            }
            $assoc = \array_combine($headers, $row);
            if (!empty($videos)) {
                unset($assoc['video_url'], $assoc['subtitle_label'], $assoc['subtitle_url']);
                $assoc['videos'] = $videos;
                $assoc['subtitles'] = $subtitles;
                yield $assoc;
            }
        }
        \fclose($fp);
    }
    private function importAlternativeVideos(int $vid = 0, array $videoUrls = array()): int {
        if (empty($vid) || empty($videoUrls)) {
            return 0;
        }
        $result = 0;
        foreach($videoUrls as $i => $url) {
            $this->hosting->setURL($url);
            $saved = $this->vAlt->insert(array('host' => $this->hosting->getHost(), 'host_id' => $this->hosting->getID(), 'vid' => $vid, 'order' => $i));
            if ($saved) {
                $result++;
            }
        }
        return $result;
    }
    private function importProcess(string $file = ''): array {
        if (empty($file) || !\file_exists($file) || !\is_readable($file)) {
            return array();
        }
        \ignore_user_abort(true);
        \ini_set('max_execution_time', 0);
        \set_time_limit(0);
        $result = array();
        $time = \time();
        $mainSiteUrl = $this->config->get('main_site') ?? BASE_URL;
        $batchTempFile = @\tempnam(\sys_get_temp_dir(), 'gdp_import_');
        $batchFp = $batchTempFile !== false ? @\fopen($batchTempFile, 'w') : false;
        $batchCounter = 0;
        foreach(self::csvExtractor($file) as $row) {
            $data = array();
            $mainVideoUrl = $row['videos'][0];
            unset($row['videos'][0]);
            $this->hosting->setURL($mainVideoUrl);
            $data['host'] = $this->hosting->getHost();
            $data['host_id'] = $this->hosting->getID();
            $data['poster'] = $row['poster'] ?? '';
            $data['title'] = $row['title'] ?? '';
            $data['slug'] = \createSlug(5, \slugify($row['slug']));
            $vid = $this->videos->insert(array('title' => $data['title'], 'host' => $data['host'], 'host_id' => $data['host_id'], 'uid' => $this->currentUser['id'] ?? '0', 'created' => $time, 'updated' => $time, 'poster' => $data['poster'], 'status' => 0, 'views' => 0, 'dmca' => 0, 'slug' => $data['slug']));
            if ($vid) {
                $embedUrl = "{$mainSiteUrl}e/{$data['slug']}";
                $jsonSubs = $this->importSubtitleJson((int)$vid, $row['subtitle_json'] ?? '');
                $result[] = array('title' => $data['title'], 'host' => $data['host'], 'has_alt' => $this->importAlternativeVideos((int)$vid, $row['videos']) > 0, 'has_sub' => $this->importSubtitles((int)$vid, $row['subtitles']) + $jsonSubs > 0, 'link' => $mainVideoUrl, 'id' => $vid, 'created' => $time, 'status' => 0, 'actions' => array('embed' => $embedUrl, 'download' => "{$mainSiteUrl}d/{$data['slug']}", 'embed_code' => \htmlentities(\createIframe($embedUrl, $data['title']))));
                $batchCounter++;
                if ($batchFp !== false && $batchCounter >= self::BATCH_FLUSH_SIZE) {
                    foreach($result as $batchItem) {
                        \fwrite($batchFp, \json_encode($batchItem, \JSON_UNESCAPED_UNICODE) . '
');
                    }
                    $result = array();
                    $batchCounter = 0;
                    \gc_collect_cycles();
                }
            }
        }
        if ($batchFp !== false) {
            foreach($result as $batchItem) {
                \fwrite($batchFp, \json_encode($batchItem, \JSON_UNESCAPED_UNICODE) . '
');
            }
            \fclose($batchFp);
            $result = array();
            \gc_collect_cycles();
            $readFp = @\fopen((string)$batchTempFile, 'r');
            if ($readFp !== false) {
                while(($batchLine = \fgets($readFp)) !== false) {
                    $batchLine = \trim($batchLine);
                    if ($batchLine !== '') {
                        $decoded = \json_decode($batchLine, true);
                        if (\is_array($decoded)) {
                            $result[] = $decoded;
                        }
                    }
                }
                \fclose($readFp);
            }
            if (\file_exists((string)$batchTempFile)) {
                @\unlink((string)$batchTempFile);
            }
        }
        return $result;
    }
    private function importSubtitleJson(int $vid = 0, string $url = ''): int {
        if (empty($vid) || empty($url)) {
            return 0;
        }
        $result = 0;
        $ch = MiscHelper::getCurlDefaultConfig(\curl_init());
        \curl_setopt($ch, \CURLOPT_URL, $url);
        \curl_setopt($ch, \CURLOPT_CUSTOMREQUEST, 'GET');
        \curl_setopt($ch, \CURLOPT_USERAGENT, USER_AGENT);
        $response = \curl_exec($ch);
        $status = \curl_getinfo($ch, \CURLINFO_RESPONSE_CODE);
        $err = \curl_error($ch);
        unset($ch);
        if ($status >= 200 && $status < 400) {
            $subtitles = \customJsonDecode($response);
            $time = \time();
            foreach($subtitles as $i => $sub) {
                $subSaved = $this->sub->insert(array('language' => $sub['label'], 'link' => $sub['file'], 'vid' => $vid, 'created' => $time, 'updated' => $time, 'uid' => $this->currentUser['id'] ?? '0', 'order' => $i));
                if ($subSaved) {
                    $result++;
                }
            }
        } else {
            Logger::log($err, array('id' => $vid, 'url' => $url, 'http_code' => $status));
        }
        return $result;
    }
    private function importSubtitles(int $vid = 0, array $subtitles = array()): int {
        if (empty($vid) || empty($subtitles)) {
            return 0;
        }
        $result = 0;
        $time = \time();
        foreach($subtitles as $i => $sub) {
            $subSaved = $this->sub->insert(array('language' => $sub['label'], 'link' => $sub['url'], 'vid' => $vid, 'created' => $time, 'updated' => $time, 'uid' => $this->currentUser['id'] ?? '0', 'order' => $i));
            if ($subSaved) {
                $result++;
            }
        }
        return $result;
    }
    protected function importVideos(): string {
        $result = $this->toJson(0, self::MESSAGE_VIDEO_IMPORT_FAIL);
        if (empty($this->files['importVideos'])) {
            return $result;
        }
        $configMaxSize = (int)$this->config->get('import_filesize');
        $maxFilesize = ($configMaxSize > 0 ? $configMaxSize : 1024) * App::KILOBYTES;
        $file = $this->files['importVideos'];
        if ($file['error'] === 0 && \str_contains($file['type'], 'csv') && $file['size'] < $maxFilesize) {
            $importDir = App::UPLOADS_PATH . 'import/';
            \createDir($importDir);
            $newFilename = \sprintf('%d-%s-%s', $this->currentUser['id'] ?? '0', \randomString(6), \basename($file['name']));
            $newFile = $importDir . $newFilename;
            $uploaded = \move_uploaded_file($file['tmp_name'], $newFile);
            if ($uploaded) {
                $list = $this->importProcess($newFile);
                if (empty($list)) {
                    $result = $this->toJson(0, self::MESSAGE_VIDEO_IMPORT_FAIL, $list);
                } else {
                    $result = $this->toJson(1, self::MESSAGE_VIDEO_IMPORT_SUCCESS, $list);
                }
            }
            if (\file_exists($newFile)) {
                \unlink($newFile);
            }
        }
        return $result;
    }
    public function response(): string {
        return $this->defaultResponse($this);
    }
}
