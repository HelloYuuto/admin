<?php
namespace Models;

use PDO;
use PDOException;

class Model
{
    public $pdo;
    private $host = 'localhost';
    private $db_user = 'user';
    private $db_pwd = 'password';
    private $database = 'database';

    public function __construct()
    {
        try {
            $this->pdo = new PDO("mysql:host=$this->host;dbname=$this->database", $this->db_user, $this->db_pwd, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo 'Connection failed: ' . $e->getMessage();
        }
    }
}