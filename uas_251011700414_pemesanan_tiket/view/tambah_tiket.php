<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tiket - Pemesanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body { background-color: #f4f7f6; padding: 40px; display: flex; justify-content: center; }
        .container { background-color: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); width: 100%; max-width: 600px; }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; }
        .input-group input, .input-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; outline: none; }
        .btn { padding: 10px 15px; border: none; background: #3498db; color: white; border-radius: 5px; cursor: pointer; font-size: 16px; width: 100%; margin-top: 10px; }
        .btn:hover { background: #2980b9; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Tambah Pemesanan Tiket</h2>
    
    <!-- Perhatikan atribut enctype wajib ada untuk fitur upload file -->
    <form action="../controller/TiketController.php" method="POST" enctype="multipart/form-data">
        
        <div class="input-group">
            <label>ID Pemesanan (Gunakan NIM untuk data pertama)</label>
            <input type="number" name="id" required placeholder="Contoh: 251011700414">
        </div>

        <div class="input-group">
            <label>Nama Pemesan</label>
            <input type="text" name="nama_pemesan" required>
        </div>

        <div class="input-group">
            <label>Tujuan Keberangkatan</label>
            <input type="text" name="tujuan" required placeholder="Contoh: Jakarta - Bali">
        </div>

        <div class="input-group">
            <label>Tanggal Berangkat</label>
            <input type="date" name="tanggal_berangkat" required>
        </div>

        <div class="input-group">
            <label>Jenis Kelas</label>
            <select name="jenis_kelas" required>
                <option value="Ekonomi">Ekonomi</option>
                <option value="Bisnis">Bisnis</option>
                <option value="Eksekutif">Eksekutif</option>
            </select>
        </div>

        <div class="input-group">
            <label>Upload Bukti Pembayaran (JPG/PNG)</label>
            <input type="file" name="bukti_pembayaran" accept="image/*" required>
        </div>

        <button type="submit" name="tambah_tiket" class="btn">Simpan Data</button>
    </form>
    
    <a href="dashboard.php" class="btn-back">Kembali ke Dashboard</a>
</div>

</body>
</html>