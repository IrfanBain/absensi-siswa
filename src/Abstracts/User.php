<?php
require_once __DIR__ . '/../../config/Database.php';

abstract class User {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function login($username, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :u");
        $stmt->execute(['u' => $username]);
        $data = $stmt->fetch();

        if ($data) {

            if (password_verify($password, $data->password) || $password == $data->password) {
                
                if (session_status() == PHP_SESSION_NONE) session_start();
                $_SESSION['user_id'] = $data->id_user;
                $_SESSION['role'] = $data->role;
                $_SESSION['nama'] = $data->nama_lengkap;
                return true;
            }
        }
        return false;
    }

    abstract public function getRedirectUrl();
}