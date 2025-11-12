<?php
namespace Controllers;

use Models\AdminMember;
use Models\AdminMenu;

class Controller
{
    protected $model;
    protected $admin_menus;
    protected $basic_directory = '/admin/';
    protected $is_logged = false;
    protected $logged_user_info;

    public function __construct()
    {
        if (!isset($_SESSION)) session_start();

        $menus_model = new AdminMenu();

        // 로그인 여부 체크
        if (isset($_SESSION['login_id'])) {
            $this->is_logged = true;

            $user_model = new AdminMember();
            $this->logged_user_info = $user_model->getUser($_SESSION['login_id']);

            // 관리자 메뉴 불러오기
            $this->admin_menus = $menus_model->getUserMenus($this->logged_user_info['idx']);
        } else {
            $this->admin_menus = [];

            if (!in_array(basename($_SERVER['PHP_SELF']), ['login.php', 'login_check.php', 'logout.php'])) {
                header('Location: https://' . $_SERVER['HTTP_HOST'] . $this->basic_directory . 'login.php');
            }
        }
    }

    protected function view($view, $data = [])
    {
        extract($data);
        require_once "./views/" . $view . ".php";
    }
}