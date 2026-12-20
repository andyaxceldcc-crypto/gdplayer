<?php
/* Deobfuscated with Pyxsoft Anti Malware - https://www.pyxsoft.com */

declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\Config\App;
use GDPlayer\Helper\SourceHelper;
use GDPlayer\Model\Subtitle;
use GDPlayer\Model\SubtitleManager;
use GDPlayer\Model\ViewSubtitleManager;
use GDPlayer\Service\Upload;
use Psr\Http\Message\ServerRequestInterface;
final class SubtitleAjax extends\GDPlayer\Helper\AjaxHelper {
    private const MESSAGE_DELETE_FAIL = 'The subtitle file failed to delete';
    private const MESSAGE_DELETE_SUCCESS = 'The subtitle file has been successfully deleted';
    private const MESSAGE_FILE_UPLOAD_FAIL = 'The subtitle file failed to upload';
    private const MESSAGE_FILE_UPLOAD_SUCCESS = 'The subtitle file has been uploaded successfully';
    private const MESSAGE_MIGRATE_FAIL = 'Migration of those subtitle files failed';
    private const MESSAGE_MIGRATE_SUCCESS = 'Migration of the subtitle files has been successful';
    private const MESSAGE_NEW_LOCATION_INVALID = 'The new location is invalid';
    private const MESSAGE_NOT_FOUND = 'The subtitle was not found';
    private const MESSAGE_OLD_LOCATION_EMPTY = 'Old location required';
    private const MESSAGE_RENAME_DUPLICATED = 'The filename is already in use';
    private const MESSAGE_RENAME_FAIL = 'The subtitle failed to be renamed';
    private const MESSAGE_RENAME_SUCCESS = 'The subtitle has been successfully renamed';
    private Subtitle $sub;
    private SubtitleManager $subMan;
    private ViewSubtitleManager $vwSubMan;
    protected array $listColumns = array('id', 'file_name', 'language', 'name', 'host', 'created', 'updated');
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->sub = new Subtitle();
        $this->subMan = new SubtitleManager();
        $this->vwSubMan = new ViewSubtitleManager();
    }
    public function __debugInfo(): array {
        return App::info();
    }
    private function createUserCriteria(string $userSep = ''): ViewSubtitleManager {
        if (!($this->isAdmin)) {
            $this->vwSubMan->setCriteria('uid', $this->currentUser['id'] ?? '0', '=', $userSep);
        } elseif(!empty($this->data['uid'])) {
            $this->vwSubMan->setCriteria('uid', $this->data['uid'], '=', $userSep);
        }
        return $this->vwSubMan;
    }
    protected function createSearchQuery(string $search = ''): ViewSubtitleManager {
        $userSep = 'AND';
        $firstSep = $this->isAdmin ? '' : '(';
        if (!empty($search)) {
            $search .= '%';
            $this->vwSubMan->setMultiCriteria(array(array('file_name', $search, 'LIKE', $firstSep), array('language', $search, 'LIKE', 'OR'), array('host', $search, 'LIKE', 'OR'), array('name', $search, 'LIKE', 'OR')));
            $userSep = ') AND';
        }
        return $this->createUserCriteria($userSep);
    }
    protected function delete(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_NOT_FOUND);
        }
        $deleted = array();
        $getSub = $this->tableValidation($this->data['id'], 'id', $this->subMan)->getOne(array('host', 'file_name'));
        if (!empty($getSub)) {
            $deleted[] = @\unlink(App::SUBTITLES_PATH . $getSub['file_name']);
            $deleted[] = $this->subMan->setCriteria('id', $this->data['id'])->delete();
            $link = $getSub['host'] . 'subtitles/' . $getSub['file_name'];
            $link2 = $getSub['host'] . 'uploads/subtitles/' . $getSub['file_name'];
            $deleted[] = $this->sub->setMultiCriteria(array(array('link', $link, '='), array('link', $link2, '=', 'OR')))->delete();
        }
        $isDeleted = \in_array(true, $deleted, true);
        return $this->toJson((int)$isDeleted, $isDeleted ? self::MESSAGE_DELETE_SUCCESS : self::MESSAGE_DELETE_FAIL);
    }
    protected function getHosts(): string {
        if (!($this->isAdmin)) {
            return $this->toJson(0, self::MESSAGE_UNAUTHORIZE, array());
        }
        $data = $this->subMan->setGroupBy('host')->setOrderBy('host')->get(array('host'));
        $list = \array_values(\array_filter(\array_unique(\array_column($data, 'host'))));
        return $this->toJson(1, 'OK', $list);
    }
    protected function migrate(): string {
        if (empty($this->data['oldLocation'])) {
            $result = $this->toJson(0, self::MESSAGE_OLD_LOCATION_EMPTY);
        } elseif(empty($this->data['newLocation']) || !\validateUrl($this->data['newLocation'])) {
            $result = $this->toJson(0, self::MESSAGE_NEW_LOCATION_INVALID);
        } elseif($this->isAdmin) {
            $time = \time();
            $newLocation = \trim(\sanitizeUrl($this->data['newLocation']), App::SLASH) . App::SLASH;
            $list = $this->sub->setCriteria('link', "{$this->data['oldLocation']}%", 'LIKE')->get(array('id', 'link'));
            foreach($list as $dt) {
                $this->sub->setCriteria('id', $dt['id'])->update(array('link' => \str_replace($this->data['oldLocation'], $newLocation, $dt['link']), 'updated' => $time));
            }
            $updated = $this->subMan->setCriteria('host', $this->data['oldLocation'])->update(array('host' => $newLocation));
            if ($updated) {
                $result = $this->toJson(1, self::MESSAGE_MIGRATE_SUCCESS);
            } else {
                $result = $this->toJson(0, self::MESSAGE_MIGRATE_FAIL);
            }
        } else {
            $result = $this->notAuthorize();
        }
        return $result;
    }
    protected function rename(): string {
        if (empty($this->data['id']) || empty($this->data['name'])) {
            return $this->toJson(0, self::MESSAGE_NOT_FOUND);
        }
        $result = $this->toJson(0, self::MESSAGE_RENAME_FAIL);
        $getSub = $this->tableValidation($this->data['id'], 'id', $this->subMan)->getOne(array('file_name'));
        if (empty($getSub)) {
            return $result;
        }
        $oldFilename = \basename($getSub['file_name']);
        $oldFile = App::SUBTITLES_PATH . $oldFilename;
        $newFile = App::SUBTITLES_PATH . $this->data['name'];
        if (\file_exists($newFile)) {
            $result = $this->toJson(0, self::MESSAGE_RENAME_DUPLICATED);
        } elseif(\file_exists($oldFile)) {
            $renamed = \rename($oldFile, $newFile);
            if ($renamed) {
                $this->tableValidation($this->data['id'], 'id', $this->subMan)->update(array('file_name' => $this->data['name'], 'updated' => \time()));
                $this->sub->setCriteria('link', "%/{$oldFilename}", 'LIKE')->update(array('link' => App::SUBTITLES_BASEURL . $this->data['name'], 'updated' => \time()));
                $result = $this->toJson(1, self::MESSAGE_RENAME_SUCCESS);
            }
        }
        return $result;
    }
    protected function uploadSubtitle(): string {
        if (!empty($this->files['uploadSubFile'])) {
            goto C2_pSspP;
        }
        return $this->toJson(0, self::MESSAGE_FILE_UPLOAD_FAIL, array());
        WKvSACBi:
        $lang = !empty($this->data['uploadSubLang']) ? $this->data['uploadSubLang'] : 'Unknown CC';
        $file = Upload::uploadSubtitleFile($this->files['uploadSubFile']);
        if (!$file) {
            goto gxSCYfP4;
        }
        $basename = \basename($file);
        $time = \time();
        $subId = $this->subMan->insert(array('file_name' => $basename, 'file_size' => \filesize($file) ?: 0, 'file_type' => SourceHelper::getRealMimeType($file), 'language' => $lang, 'created' => $time, 'updated' => $time, 'uid' => $this->currentUser['id'] ?? '0', 'host' => BASE_URL));
        if (!$subId) {
            goto GHHSyKPq;
        }
        return $this->toJson(1, self::MESSAGE_FILE_UPLOAD_SUCCESS, array('id' => $subId, 'lang' => $lang, 'sub' => App::SUBTITLES_BASEURL . $basename));
        GHHSyKPq:
        gxSCYfP4:
        return $this->toJson(0, self::MESSAGE_FILE_UPLOAD_FAIL, array());
        C2_pSspP:
        goto WKvSACBi;
    }
    public function list(): string {
        if ($this->currentUser === null) {
            return $this->toDataTablesJson();
        }
        $qry = $this->extractDatatablesQry($this->data, $this->listColumns, 'updated', 'desc');
        $data = array();
        $list = $this->createSearchQuery($qry['search'])->setLimit($qry['start'], $qry['length'])->setOrderBy($qry['orderBy'], $qry['orderDir'])->get();
        foreach($list as $dt) {
            $newData = $dt;
            $newData['host'] = \validateUrl($dt['host']) ? $dt['host'] : BASE_URL;
            $newData['link'] = \rtrim($newData['host'], App::SLASH) . '/uploads/subtitles/' . $dt['file_name'];
            $newData['actions'] = $dt['id'];
            $data[] = $newData;
        }
        return $this->createJsonResponse($this->toDataTablesJson($data, $this->createUserCriteria()->getNumRows(), $this->createSearchQuery($qry['search'])->getNumRows()));
    }
    public function response(): string {
        return $this->defaultResponse($this);
    }
}
