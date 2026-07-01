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

// Perintah untuk memaksa browser mengunduh file ini sebagai Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Pemesanan_Tiket.xls");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Export Data Excel</title>
</head>
<body>
    <center>
        <h2>Laporan Data Pemesanan Tiket</h2>
        <p>Sistem Informasi Manajemen Tiket</p>
    </center>
    <table border="1" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pemesanan</th>
                <th>Nama Pemesan</th>
                <th>Tujuan</th>
                <th>Tanggal Berangkat</th>
                <th>Jenis Kelas</th>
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
                    // Menambahkan kutip tunggal agar ID yang panjang (NIM) tidak berubah jadi format ilmiah (E+) di Excel
                    echo "<td>'{$id}</td>"; 
                    echo "<td>{$nama_pemesan}</td>";
                    echo "<td>{$tujuan}</td>";
                    echo "<td>{$tanggal_berangkat}</td>";
                    echo "<td>{$jenis_kelas}</td>";
                    echo "</tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='6'>Tidak ada data.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>