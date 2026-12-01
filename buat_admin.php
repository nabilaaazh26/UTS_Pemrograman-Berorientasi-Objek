
<?php
require_once __DIR__ . "/config/Database.php";

$db = new Database();

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";

$stmt = $db->koneksi->prepare(
    "INSERT INTO users (username, password, role)
     VALUES (?, ?, ?)"
);

$stmt->bind_param("sss", $username, $password, $role);

if ($stmt->execute()) {
    echo "Akun Admin berhasil dibuat!";
} else {
    echo "Gagal membuat akun: " . $stmt->error;
}
?>
