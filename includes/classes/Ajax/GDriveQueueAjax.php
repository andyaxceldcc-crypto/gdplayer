<?php


declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\External\GoogleDriveRestAPI;
use GDPlayer\Model\GDriveAuth;
use GDPlayer\Model\GDriveQueue;
use Psr\Http\Message\ServerRequestInterface;
final class GDriveQueueAjax extends\GDPlayer\Helper\AjaxHelper {
    private const MESSAGE_DELETE_FAIL = 'The backup queue failed to delete';
    private const MESSAGE_DELETE_SUCCESS = 'The backup queue has been successfully deleted';
    private const MESSAGE_GDRIVE_COPY_FAIL = 'Cannot copy the file! Try again later';
    private GoogleDriveRestAPI $gdAPI;
    private GDriveQueue $gdQueue;
    protected array $listColumns = array('id', 'gdrive_id');
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->gdAPI = new GoogleDriveRestAPI();
        $this->gdQueue = new GDriveQueue();
    }
    public function __debugInfo(): array {
        return \GDPlayer\Config\App::info();
    }
    protected function copy(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_GDRIVE_COPY_FAIL);
        }
        $list = (new GDriveAuth())->setCriteria('status', 1)->get(array('email'));
        foreach($list as $dt) {
            $this->gdAPI->setEmail($dt['email']);
            $this->gdAPI->setFileID($this->data['id']);
            $this->gdAPI->encryptTitle(true);
            $file = $this->gdAPI->copy();
            if ($file) {
                return $this->toJson(1, '', array('link' => "https://drive.google.com/file/d/{$file['id']}/view", 'id' => $file['id']));
            }
        }
        return $this->toJson(0, self::MESSAGE_GDRIVE_COPY_FAIL);
    }
    protected function delete(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_DELETE_FAIL);
        }
        $deleted = $this->gdQueue->setCriteria('id', $this->data['id'])->delete();
        return $this->toJson((int)$deleted, $deleted ? self::MESSAGE_DELETE_SUCCESS : self::MESSAGE_DELETE_FAIL);
    }
    public function list(): string {
        if (!($this->isAdmin)) {
            return $this->createJsonResponse($this->toDataTablesJson());
        }
        $qry = $this->extractDatatablesQry($this->data, $this->listColumns, 'id');
        $datatables = $this->gdQueue->datatables($qry, array('gdrive_id'));
        return $this->createJsonResponse($this->toDataTablesJson($datatables['data'], $datatables['recordsTotal'], $datatables['recordsFiltered']));
    }
    public function response(): string {
        return $this->defaultResponse($this, true);
    }
}
