
<?php

trait MencatatAktivitas
{
    private array $riwayatAktivitas = [];

    public function catatAktivitas($aktivitas)
    {
        $this->riwayatAktivitas[] = [
            "aktivitas" => $aktivitas,
            "waktu" => date("Y-m-d H:i:s")
        ];
    }

    public function tampilkanRiwayatAktivitas()
    {
        if (empty($this->riwayatAktivitas)) {
            return "Belum ada riwayat aktivitas.";
        }

        $hasil = "";

        foreach ($this->riwayatAktivitas as $data) {
            $hasil .= $data["aktivitas"] .
                      " - " . $data["waktu"] . "\n";
        }

        return $hasil;
    }
}
?>
