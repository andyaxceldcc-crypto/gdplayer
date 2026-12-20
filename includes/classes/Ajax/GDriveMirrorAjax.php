<?php


declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\External\GoogleDriveRestAPI;
use GDPlayer\Model\GDriveMirror as mGDMirrors;
use Psr\Http\Message\ServerRequestInterface;
final class GDriveMirrorAjax extends\GDPlayer\Helper\AjaxHelper {
    private const MESSAGE_DELETE_FAIL = 'The backup file failed to delete';
    private const MESSAGE_DELETE_SUCCESS = 'The backup file has been successfully deleted';
    private GoogleDriveRestAPI $gdApi;
    private mGDMirrors $gdMirror;
    protected array $listColumns = array('id', 'gdrive_id', 'mirror_id', 'mirror_email', 'created');
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->gdApi = new GoogleDriveRestAPI();
        $this->gdMirror = new mGDMirrors();
    }
    public function __debugInfo(): array {
        return \GDPlayer\Config\App::info();
    }
    protected function delete(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_DELETE_FAIL);
        }
        $deleted = false;
        $data = $this->gdMirror->setCriteria('id', $this->data['id'])->getOne(array('mirror_id', 'mirror_email'));
        if ($data) {
            $this->gdApi->setEmail($data['mirror_email'])->setFileID($data['mirror_id'])->delete();
            $deleted = $this->gdMirror->setCriteria('mirror_id', $data['mirror_id'])->delete();
        }
        return $this->toJson((int)$deleted, $deleted ? self::MESSAGE_DELETE_SUCCESS : self::MESSAGE_DELETE_FAIL);
    }
    public function list(): string {
        if (!($this->isAdmin)) {
            return $this->toDataTablesJson();
        }
        $qry = $this->extractDatatablesQry($this->data, $this->listColumns, 'modified');
        $datatables = $this->gdMirror->datatables($qry, array('gdrive_id', 'mirror_id', 'mirror_email'));
        return $this->createJsonResponse($this->toDataTablesJson($datatables['data'], $datatables['recordsTotal'], $datatables['recordsFiltered']));
    }
    public function response(): string {
        return $this->defaultResponse($this, true);
    }
}
