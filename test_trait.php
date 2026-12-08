
<?php
require_once __DIR__ . "/class/MencatatAktivitas.php";

class PengujianAktivitas
{
    use MencatatAktivitas;
}

// Membuat dua objek mahasiswa
$mahasiswa1 = new PengujianAktivitas();
$mahasiswa2 = new PengujianAktivitas();

// Menguji pencatatan aktivitas
$mahasiswa1->catatAktivitas("Menambahkan pemasukan");
$mahasiswa1->catatAktivitas("Menambahkan pengeluaran");

$mahasiswa2->catatAktivitas("Mengubah transaksi");

// Fungsi untuk menampilkan riwayat aktivitas
function tampilkanAktivitas($objek)
{
    $riwayat = $objek->tampilkanRiwayatAktivitas();

    if ($riwayat == "Belum ada riwayat aktivitas.") {
        echo "<p class='activity-empty'>$riwayat</p>";
        return;
    }

    $daftar = explode("\n", trim($riwayat));

    echo "<span class='activity-count'>";
    echo count($daftar) . " Aktivitas";
    echo "</span>";

    echo "<div class='activity-list'>";

    foreach ($daftar as $aktivitas) {
        $bagian = explode(" - ", $aktivitas, 2);

        echo "<div class='activity-item'>";
        echo "<h3>" . htmlspecialchars($bagian[0]) . "</h3>";
        echo "<small>" . htmlspecialchars($bagian[1] ?? "") . "</small>";
        echo "</div>";
    }

    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Aktivitas Mahasiswa</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .activity-header {
            background: linear-gradient(135deg, #A9D8F5, #DDF2FF);
            padding: 35px 25px;
            border-radius: 18px;
            text-align: center;
            margin-bottom: 25px;
        }

        .activity-header h1 {
            color: #35536B;
            margin-bottom: 8px;
        }

        .activity-header p {
            color: #547B99;
        }

        .activity-card {
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 22px;
        }

        .activity-card-blue {
            background: #DDF2FF;
            border: 2px solid #A9D8F5;
        }

        .activity-card-yellow {
            background: #FFF3C9;
            border: 2px solid #F5DF91;
        }

        .activity-card h2 {
            color: #547B99;
            margin-bottom: 20px;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .activity-item {
            background: #FFFFFF;
            padding: 17px 20px;
            border-radius: 10px;
            border-left: 5px solid #85C5EB;
        }

        .activity-item:nth-child(even) {
            border-left-color: #EBCB68;
        }

        .activity-item h3 {
            color: #426F91;
            font-size: 15px;
            margin-bottom: 6px;
        }

        .activity-item small {
            color: #8296A8;
            font-size: 12px;
        }

        .activity-count {
            display: inline-block;
            background: #A9D8F5;
            color: #35536B;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .activity-empty {
            background: #FFF0B8;
            color: #806A32;
            padding: 15px;
            border-radius: 10px;
        }

        .activity-note {
            background: #FFF3C9;
            border: 1px solid #F5DF91;
            color: #806A32;
            padding: 18px 22px;
            border-radius: 12px;
            margin-top: 25px;
            line-height: 1.6;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="activity-header">
        <h1>Riwayat Aktivitas</h1>
        <p>Pengujian Trait MencatatAktivitas</p>
    </div>

    <div class="activity-card activity-card-blue">
        <h2>Mahasiswa 1</h2>
        <?php tampilkanAktivitas($mahasiswa1); ?>
    </div>

    <div class="activity-card activity-card-yellow">
        <h2>Mahasiswa 2</h2>
        <?php tampilkanAktivitas($mahasiswa2); ?>
    </div>

    <div class="activity-note">
        <strong>Hasil Pengujian</strong><br>
        Pengujian berhasil apabila setiap objek mahasiswa
        memiliki riwayat aktivitas yang berbeda dan ditampilkan
        secara terpisah.
    </div>

</div>

</body>
</html>
