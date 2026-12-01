<?php
require_once __DIR__ . "/Pengguna.php";
require_once __DIR__ . "/../config/Database.php";

class Mahasiswa extends Pengguna {
    private $nim;
    private $kelas;
    private $db;

    public function __construct($nama = "", $nim = "", $kelas = "") {
        parent::__construct($nama);
        $this->nim = $nim;
        $this->kelas = $kelas;

        $database = new Database();
        $this->db = $database->koneksi;
    }

    public function tampilkanIdentitas() {
        return "Nama: " . $this->nama .
               " | NIM: " . $this->nim .
               " | Kelas: " . $this->kelas;
    }

    public function tampilkanSemua() {
        return $this->db->query("SELECT * FROM mahasiswa");
    }

    public function tambah($nim, $nama, $kelas) {
        $stmt = $this->db->prepare(
            "INSERT INTO mahasiswa (nim, nama_mahasiswa, kelas) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $nim, $nama, $kelas);
        return $stmt->execute();
    }

    public function ubah($id, $nim, $nama, $kelas) {
        $stmt = $this->db->prepare(
            "UPDATE mahasiswa SET nim=?, nama_mahasiswa=?, kelas=? WHERE id_mahasiswa=?"
        );
        $stmt->bind_param("sssi", $nim, $nama, $kelas, $id);
        return $stmt->execute();
    }

    public function hapus($id) {
        $stmt = $this->db->prepare(
            "DELETE FROM mahasiswa WHERE id_mahasiswa=?"
        );
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function cari($id) {
        $stmt = $this->db->prepare(
            "SELECT * FROM mahasiswa WHERE id_mahasiswa=?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}
?>