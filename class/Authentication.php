<?php

require_once __DIR__ . '/../config/Database.php';

class Authentication {

    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->koneksi;
    }

    public function sudahLogin() {
        return isset($_SESSION['user']);
    }

    public function login($username, $password) {

        $query = "SELECT * FROM pengguna WHERE username = ?";

        $stmt = $this->db->prepare($query);

        if (!$stmt) {
            die("Query error: " . $this->db->error);
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            unset($user['password']);

            $_SESSION['user'] = $user;

            $stmt->close();

            return true;
        }

        $stmt->close();

        return false;
    }

    public function logout() {
        session_unset();
        session_destroy();
    }
}
?>