<<<<<<< HEAD
<?php
require_once __DIR__ . "/class/Mahasiswa.php";

$mahasiswa = new Mahasiswa();
$pesan = "";

// Menambah data
if (isset($_POST['tambah'])) {
    $berhasil = $mahasiswa->tambah(
        $_POST['nim'],
        $_POST['nama'],
        $_POST['kelas']
    );

    $pesan = $berhasil ? "Data berhasil ditambahkan!" : "Data gagal ditambahkan!";
}

// Mengubah data
if (isset($_POST['ubah'])) {
    $berhasil = $mahasiswa->ubah(
        $_POST['id'],
        $_POST['nim'],
        $_POST['nama'],
        $_POST['kelas']
    );

    $pesan = $berhasil ? "Data berhasil diubah!" : "Data gagal diubah!";
}

// Menghapus data
if (isset($_GET['hapus'])) {
    $berhasil = $mahasiswa->hapus($_GET['hapus']);
    $pesan = $berhasil ? "Data berhasil dihapus!" : "Data gagal dihapus!";
}

// Mengambil data untuk diedit
$dataEdit = null;

if (isset($_GET['edit'])) {
    $dataEdit = $mahasiswa->cari($_GET['edit']);
}

// Menampilkan seluruh data
$dataMahasiswa = $mahasiswa->tampilkanSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
</head>
<body>

<h1>DATA MAHASISWA</h1>

<a href="index.php">Kembali ke Beranda</a>

<hr>

<h2><?= $dataEdit ? "Edit Mahasiswa" : "Tambah Mahasiswa" ?></h2>

<form method="POST">

    <?php if ($dataEdit): ?>
        <input type="hidden" name="id"
        value="<?= htmlspecialchars($dataEdit['id_mahasiswa']) ?>">
    <?php endif; ?>

    NIM:
    <input type="text" name="nim" required
    value="<?= htmlspecialchars($dataEdit['nim'] ?? '') ?>">
    <br><br>

    Nama Mahasiswa:
    <input type="text" name="nama" required
    value="<?= htmlspecialchars($dataEdit['nama_mahasiswa'] ?? '') ?>">
    <br><br>

    Kelas:
    <input type="text" name="kelas" required
    value="<?= htmlspecialchars($dataEdit['kelas'] ?? '') ?>">
    <br><br>

    <?php if ($dataEdit): ?>
        <button type="submit" name="ubah">Simpan Perubahan</button>
        <a href="mahasiswa.php">Batal</a>
    <?php else: ?>
        <button type="submit" name="tambah">Tambah Data</button>
    <?php endif; ?>

</form>

<hr>

<h2>Daftar Mahasiswa</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php while ($row = $dataMahasiswa->fetch_assoc()): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nim']) ?></td>
        <td><?= htmlspecialchars($row['nama_mahasiswa']) ?></td>
        <td><?= htmlspecialchars($row['kelas']) ?></td>
        <td>
            <a href="mahasiswa.php?edit=<?= $row['id_mahasiswa'] ?>">Edit</a> |
            <a href="mahasiswa.php?hapus=<?= $row['id_mahasiswa'] ?>"
            onclick="return confirm('Yakin ingin menghapus data?')">
                Hapus
            </a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
=======
<?php
session_start();

require_once __DIR__ . "/class/Mahasiswa.php";
require_once __DIR__ . "/class/Authorization.php";

// Halaman khusus admin
$akses = new Authorization();
$akses->cekRole('admin');

$mahasiswa = new Mahasiswa();
$pesan = "";
$dataEdit = null;

// Menambah data mahasiswa
if (isset($_POST['tambah'])) {
    $berhasil = $mahasiswa->tambah(
        $_POST['nim'],
        $_POST['nama'],
        $_POST['kelas']
    );

    $pesan = $berhasil
        ? "Data berhasil ditambahkan!"
        : "Data gagal ditambahkan!";
}

// Mengubah data mahasiswa
if (isset($_POST['ubah'])) {
    $berhasil = $mahasiswa->ubah(
        $_POST['id'],
        $_POST['nim'],
        $_POST['nama'],
        $_POST['kelas']
    );

    $pesan = $berhasil
        ? "Data berhasil diubah!"
        : "Data gagal diubah!";
}

// Menghapus data mahasiswa
if (isset($_GET['hapus'])) {
    $berhasil = $mahasiswa->hapus($_GET['hapus']);

    $pesan = $berhasil
        ? "Data berhasil dihapus!"
        : "Data gagal dihapus!";
}

// Mengambil data untuk diedit
if (isset($_GET['edit'])) {
    $dataEdit = $mahasiswa->cari($_GET['edit']);
}

// Menampilkan seluruh mahasiswa
$dataMahasiswa = $mahasiswa->tampilkanSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Mahasiswa - Uang Jajan Mahasiswa</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>DATA UANG JAJAN MAHASISWA</h1>
        <p>Kelola data mahasiswa dengan mudah</p>
    </div>

    <p>
        <a href="index.php">Kembali ke Beranda</a>
    </p>

    <!-- Form Tambah dan Edit Mahasiswa -->
    <div class="card">

        <h2 class="section-title">
            <?= $dataEdit ? "Edit Mahasiswa" : "Tambah Mahasiswa" ?>
        </h2>

        <form method="POST">

            <?php if ($dataEdit): ?>
                <input type="hidden" name="id"
                    value="<?= htmlspecialchars($dataEdit['id_mahasiswa']) ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" required
                    value="<?= htmlspecialchars($dataEdit['nim'] ?? '') ?>"
                    placeholder="Masukkan NIM">
            </div>

            <div class="form-group">
                <label>Nama Mahasiswa</label>
                <input type="text" name="nama" required
                    value="<?= htmlspecialchars($dataEdit['nama_mahasiswa'] ?? '') ?>"
                    placeholder="Masukkan nama mahasiswa">
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas" required
                    value="<?= htmlspecialchars($dataEdit['kelas'] ?? '') ?>"
                    placeholder="Masukkan kelas">
            </div>

            <?php if ($dataEdit): ?>

                <button type="submit" name="ubah">
                    Simpan Perubahan
                </button>

                <a href="mahasiswa.php">Batal</a>

            <?php else: ?>

                <button type="submit" name="tambah">
                    + Tambah Data
                </button>

            <?php endif; ?>

        </form>

    </div>

    <!-- Pesan -->
    <?php if ($pesan != ""): ?>
        <p class="welcome">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <!-- Daftar Mahasiswa Khusus Admin -->
    <div class="card">

        <h2 class="section-title">Daftar Mahasiswa</h2>

        <div style="overflow-x:auto;">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $no = 1; ?>

                    <?php while ($row = $dataMahasiswa->fetch_assoc()): ?>

                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nim']) ?></td>
                            <td><?= htmlspecialchars($row['nama_mahasiswa']) ?></td>
                            <td><?= htmlspecialchars($row['kelas']) ?></td>

                            <td>
                                <a href="mahasiswa.php?edit=<?= $row['id_mahasiswa'] ?>">
                                    Edit
                                </a>

                                |

                                <a href="mahasiswa.php?hapus=<?= $row['id_mahasiswa'] ?>"
                                   onclick="return confirm('Yakin ingin menghapus data?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                </tbody>
            </table>

        </div>

    </div>

</div>

</body>
>>>>>>> 47159d4 (Update aplikasi uang jajan mahasiswa)
</html>