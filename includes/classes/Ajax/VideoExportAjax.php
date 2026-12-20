<?php
/* Deobfuscated with Pyxsoft Anti Malware - https://www.pyxsoft.com */

declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\Config\App;
use GDPlayer\Core\Hosting;
use GDPlayer\Model\Subtitle;
use GDPlayer\Model\Video;
use GDPlayer\Model\VideoAlternative;
use Psr\Http\Message\ServerRequestInterface;
final class VideoExportAjax extends\GDPlayer\Helper\AjaxHelper {
    private const MESSAGE_VIDEO_EXPORT_FAIL = 'Video list failed to export';
    private const MESSAGE_VIDEO_EXPORT_SUCCESS = 'The video list has been exported successfully';
    private Hosting $hosting;
    private Subtitle $sub;
    private VideoAlternative $vAlt;
    private Video $videos;
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->hosting = new Hosting();
        $this->vAlt = new VideoAlternative();
        $this->sub = new Subtitle();
        $this->videos = new Video();
    }
    public function __debugInfo(): array {
        return App::info();
    }
    private static function createSubtitlesHeaders(array $dataList = array()): array {
        $headers = array();
        $subtitlesMaxItems = 0;
        foreach($dataList as $data) {
            $cSubtitles = \count($data['subtitles'] ?? array());
            if ($subtitlesMaxItems < $cSubtitles) {
                $subtitlesMaxItems = $cSubtitles;
            }
        }
        $i = 0;
        while($i < $subtitlesMaxItems) {
            $headers[] = 'subtitle_url';
            $headers[] = 'subtitle_label';
            $i++;
        }
        return $headers;
    }
    private static function createVideosHeaders(array $dataList = array()): array {
        $headers = array();
        $videosMaxItems = 0;
        foreach($dataList as $data) {
            $cVideos = \count($data['videos'] ?? array());
            if ($videosMaxItems < $cVideos) {
                $videosMaxItems = $cVideos;
            }
        }
        $i = 0;
        while($i < $videosMaxItems) {
            $headers[] = 'video_url';
            $i++;
        }
        return $headers;
    }
    private function getSubtitles(int $vid = 0): array {
        if (empty($vid)) {
            return array();
        }
        $result = array();
        $list = $this->sub->setCriteria('vid', $vid)->get(array('language', 'link'));
        foreach($list as $dt) {
            $result[] = array('url' => $dt['link'], 'label' => $dt['language']);
        }
        return $result;
    }
    private function getVideoAlternatives(int $vid = 0): array {
        if (empty($vid)) {
            return array();
        }
        $result = array();
        $list = $this->vAlt->setCriteria('vid', $vid)->get(array('host', 'host_id'));
        foreach($list as $dt) {
            $this->hosting->setHost($dt['host']);
            $this->hosting->setID($dt['host_id']);
            $result[] = $this->hosting->getDownloadLink();
        }
        return $result;
    }
    protected function exportAsCSV(): string {
        $result = $this->toJson(0, self::MESSAGE_VIDEO_EXPORT_FAIL);
        $dataList = $this->videos->getWhereIn('id', \array_map(trim(...), \explode(',', $this->data['ids'])), array('id', 'title', 'host', 'host_id', 'poster', 'slug'));
        if (empty($this->data['ids']) || empty($dataList)) {
            return $result;
        }
        $exportDir = App::UPLOADS_PATH . 'export/';
        \createDir($exportDir);
        $outputFile = \sprintf($exportDir . 'output-%s.csv', \date('Ymd-His'));
        $fp = @\fopen($outputFile, 'w');
        if (!\is_resource($fp)) {
            return $result;
        }
        foreach($dataList as $i => $dt) {
            $this->hosting->setHost($dt['host']);
            $this->hosting->setID($dt['host_id']);
            $dataList[$i]['videos'][] = $this->hosting->getDownloadLink();
            $dataList[$i]['videos'] = array(...$dataList[$i]['videos'], ...$this->getVideoAlternatives($dt['id']));
            $dataList[$i]['subtitles'] = $this->getSubtitles($dt['id']);
        }
        $videosHeaders = self::createVideosHeaders($dataList);
        $videosMaxItems = \count($videosHeaders);
        $subtitlesHeaders = self::createSubtitlesHeaders($dataList);
        $subtitlesMaxItems = \count($subtitlesHeaders);
        $headers = array(...array('title', 'slug', 'poster'), ...$videosHeaders, ...$subtitlesHeaders);
        \fputcsv($fp, $headers);
        foreach($dataList as $data) {
            $row = array();
            $row[] = $data['title'];
            $row[] = $data['slug'];
            $row[] = $data['poster'];
            $v = 0;
            while($v < $videosMaxItems) {
                $row[] = $data['videos'][$v] ?? '';
                $v++;
            }
            $s = 0;
            while($s < $subtitlesMaxItems) {
                $row[] = $data['subtitles'][$s]['url'] ?? '';
                $row[] = $data['subtitles'][$s]['label'] ?? '';
                $s++;
            }
            \fputcsv($fp, $row);
        }
        \fclose($fp);
        return $this->toJson(1, self::MESSAGE_VIDEO_EXPORT_SUCCESS, BASE_URL . 'uploads/export/' . \basename($outputFile));
    }
    public function response(): string {
        return $this->defaultResponse($this);
    }
}
