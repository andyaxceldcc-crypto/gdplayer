<?php


declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\External\GoogleDriveRestAPI;
use GDPlayer\Model\GDriveDuplicate;
use GDPlayer\Model\GDriveMirror;
use GDPlayer\Model\Video;
use GDPlayer\Service\InstanceCache;
use Psr\Http\Message\ServerRequestInterface;
final class GDriveFileAjax extends\GDPlayer\Helper\AjaxHelper {
    private const MESSAGE_FILE_DELETE_FAIL = 'The file/folder failed to delete';
    private const MESSAGE_FILE_DELETE_SUCCESS = 'The file/folder has been successfully deleted';
    private const MESSAGE_FILE_IMPORT_FAIL = 'The file failed to import';
    private const MESSAGE_FILE_IMPORT_SUCCESS = 'The file has been successfully imported';
    private const MESSAGE_FILE_UPDATE_FAIL = 'The file/folder failed to update';
    private const MESSAGE_FILE_UPDATE_SUCCESS = 'The file/folder has been successfully updated';
    private const MESSAGE_FOLDER_CREATE_FAIL = 'The new file/folder failed to create';
    private const MESSAGE_FOLDER_CREATE_SUCCESS = 'The new file/folder has been created successfully';
    private const MESSAGE_MIRROR_FILE_DELETE_FAIL = 'The mirror file failed to delete';
    private const MESSAGE_MIRROR_FILE_DELETE_SUCCESS = 'The mirror file has been successfully deleted';
    private const MESSAGE_REMOVE_DUPLICATE_FILES_FAIL = 'Duplicate files failed to remove';
    private const MESSAGE_REMOVE_DUPLICATE_FILES_SUCCESS = 'Duplicate files have been successfully removed';
    private GoogleDriveRestAPI $gdAPI;
    private GDriveDuplicate $gdDuplicate;
    protected array $listColumns = array('id', 'title', 'description', 'shared', 'modifiedDate');
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->gdAPI = new GoogleDriveRestAPI();
        $this->gdDuplicate = new GDriveDuplicate();
    }
    public function __debugInfo(): array {
        return \GDPlayer\Config\App::info();
    }
    protected function createDataList(array $list = array(), string $email = ''): array {
        $data = array();
        $downloadSlug = $this->config->get('slug_download') ?? 'd';
        $embedSlug = $this->config->get('slug_embed') ?? 'e';
        $requestSlug = $this->config->get('slug_request') ?? 'd';
        foreach($list as $dt) {
            $newData = $dt;
            $newData['email'] = $email;
            $newData['description'] = $dt['description'] ?? '';
            $newData['shared'] = \validateBoolean($dt['shared'] ?? false);
            $newData['actions'] = array('id' => $dt['id'], 'shared' => $newData['shared'], 'download' => $dt['webContentLink'] ?? '', 'preview' => $dt['embedLink'] ?? '', 'view' => $dt['alternateLink'] ?? '');
            $qryEncoded = $this->security->encryptURL(\http_build_query(array('host' => 'gdrive', 'id' => $dt['id'], 'email' => $email, 'saved' => false)));
            $newData['actions']['request_url'] = BASE_URL . $requestSlug . '/?' . $qryEncoded;
            $newData['actions']['download_url'] = BASE_URL . $downloadSlug . '/?' . $qryEncoded;
            $embedUrl = BASE_URL . $embedSlug . '/?' . $qryEncoded;
            $newData['actions']['embed_url'] = $embedUrl;
            $newData['actions']['embed_code'] = \sanitizeHtml(\createIframe($embedUrl, $dt['title']));
            $newData['mimeType'] = array('type' => $dt['mimeType'], 'icon' => $dt['iconLink']);
            $newData['modifiedDate'] = \strtotime($dt['modifiedDate']);
            $data[] = $newData;
        }
        return $data;
    }
    protected function createNewFolder(): string {
        if (empty($this->data['email']) || !\validateEmail($this->data['email']) || empty($this->data['name'])) {
            return $this->toJson(0, self::MESSAGE_FOLDER_CREATE_FAIL);
        }
        $this->gdAPI->setEmail($this->data['email']);
        $created = $this->gdAPI->createNewFolder($this->data['name'], array(array('id' => !empty($this->data['parent_id']) ? $this->data['parent_id'] : 'root')));
        InstanceCache::deleteItemsByTag('gdrive-files');
        return $this->toJson((int)$created, $created ? self::MESSAGE_FOLDER_CREATE_SUCCESS : self::MESSAGE_FOLDER_CREATE_FAIL);
    }
    protected function delete(): string {
        if (empty($this->data['id']) || empty($this->data['email']) || !\validateEmail($this->data['email'])) {
            return $this->toJson(0, self::MESSAGE_FILE_DELETE_FAIL);
        }
        $this->gdAPI->setEmail($this->data['email']);
        $this->gdAPI->setFileID($this->data['id']);
        $deleted = $this->gdAPI->delete();
        InstanceCache::deleteItemsByTag('gdrive-files');
        return $this->toJson((int)$deleted, $deleted ? self::MESSAGE_FILE_DELETE_SUCCESS : self::MESSAGE_FILE_DELETE_FAIL);
    }
    protected function deleteMirror(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_MIRROR_FILE_DELETE_FAIL);
        }
        $deleted = (new GDriveMirror())->setCriteria('id', $this->data['id'])->delete();
        return $this->toJson((int)$deleted, $deleted ? self::MESSAGE_MIRROR_FILE_DELETE_SUCCESS : self::MESSAGE_MIRROR_FILE_DELETE_FAIL);
    }
    protected function gdriveImport(): string {
        $result = $this->toJson(0, self::MESSAGE_FILE_IMPORT_FAIL);
        if (empty($this->data['id'])) {
            return $result;
        }
        $file = $this->gdAPI->setFileID($this->data['id'])->getFileInfo();
        if (!\is_array($file)) {
            return $result;
        }
        $title = $file['originalFilename'] ?? $file['title'] ?? $file['description'] ?? '';
        $now = \time();
        $slug = \createSlug(5);
        $videoId = (new Video())->insert(array('title' => $title, 'host' => 'gdrive', 'host_id' => $this->data['id'], 'uid' => $this->currentUser['id'] ?? '0', 'created' => $now, 'updated' => $now, 'poster' => 'https://lh3.googleusercontent.com/d/' . $file['id'] . '=w9999', 'status' => 0, 'views' => 0, 'dmca' => 0, 'slug' => $slug));
        if ($videoId) {
            $result = $this->toJson(1, self::MESSAGE_FILE_IMPORT_SUCCESS, array('title' => $title, 'slug' => $slug, 'id' => $videoId));
        }
        return $result;
    }
    protected function getSharedDrives(): string {
        $this->gdAPI->setEmail($this->data['email'] ?? '');
        return $this->toJson(1, '', $this->gdAPI->getSharedDrives());
    }
    protected function removeDuplicateFiles(): string {
        $nextPageToken = \sanitizeHtml($this->data['nextPageToken'] ?? '');
        if (empty($this->data['email']) && !\validateEmail($this->data['email'])) {
            return $this->toJson(0, self::MESSAGE_REMOVE_DUPLICATE_FILES_FAIL, array('nextPageToken' => $nextPageToken));
        }
        $this->gdAPI->setEmail($this->data['email']);
        $this->gdAPI->setNextPageToken($nextPageToken);
        $list = $this->gdAPI->getFiles('root', 10, 'modifiedDate asc');
        foreach($list as $dt) {
            $description = $dt['description'] ?? '';
            $sha1 = $dt['sha1Checksum'] ?? '';
            $sha256 = $dt['sha256Checksum'] ?? '';
            if (!\str_contains($dt['mimeType'], 'folder')) {
                $this->removeDuplicateFilesByData($dt, $sha1, $sha256, $description);
            }
        }
        return $this->toJson(1, self::MESSAGE_REMOVE_DUPLICATE_FILES_SUCCESS, array('nextPageToken' => $this->gdAPI->getNextPageToken()));
    }
    protected function removeDuplicateFilesByData(array $dt = array(), string $sha1 = '', string $sha256 = '', string $description = ''): bool| string {
        $qry = 'SELECT COUNT(1) FROM `tb_gdrive_duplicate` WHERE `gdrive_id` <> ? AND `gdrive_email` <> ?
            AND `fileSize` = ? AND `md5Checksum` = ? AND `sha1Checksum` = ? AND `sha256Checksum` = ?
            AND (`title` = ? OR `description` = ? OR `title` = ? OR `description` = ?)';
        $params = array($dt['id'], $this->data['email'], \addslashes($dt['title']), \addslashes($description), $dt['fileSize'], $dt['md5Checksum'], $sha1, $sha256);
        $count = 0;
        $stmt = $this->gdDuplicate->rawSelect($qry, $params);
        if ($stmt) {
            $count = $stmt->fetchColumn();
            $stmt->closeCursor();
        }
        $stmt = null;
        if ($count > 0) {
            return $this->gdAPI->setFileID($dt['id'])->delete();
        }
        $data = array('gdrive_id' => $dt['id'], 'gdrive_email' => $this->data['email'], 'title' => $dt['title'], 'description' => $description, 'fileSize' => $dt['fileSize'], 'md5Checksum' => $dt['md5Checksum'], 'sha1Checksum' => $sha1, 'sha256Checksum' => $sha256);
        $input = $data;
        unset($data['gdrive_id'], $data['gdrive_email']);
        foreach($data as $column => $value) {
            $this->gdDuplicate->setCriteria($column, $value);
        }
        return $this->gdDuplicate->hasData() ? false : $this->gdDuplicate->insert($input);
    }
    protected function renameFileFolder(): string {
        if (empty($this->data['id']) || empty($this->data['name']) || empty($this->data['email']) || !\validateEmail($this->data['email'])) {
            return $this->toJson(0, self::MESSAGE_FILE_UPDATE_FAIL);
        }
        $this->gdAPI->setEmail($this->data['email']);
        $this->gdAPI->setFileID($this->data['id']);
        $renamed = $this->gdAPI->renameFileFolder($this->data['name']);
        InstanceCache::deleteItemsByTag('gdrive-files');
        return $this->toJson((int)$renamed, $renamed ? self::MESSAGE_FILE_UPDATE_SUCCESS : self::MESSAGE_FILE_UPDATE_FAIL);
    }
    protected function updateStatus(): string {
        $updated = false;
        if (empty($this->data['email']) || !\validateEmail($this->data['email']) || empty($this->data['id']) || !isset($this->data['public'])) {
            return $this->toJson(0, self::MESSAGE_FILE_UPDATE_FAIL);
        }
        $this->gdAPI->setEmail($this->data['email']);
        $this->gdAPI->setFileID($this->data['id']);
        $updated = \validateBoolean($this->data['public']) ? $this->gdAPI->insertPermissions() : $this->gdAPI->deletePermissions();
        InstanceCache::deleteItemsByTag('gdrive-files');
        return $this->toJson((int)$updated, $updated ? self::MESSAGE_FILE_UPDATE_SUCCESS : self::MESSAGE_FILE_UPDATE_FAIL);
    }
    public function list(): string {
        if (!$this->isAdmin || empty($this->data['email']) || !\validateEmail($this->data['email'])) {
            return $this->createJsonResponse($this->toDataTablesJson());
        }
        $qry = $this->extractDatatablesQry($this->data, $this->listColumns, 'modifiedDate', 'desc');
        $this->gdAPI->setEmail($this->data['email']);
        $this->gdAPI->setNextpageToken(\sanitizeHtml($this->data['token'] ?? ''));
        $this->gdAPI->searchPrivateOnly(\validateBoolean($this->data['private'] ?? false));
        $this->gdAPI->searchFolderOnly(\validateBoolean($this->data['onlyFolder'] ?? false));
        $this->gdAPI->searchTitle(\sanitizeHtml($this->data['search']['value'] ?? ''));
        $list = $this->gdAPI->getFiles(!empty($this->data['folder_id']) ? \sanitizeHtml($this->data['folder_id']) : 'root', $qry['length'], $qry['orderBy'] . ' ' . $qry['orderDir']);
        $recordsTotal = ((int)$qry['start'] + (int)$qry['length']) * 2;
        return $this->createJsonResponse($this->toCustomJson(array('draw' => $qry['draw'], 'data' => $this->createDataList($list, $this->data['email']), 'recordsTotal' => $recordsTotal, 'recordsFiltered' => $recordsTotal, 'token' => $this->gdAPI->getNextpageToken())));
    }
    public function response(): string {
        return $this->defaultResponse($this, true);
    }
}
