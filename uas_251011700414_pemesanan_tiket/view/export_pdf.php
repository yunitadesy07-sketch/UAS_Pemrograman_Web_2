<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../config/Database.php';
require_once '../model/Tiket.php';

$database = new Database();
$db = $database->getConnection();
$tiket = new Tiket($db);
$stmt = $tiket->readAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan PDF Pemesanan Tiket</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        
        /* Menyembunyikan tombol cetak saat diexport ke PDF */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Data Pemesanan Tiket</h2>
        <p>Aplikasi Manajemen Pemesanan - Dibuat oleh SyafikriRahadiansyah</p>
    </div>

    <button class="no-print" onclick="window.print()" style="margin-bottom: 20px; padding: 10px; background-color: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer;">
        Cetak / Simpan PDF
    </button>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pemesanan</th>
                <th>Nama Pemesan</th>
                <th>Tujuan</th>
                <th>Tanggal Berangkat</th>
                <th>Kelas</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $num = $stmt->rowCount();
            if($num > 0) {
                $no = 1;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);
                    echo "<tr>";
                    echo "<td>{$no}</td>";
                    echo "<td>{$id}</td>";
                    echo "<td>{$nama_pemesan}</td>";
                    echo "<td>{$tujuan}</td>";
                    echo "<td>{$tanggal_berangkat}</td>";
                    echo "<td>{$jenis_kelas}</td>";
                    echo "</tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>Tidak ada data tiket.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <script>
        // Memicu jendela print/save as PDF secara otomatis saat halaman dibuka
        window.onload = function() { window.print(); }
    </script>
</body>
</html>