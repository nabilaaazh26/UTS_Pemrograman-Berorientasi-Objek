<?php

class Authorization {

    public function cekLogin() {
        if (!isset($_SESSION['user'])) {
            header("Location: login.php");
            exit;
        }
    }

    public function cekRole($role) {
        $this->cekLogin();

        $roleLogin = strtolower(trim($_SESSION['user']['role'] ?? ''));

        if ($roleLogin !== strtolower(trim($role))) {
            header("Location: index.php");
            exit;
        }
    }

    public function isAdmin() {
        return isset($_SESSION['user']) &&
            strtolower(trim($_SESSION['user']['role'] ?? '')) === 'admin';
    }

    public function isMahasiswa() {
        return isset($_SESSION['user']) &&
            strtolower(trim($_SESSION['user']['role'] ?? '')) === 'mahasiswa';
    }
}