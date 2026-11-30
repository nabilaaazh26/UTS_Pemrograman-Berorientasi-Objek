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
</html>