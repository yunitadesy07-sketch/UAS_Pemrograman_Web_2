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

// Mengambil ID dari URL
$tiket->id = isset($_GET['id']) ? $_GET['id'] : die('Error: ID tidak ditemukan.');

// Mengambil data spesifik berdasarkan ID
$tiket->readOne();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tiket - Pemesanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body { background-color: #f4f7f6; padding: 40px; display: flex; justify-content: center; }
        .container { background-color: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); width: 100%; max-width: 600px; }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; }
        .input-group input, .input-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; outline: none; }
        .btn { padding: 10px 15px; border: none; background: #f1c40f; color: #333; border-radius: 5px; cursor: pointer; font-size: 16px; width: 100%; margin-top: 10px; font-weight: bold; }
        .btn:hover { background: #f39c12; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Edit Pemesanan Tiket</h2>
    
    <form action="../controller/TiketController.php" method="POST" enctype="multipart/form-data">
        
        <!-- ID disembunyikan agar tidak bisa diubah (sebagai primary key) -->
        <input type="hidden" name="id" value="<?php echo $tiket->id; ?>">

        <div class="input-group">
            <label>Nama Pemesan</label>
            <input type="text" name="nama_pemesan" value="<?php echo $tiket->nama_pemesan; ?>" required>
        </div>

        <div class="input-group">
            <label>Tujuan Keberangkatan</label>
            <input type="text" name="tujuan" value="<?php echo $tiket->tujuan; ?>" required>
        </div>

        <div class="input-group">
            <label>Tanggal Berangkat</label>
            <input type="date" name="tanggal_berangkat" value="<?php echo $tiket->tanggal_berangkat; ?>" required>
        </div>

        <div class="input-group">
            <label>Jenis Kelas</label>
            <select name="jenis_kelas" required>
                <option value="Ekonomi" <?php if($tiket->jenis_kelas == 'Ekonomi') echo 'selected'; ?>>Ekonomi</option>
                <option value="Bisnis" <?php if($tiket->jenis_kelas == 'Bisnis') echo 'selected'; ?>>Bisnis</option>
                <option value="Eksekutif" <?php if($tiket->jenis_kelas == 'Eksekutif') echo 'selected'; ?>>Eksekutif</option>
            </select>
        </div>

        <div class="input-group">
            <label>Ganti Bukti Pembayaran (Biarkan kosong jika tidak ingin diganti)</label>
            <input type="file" name="bukti_pembayaran" accept="image/*">
            <p style="font-size: 12px; color: #666; margin-top: 5px;">File saat ini: <?php echo $tiket->bukti_pembayaran; ?></p>
        </div>

        <button type="submit" name="edit_tiket" class="btn">Update Data</button>
    </form>
    
    <a href="dashboard.php" class="btn-back">Batal & Kembali</a>
</div>

</body>
</html>