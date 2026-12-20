<?php


declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\Model\LoadBalancer;
use GDPlayer\Model\ViewLoadBalancer;
use Psr\Http\Message\ServerRequestInterface;
final class LoadBalancerAjax extends\GDPlayer\Helper\AjaxHelper {
    private const MESSAGE_DELETE_FAIL = 'The load balancer server failed to delete';
    private const MESSAGE_DELETE_SUCCESS = 'The load balancer server deleted successfully';
    private const MESSAGE_UPDATE_FAIL = 'The load balancer server failed to update';
    private const MESSAGE_UPDATE_SUCCESS = 'The load balancer server has been successfully updated';
    private LoadBalancer $mLB;
    private ViewLoadBalancer $vLB;
    protected array $listColumns = array('name', 'link', 'connections', 'playbacks', 'status', 'created', 'updated', 'public', 'id');
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->mLB = new LoadBalancer();
        $this->vLB = new ViewLoadBalancer();
    }
    public function __debugInfo(): array {
        return \GDPlayer\Config\App::info();
    }
    protected function delete(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_DELETE_FAIL);
        }
        $deleted = $this->mLB->setCriteria('id', $this->data['id'])->delete();
        return $this->toJson((int)$deleted, $deleted ? self::MESSAGE_DELETE_SUCCESS : self::MESSAGE_DELETE_FAIL);
    }
    protected function updateStatus(): string {
        if (empty($this->data['id']) || !isset($this->data['status'])) {
            return $this->toJson(0, self::MESSAGE_UPDATE_FAIL);
        }
        $updated = $this->mLB->setCriteria('id', $this->data['id'])->update(array('status' => (int)$this->data['status'], 'updated' => \time()));
        return $this->toJson((int)$updated, $updated ? self::MESSAGE_UPDATE_SUCCESS : self::MESSAGE_UPDATE_FAIL);
    }
    public function list(): string {
        if (!($this->isAdmin)) {
            return $this->createJsonResponse($this->toDataTablesJson());
        }
        $qry = $this->extractDatatablesQry($this->data, $this->listColumns, 'updated', 'desc');
        $datatables = $this->vLB->datatables($qry, array('name', 'link'));
        $data = \array_map(fn($item) => $item + array('slug' => 'load-balancers'), $datatables['data']);
        return $this->createJsonResponse($this->toDataTablesJson($data, $datatables['recordsTotal'], $datatables['recordsFiltered']));
    }
    public function response(): string {
        return $this->defaultResponse($this, true);
    }
}
