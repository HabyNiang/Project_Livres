<?php
session_start();

class AuthController {
    private $username = "admin";
    private $password = "admin123"; // À changer en production

    public function login($username, $password) {
        if ($username === $this->username && $password === $this->password) {
            $_SESSION['admin_logged'] = true;
            $_SESSION['username'] = $username;
            return true;
        }
        return false;
    }

    public function logout() {
        session_destroy();
        header("Location: login.php");
        exit();
    }

    public function isLoggedIn() {
        return isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true;
    }

    public function checkAuth() {
        if (!$this->isLoggedIn()) {
            header("Location: login.php");
            exit();
        }
    }
}
?>