<?php


declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\Model\GDriveAuth;
use GDPlayer\Model\GDriveMirror;
use GDPlayer\Service\InstanceCache;
use Psr\Http\Message\ServerRequestInterface;
final class GDriveAccountAjax extends\GDPlayer\Helper\AjaxHelper {
    private const MESSAGE_DELETE_FAIL = 'The account failed to delete';
    private const MESSAGE_DELETE_SUCCESS = 'The account has been deleted successfully';
    private const MESSAGE_STATUS_UPDATE_FAIL = 'The account status failed to update';
    private const MESSAGE_STATUS_UPDATE_SUCCESS = 'The account status has been successfully updated';
    private GDriveAuth $gdAuth;
    protected array $listColumns = array('id', 'email', 'bypass', 'status', 'created', 'updated');
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->gdAuth = new GDriveAuth();
    }
    public function __debugInfo(): array {
        return \GDPlayer\Config\App::info();
    }
    protected function delete(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_DELETE_FAIL);
        }
        $data = $this->gdAuth->setCriteria('id', $this->data['id'])->getOne(array('email'));
        if ($data) {
            (new GDriveMirror())->deleteByMirrorEmail($data['email']);
            InstanceCache::deleteItemsByTag('gdrive-files');
        }
        $deleted = $this->gdAuth->setCriteria('id', $this->data['id'])->delete();
        return $this->toJson((int)$deleted, $deleted ? self::MESSAGE_DELETE_SUCCESS : self::MESSAGE_DELETE_FAIL);
    }
    protected function updateBypass(): string {
        return $this->updateStatus();
    }
    protected function updateStatus(): string {
        if (empty($this->data['id']) || !isset($this->data['status']) || !\in_array($this->action, array('updateStatus', 'updateBypass'), true)) {
            return $this->toJson(0, self::MESSAGE_STATUS_UPDATE_FAIL);
        }
        $column = $this->action === 'updateBypass' ? 'bypass' : 'status';
        $updated = $this->gdAuth->setCriteria('id', $this->data['id'])->update(array($column => (int)$this->data['status'], 'updated' => \time()));
        return $this->toJson((int)$updated, $updated ? self::MESSAGE_STATUS_UPDATE_SUCCESS : self::MESSAGE_STATUS_UPDATE_FAIL);
    }
    public function list(): string {
        if (!($this->isAdmin)) {
            return $this->toDataTablesJson();
        }
        $qry = $this->extractDatatablesQry($this->data, $this->listColumns, 'updated');
        $datatables = $this->gdAuth->datatables($qry, array('email'));
        return $this->toDataTablesJson($datatables['data'], $datatables['recordsTotal'], $datatables['recordsFiltered']);
    }
    public function response(): string {
        return $this->defaultResponse($this, true);
    }
}
