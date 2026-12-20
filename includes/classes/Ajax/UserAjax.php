<?php
/* Deobfuscated with Pyxsoft Anti Malware - https://www.pyxsoft.com */

declare(strict_types = 1) ;
namespace GDPlayer\Ajax;
use GDPlayer\Model\User;
use GDPlayer\Model\ViewUser;
use GDPlayer\Service\Login;
use Psr\Http\Message\ServerRequestInterface;
final class UserAjax extends\GDPlayer\Helper\AjaxHelper {
    private const MESSAGE_DELETE_FAIL = 'The user failed to delete';
    private const MESSAGE_DELETE_SUCCESS = 'The user has been successfully deleted';
    private const MESSAGE_EMAIL_EMPTY = 'Email address is required';
    private const MESSAGE_EMAIL_UPDATE_FAIL = 'The email address failed to update';
    private const MESSAGE_EMAIL_UPDATE_SUCCESS = 'The email address has been successfully updated. Please re-login';
    private const MESSAGE_EMAIL_USED = 'The email address is already in use by another user';
    private const MESSAGE_USERNAME_UPDATE_FAIL = 'The username failed to update';
    private const MESSAGE_USERNAME_UPDATE_SUCCESS = 'The username has been successfully updated. Please re-login';
    private User $mUsers;
    private Login $session;
    private ViewUser $vwUser;
    protected array $listColumns = array('name', 'user', 'email', 'status', 'created', 'updated', 'role', 'videos', 'id');
    public function __construct(protected ServerRequestInterface $request) {
        parent::__construct($this->request);
        $this->session = new Login();
        $this->mUsers = new User();
        $this->vwUser = new ViewUser();
    }
    public function __debugInfo(): array {
        return \GDPlayer\Config\App::info();
    }
    private static function userRoles(?int $selectIndex = 1): string {
        $roles = array('Admin', 'User', 'Premium');
        return $roles[$selectIndex] ?? 'User';
    }
    protected function createSearchQuery(string $search = ''): ViewUser {
        if (empty($search)) {
            return $this->vwUser;
        }
        $search .= '%';
        $this->vwUser->setMultiCriteria(array(array('email', $search, 'LIKE'), array('user', $search, 'LIKE', 'OR'), array('name', $search, 'LIKE', 'OR')));
        return $this->vwUser;
    }
    protected function delete(): string {
        if (empty($this->data['id'])) {
            return $this->toJson(0, self::MESSAGE_DELETE_FAIL);
        }
        $deleted = $this->mUsers->setCriteria('id', $this->data['id'])->delete();
        return $this->toJson((int)$deleted, $deleted ? self::MESSAGE_DELETE_SUCCESS : self::MESSAGE_DELETE_FAIL);
    }
    protected function editEmail(): string {
        if (empty($this->data['email']) || !\validateEmail($this->data['email'])) {
            return $this->toJson(0, self::MESSAGE_EMAIL_EMPTY);
        }
        if ($this->mUsers->setMultiCriteria(array(array('id', $this->currentUser['id'] ?? '0', '<>'), array('email', $this->data['email'], '=', 'AND')))->hasData()) {
            $result = $this->toJson(0, self::MESSAGE_EMAIL_USED);
        } else {
            $updated = $this->mUsers->setCriteria('id', $this->currentUser['id'] ?? '0')->update(array('email' => $this->data['email'], 'updated' => \time()));
            if ($updated) {
                $result = $this->toJson(1, self::MESSAGE_EMAIL_UPDATE_SUCCESS);
                $this->session->logout();
            } else {
                $result = $this->toJson(0, self::MESSAGE_EMAIL_UPDATE_FAIL);
            }
        }
        return $result;
    }
    protected function editUsername(): string {
        if (empty($this->data['user'])) {
            return $this->toJson(0, self::MESSAGE_EMAIL_EMPTY);
        }
        if ($this->mUsers->setMultiCriteria(array(array('id', $this->currentUser['id'] ?? '0', '<>'), array('user', $this->data['user'], '=', 'AND')))->hasData()) {
            $result = $this->toJson(0, self::MESSAGE_EMAIL_USED);
        } else {
            $updated = $this->mUsers->setCriteria('id', $this->currentUser['id'] ?? '0')->update(array('user' => $this->data['user'], 'updated' => \time()));
            if ($updated) {
                $result = $this->toJson(1, self::MESSAGE_USERNAME_UPDATE_SUCCESS);
                $this->session->logout();
            } else {
                $result = $this->toJson(0, self::MESSAGE_USERNAME_UPDATE_FAIL);
            }
        }
        return $result;
    }
    public function list(): string {
        if (!($this->isAdmin)) {
            return $this->toDataTablesJson();
        }
        $qry = $this->extractDatatablesQry($this->data, $this->listColumns, 'updated', 'desc');
        $data = array();
        $list = $this->createSearchQuery($qry['search'])->setLimit($qry['start'], $qry['length'])->setOrderBy($qry['orderBy'], $qry['orderDir'])->get($this->listColumns);
        foreach($list as $dt) {
            $newData = $dt;
            $newData['role'] = self::userRoles((int)$dt['role']);
            $data[] = $newData;
        }
        return $this->createJsonResponse($this->toDataTablesJson($data, $this->vwUser->getTotalRows(), $this->createSearchQuery($qry['search'])->getNumRows()));
    }
    public function response(): string {
        return $this->defaultResponse($this);
    }
}
