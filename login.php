<?php
session_start();

require_once __DIR__ . "/class/Authentication.php";

$auth = new Authentication();
$pesan = "";

// Jika sudah login, langsung ke beranda
if ($auth->sudahLogin()) {
    header("Location: index.php");
    exit;
}

// Proses login
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($auth->login($username, $password)) {
        header("Location: index.php");
        exit;
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Uang Jajan Mahasiswa</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="login-container">

    <div class="login-card">

        <div class="login-header">
            <h1>UANG JAJAN MAHASISWA</h1>
            <p>Sistem Informasi Keuangan Mahasiswa</p>
        </div>

        <h2>Selamat Datang!</h2>

        <p class="login-desc">
            Silakan login untuk melanjutkan
        </p>

        <?php if ($pesan != ""): ?>
            <div class="error-message">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Masukkan username"
                    required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required>
            </div>

            <button type="submit" name="login" class="login-btn">
                Masuk
            </button>

        </form>

        <div class="login-footer">
            © 2026 Uang Jajan Mahasiswa
        </div>

    </div>

</div>

</body>
</html>