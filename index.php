<<<<<<< HEAD
<?php
require_once __DIR__ . "/class/Transaksi.php";

$transaksi = new Transaksi();

$pemasukan = $transaksi->totalPemasukan();
$pengeluaran = $transaksi->totalPengeluaran();
$saldo = $transaksi->hitungSaldo();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Uang Jajan Mahasiswa</title>
</head>
<body>

    <h1>SISTEM INFORMASI UANG JAJAN MAHASISWA</h1>
    <p>Selamat Datang di Sistem Informasi Uang Jajan Mahasiswa</p>

    <hr>

    <h2>Ringkasan Keuangan</h2>

    <p>Total Pemasukan:
        Rp <?= number_format($pemasukan, 0, ',', '.') ?>
    </p>

    <p>Total Pengeluaran:
        Rp <?= number_format($pengeluaran, 0, ',', '.') ?>
    </p>

    <p>Saldo:
        Rp <?= number_format($saldo, 0, ',', '.') ?>
    </p>

    <hr>

    <h2>Menu</h2>

    <a href="mahasiswa.php">Data Mahasiswa</a>
    <br><br>

    <a href="transaksi.php">Data Transaksi</a>

</body>
=======
<?php
session_start();

require_once __DIR__ . "/class/Transaksi.php";
require_once __DIR__ . "/class/Authorization.php";

$akses = new Authorization();
$akses->cekLogin();

$transaksi = new Transaksi();

$pemasukan = $transaksi->totalPemasukan();
$pengeluaran = $transaksi->totalPengeluaran();
$saldo = $transaksi->hitungSaldo();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Uang Jajan Mahasiswa</title>
    <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

<div class="container">

    <div class="header dashboard-header">
        <h1>Uang Jajan Mahasiswa</h1>
        <p>Sistem Informasi Pengelolaan Keuangan Mahasiswa</p>
    </div>

    <div class="welcome-card">
        <h2>
            Halo, <?= htmlspecialchars($_SESSION['user']['username']) ?>! 👋
        </h2>
        <p>Selamat datang di dashboard keuanganmu.</p>
    </div>

    <h2 class="section-title">Ringkasan Keuangan</h2>

    <div class="dashboard-summary-grid">

        <div class="dashboard-card income">
            <div class="dashboard-icon">💵</div>
            <h3>Total Pemasukan</h3>
            <p>Rp <?= number_format($pemasukan, 0, ',', '.') ?></p>
        </div>

        <div class="dashboard-card expense">
            <div class="dashboard-icon">🛍️</div>
            <h3>Total Pengeluaran</h3>
            <p>Rp <?= number_format($pengeluaran, 0, ',', '.') ?></p>
        </div>

        <div class="dashboard-card balance">
            <div class="dashboard-icon">💰</div>
            <h3>Total Saldo</h3>
            <p>Rp <?= number_format($saldo, 0, ',', '.') ?></p>
        </div>

    </div>

    <div class="card dashboard-menu">

        <h2 class="section-title">Menu Utama</h2>

        <div class="menu-grid">

            <?php if ($akses->isAdmin()): ?>
            <a href="mahasiswa.php" class="menu-item">
                <span>👩🏻‍🎓</span>
                <h3>Data Mahasiswa</h3>
                <p>Kelola data mahasiswa</p>
            </a>
            <?php endif; ?>

            <a href="transaksi.php" class="menu-item">
                <span>💳</span>
                <h3>Data Transaksi</h3>
                <p>Kelola pemasukan dan pengeluaran</p>
            </a>

        </div>

        <a href="logout.php" class="btn logout-btn">
            Keluar dari Akun
        </a>

    </div>

    <div class="dashboard-footer">
        Uang Jajan Mahasiswa © 2026
    </div>

</div>

</body>
>>>>>>> 47159d4 (Update aplikasi uang jajan mahasiswa)
</html>