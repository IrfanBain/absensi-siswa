<?php
require_once __DIR__ . '/../Models/Admin.php';
require_once __DIR__ . '/../Models/Guru.php';
require_once __DIR__ . '/../Exceptions/LoginException.php';

class AuthController {
    public function login() {
        $username = $_POST['username'];
        $password = $_POST['password'];

        
        $user = new Admin(); 

        if ($user->login($username, $password)) {
           
            if ($_SESSION['role'] == 'admin') {
                header("Location: views/dashboard_admin.php");
            } else {
                header("Location: views/dashboard_guru.php");
            }
            exit;
        } else {
            throw new LoginException("Username atau Password salah!");
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: index.php");
        exit;
    }
}