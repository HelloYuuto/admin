<?php
namespace Models;

use Models\AdminMember;

class AdminMenu extends Model
{
    private $table = 'admin_menus';

    public function getAllMenus()
    {
        $sql = "select * from `". $this->table ."` where `parent_idx` is null order by idx";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getUserMenus($idx)
    {
        $user_model = new AdminMember();
        $user_data = $user_model->getUserByIdx($idx);
        $user_permission_data = $user_model->getUserPermission($idx);
        if($user_permission_data) {
            $user_permission = explode(',', $user_permission_data['menu_idx']);
        } else {
            $user_permission = [];
        }

        if ($user_data && $user_permission_data) {
            $in = str_repeat('?,', count($user_permission) - 1) . '?';
            $sql = "select * from `". $this->table ."` where `parent_idx` is null and `idx` in (". $in .") order by idx";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($user_permission);
            return $stmt->fetchAll();
        } else {
            return [];
        }
    }
}