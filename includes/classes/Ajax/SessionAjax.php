<?php


declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\Model\Session;
use Psr\Http\Message\ServerRequestInterface;
final class SessionAjax extends\GDPlayer\Helper\AjaxHelper {
    private const MESSAGE_DELETE_FAIL = 'The session failed to delete';
    private const MESSAGE_DELETE_SUCCESS = 'The session has been successfully deleted';
    private Session $session;
    protected array $listColumns = array('id', 'username', 'ip', 'useragent', 'created', 'expires');
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->session = new Session();
    }
    public function __debugInfo(): array {
        return \GDPlayer\Config\App::info();
    }
    protected function delete(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_DELETE_FAIL);
        }
        $deleted = $this->session->setCriteria('id', $this->data['id'])->delete();
        return $this->toJson((int)$deleted, $deleted ? self::MESSAGE_DELETE_SUCCESS : self::MESSAGE_DELETE_FAIL);
    }
    public function list(): string {
        if (!($this->isAdmin)) {
            return $this->toDataTablesJson();
        }
        $qry = $this->extractDatatablesQry($this->data, $this->listColumns, 'expires', 'desc');
        $datatables = $this->session->datatables($qry, array('ip', 'useragent', 'username'));
        return $this->createJsonResponse($this->toDataTablesJson($datatables['data'], $datatables['recordsTotal'], $datatables['recordsFiltered']));
    }
    public function response(): string {
        return $this->defaultResponse($this, true);
    }
}
