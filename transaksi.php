<?php
require_once __DIR__ . "/class/Transaksi.php";
require_once __DIR__ . "/class/Mahasiswa.php";

$transaksi = new Transaksi();
$mahasiswa = new Mahasiswa();
$pesan = "";

// Menambahkan transaksi
if (isset($_POST['tambah'])) {
    $berhasil = $transaksi->tambah(
        $_POST['id_mahasiswa'],
        $_POST['tanggal'],
        $_POST['jenis'],
        $_POST['nominal'],
        $_POST['keterangan']
    );

    $pesan = $berhasil ? "Transaksi berhasil ditambahkan!" : "Transaksi gagal ditambahkan!";
}

// Mengubah transaksi
if (isset($_POST['ubah'])) {
    $berhasil = $transaksi->ubah(
        $_POST['id'],
        $_POST['id_mahasiswa'],
        $_POST['tanggal'],
        $_POST['jenis'],
        $_POST['nominal'],
        $_POST['keterangan']
    );

    $pesan = $berhasil ? "Transaksi berhasil diubah!" : "Transaksi gagal diubah!";
}

// Menghapus transaksi
if (isset($_GET['hapus'])) {
    $berhasil = $transaksi->hapus($_GET['hapus']);
    $pesan = $berhasil ? "Transaksi berhasil dihapus!" : "Transaksi gagal dihapus!";
}

// Mengambil data transaksi untuk diedit
$dataEdit = null;

if (isset($_GET['edit'])) {
    // Data diambil langsung dari database
    $db = new Database();
    $stmt = $db->koneksi->prepare(
        "SELECT * FROM transaksi WHERE id_transaksi=?"
    );
    $stmt->bind_param("i", $_GET['edit']);
    $stmt->execute();
    $dataEdit = $stmt->get_result()->fetch_assoc();
}

$dataMahasiswa = $mahasiswa->tampilkanSemua();
$dataTransaksi = $transaksi->tampilkanSemua();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
</head>
<body>

<h1>DATA UANG JAJAN MAHASISWA</h1>

<a href="index.php">Kembali ke Beranda</a>

<hr>

<h2><?= $dataEdit ? "Edit Transaksi" : "Tambah Transaksi" ?></h2>

<form method="POST">

    <?php if ($dataEdit): ?>
        <input type="hidden" name="id"
        value="<?= htmlspecialchars($dataEdit['id_transaksi']) ?>">
    <?php endif; ?>

    Mahasiswa:
    <select name="id_mahasiswa" required>
        <option value="">Pilih Mahasiswa</option>

        <?php while ($m = $dataMahasiswa->fetch_assoc()): ?>
            <option value="<?= $m['id_mahasiswa'] ?>"
            <?= isset($dataEdit['id_mahasiswa']) &&
                $dataEdit['id_mahasiswa'] == $m['id_mahasiswa']
                ? 'selected' : '' ?>>
                <?= htmlspecialchars($m['nama_mahasiswa']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <br><br>

    Tanggal:
    <input type="date" name="tanggal" required
    value="<?= htmlspecialchars($dataEdit['tanggal'] ?? date('Y-m-d')) ?>">

    <br><br>

    Jenis:
    <select name="jenis" required>
        <option value="Pemasukan"
        <?= ($dataEdit['jenis'] ?? '') == 'Pemasukan' ? 'selected' : '' ?>>
            Pemasukan
        </option>

        <option value="Pengeluaran"
        <?= ($dataEdit['jenis'] ?? '') == 'Pengeluaran' ? 'selected' : '' ?>>
            Pengeluaran
        </option>
    </select>

    <br><br>

    Nominal:
    <input type="number" name="nominal" min="1" required
    value="<?= htmlspecialchars($dataEdit['nominal'] ?? '') ?>">

    <br><br>

    Keterangan:
    <input type="text" name="keterangan"
    value="<?= htmlspecialchars($dataEdit['keterangan'] ?? '') ?>">

    <br><br>

    <?php if ($dataEdit): ?>
        <button type="submit" name="ubah">Simpan Perubahan</button>
        <a href="transaksi.php">Batal</a>
    <?php else: ?>
        <button type="submit" name="tambah">Tambah Transaksi</button>
    <?php endif; ?>

</form>

<hr>

<h2>Daftar Transaksi</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Nama Mahasiswa</th>
        <th>Tanggal</th>
        <th>Jenis</th>
        <th>Nominal</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php while ($row = $dataTransaksi->fetch_assoc()): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama_mahasiswa']) ?></td>
        <td><?= htmlspecialchars($row['tanggal']) ?></td>
        <td><?= htmlspecialchars($row['jenis']) ?></td>
        <td>Rp <?= number_format($row['nominal'], 0, ',', '.') ?></td>
        <td><?= htmlspecialchars($row['keterangan'] ?? '') ?></td>
        <td>
            <a href="transaksi.php?edit=<?= $row['id_transaksi'] ?>">Edit</a> |
            <a href="transaksi.php?hapus=<?= $row['id_transaksi'] ?>"
            onclick="return confirm('Yakin ingin menghapus transaksi?')">
                Hapus
            </a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>