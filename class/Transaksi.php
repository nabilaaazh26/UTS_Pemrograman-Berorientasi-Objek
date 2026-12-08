
<?php
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/MencatatAktivitas.php";

class Transaksi {

    use MencatatAktivitas;

    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->koneksi;
    }

    // Menampilkan semua transaksi
    public function tampilkanSemua() {
        $this->catatAktivitas("Melihat semua transaksi");

        return $this->db->query(
            "SELECT transaksi.*, mahasiswa.nama_mahasiswa
             FROM transaksi
             JOIN mahasiswa
             ON transaksi.id_mahasiswa = mahasiswa.id_mahasiswa
             ORDER BY tanggal DESC"
        );
    }

    // Menambahkan transaksi
    public function tambah($idMahasiswa, $tanggal, $jenis, $nominal, $keterangan) {
        $stmt = $this->db->prepare(
            "INSERT INTO transaksi
            (id_mahasiswa, tanggal, jenis, nominal, keterangan)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "issis",
            $idMahasiswa,
            $tanggal,
            $jenis,
            $nominal,
            $keterangan
        );

        $berhasil = $stmt->execute();

        if ($berhasil) {
            $this->catatAktivitas("Menambahkan transaksi " . $jenis);
        }

        return $berhasil;
    }

    // Mengubah transaksi
    public function ubah($id, $idMahasiswa, $tanggal, $jenis, $nominal, $keterangan) {
        $stmt = $this->db->prepare(
            "UPDATE transaksi
             SET id_mahasiswa=?, tanggal=?, jenis=?, nominal=?, keterangan=?
             WHERE id_transaksi=?"
        );

        $stmt->bind_param(
            "issisi",
            $idMahasiswa,
            $tanggal,
            $jenis,
            $nominal,
            $keterangan,
            $id
        );

        $berhasil = $stmt->execute();

        if ($berhasil) {
            $this->catatAktivitas("Mengubah transaksi");
        }

        return $berhasil;
    }

    // Menghapus transaksi
    public function hapus($id) {
        $stmt = $this->db->prepare(
            "DELETE FROM transaksi WHERE id_transaksi=?"
        );

        $stmt->bind_param("i", $id);

        $berhasil = $stmt->execute();

        if ($berhasil) {
            $this->catatAktivitas("Menghapus transaksi");
        }

        return $berhasil;
    }

    // Menghitung total pemasukan
    public function totalPemasukan() {
        $hasil = $this->db->query(
            "SELECT SUM(nominal) AS total
             FROM transaksi WHERE jenis='Pemasukan'"
        );

        return $hasil->fetch_assoc()['total'] ?? 0;
    }

    // Menghitung total pengeluaran
    public function totalPengeluaran() {
        $hasil = $this->db->query(
            "SELECT SUM(nominal) AS total
             FROM transaksi WHERE jenis='Pengeluaran'"
        );

        return $hasil->fetch_assoc()['total'] ?? 0;
    }

    // Menghitung saldo
    public function hitungSaldo() {
        return $this->totalPemasukan() - $this->totalPengeluaran();
    }
}
?>