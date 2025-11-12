<?php
namespace Controllers;

use Models\AdminMember;

class LoginController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->model = new AdminMember();
    }

    public function index()
    {
        $this->view('login');
    }

    public function postLogin()
    {
        $login_id = (string)$_POST['login_id'];
        $login_pass = (string)$_POST['password'];

        $user_data = $this->model->getUser($login_id);
        $user_password = $user_data['password'] ?? '';

        if (!isset($user_data) || !password_verify($login_pass, $user_password)) {
            $mode = 'err';
            $err_msg = '아이디 또는 비밀번호가 일치하지 않습니다.';

            $this->view('login', ['mode' => $mode, 'err_msg' => $err_msg]);
        } else {
            $_SESSION['login_id'] = $login_id;
            header('Location: https://' . $_SERVER['HTTP_HOST'] . $this->basic_directory . 'index.php');
        }
    }

    public function getLogout()
    {
        session_destroy();
        header('Location: https://' . $_SERVER['HTTP_HOST'] . $this->basic_directory . 'index.php');
    }
}