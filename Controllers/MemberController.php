<?php
namespace Controllers;

use Models\AdminMember;
use Models\AdminMenu;

class MemberController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->model = new AdminMember();
    }

    public function index()
    {
        $user_lists = $this->model->getUserList();
        $user_info = $this->logged_user_info;

        $this->view('member_list', ['user_lists' => $user_lists, 'user_info' => $user_info]);
    }

    public function getJoin()
    {
        $this->view('join');
    }

    public function postJoin()
    {
        $data = [
            'login_id' => (string)$_POST['login_id'],
            'password' => (string)$_POST['password']
        ];

        $user_data = $this->model->getUser($data['login_id']);
        if ($user_data) {
            $mode = 'err';
            $err_msg = '현재 사용 중인 아이디입니다.';

            $this->view('join', ['mode' => $mode, 'err_msg' => $err_msg]);
        } else {
            $this->model->addUser($data);
            $msg = $data['login_id'] . ' 아이디가 추가되었습니다.';

            $this->view('msg', ['msg' => $msg]);
        }
    }

    public function deleteUser()
    {
        $idx = (string)$_GET['idx'];
        $user_data = $this->model->getUserByIdx($idx);
        if ($user_data) {
            $this->model->deleteUser($idx);
            $msg = $user_data['login_id'] . ' 아이디가 삭제되었습니다.';
        } else {
            $msg = $idx . ' 아이디를 찾을 수 없습니다.';
        }

        $this->view('delete_member', ['msg' => $msg]);
    }

    public function getPermission()
    {
        $menu_model = new AdminMenu();
        $all_menu = $menu_model->getAllMenus();

        $idx = (string)$_GET['idx'];
        $user_data = $this->model->getUserByIdx($idx);
        $user_permission_data = $this->model->getUserPermission($idx);
        if($user_permission_data) {
            $user_permission = explode(',', $user_permission_data['menu_idx']);
        } else {
            $user_permission = [];
        }

        $this->view('member_permission', ['all_menu' => $all_menu, 'user_data' => $user_data, 'user_permission' => $user_permission]);
    }

    public function postPermission()
    {
        $user_idx = (string)$_POST['user_idx'];
        $menus = implode(',', $_POST['menus']);
        $user_data = $this->model->getUserByIdx($user_idx);
        $this->model->saveUserPermission($user_idx, $menus);

        $msg = $user_data['login_id'] . ' 아이디의 메뉴 접근권한이 수정되었습니다.';

        $this->view('msg', ['msg' => $msg]);
    }
}