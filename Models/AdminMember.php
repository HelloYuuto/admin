<?php
namespace Models;

use Exception;
use PDO;
use Models\AdminPermission;

class AdminMember extends Model
{
    private $table = 'admin_members';

    public function __construct()
    {
        parent::__construct();
    }

    public function getUser($login_id)
    {
        $sql = "select * from `". $this->table ."` where `login_id` = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(1, $login_id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getUserByIdx($idx)
    {
        $sql = "select * from `". $this->table ."` where `idx` = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(1, $idx, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getUserList()
    {
        $sql = "select * from `". $this->table ."` order by `idx` desc";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function addUser($data)
    {
        try {
            $sql = "insert into `". $this->table ."` (`login_id`, `password`) values (?, ?)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(1, $data['login_id'], PDO::PARAM_STR);
            $stmt->bindValue(2, password_hash($data['password'], PASSWORD_DEFAULT), PDO::PARAM_STR);
            $stmt->execute();
        } catch (Exception $e) {
            echo 'Error: ' .$e->getMessage();
        }
    }

    public function deleteUser($idx)
    {
        try {
            $sql = "delete from `". $this->table ."` where `idx` = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(1, $idx, PDO::PARAM_STR);
            $stmt->execute();
        } catch (Exception $e) {
            echo 'Error: ' .$e->getMessage();
        }
    }

    public function getUserPermission($idx)
    {
        $permission_model = new AdminPermission();
        return $permission_model->getUserPermission($idx);
    }

    public function saveUserPermission($user_idx, $menus)
    {
        $permission_model = new AdminPermission();
        return $permission_model->saveUserPermission($user_idx, $menus);
    }
}