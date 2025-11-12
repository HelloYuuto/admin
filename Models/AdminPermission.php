<?php
namespace Models;

use Exception;
use PDO;

class AdminPermission extends Model
{
    private $table = 'admin_permissions';

    public function __construct()
    {
        parent::__construct();
    }

    public function getUserPermission($user_idx)
    {
        $sql = "select * from `". $this->table ."` where `user_idx` = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(1, $user_idx, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function saveUserPermission($user_idx, $menus)
    {
        try {
            $sql = "update `". $this->table ."` set `menu_idx` = ? where `user_idx` = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(1, $menus, PDO::PARAM_STR);
            $stmt->bindValue(2, $user_idx, PDO::PARAM_STR);
            $stmt->execute();
        } catch (Exception $e) {
            echo 'Error: ' .$e->getMessage();
        }
    }
}