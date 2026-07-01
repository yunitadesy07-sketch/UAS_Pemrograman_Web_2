<?php
// Memulai session dan memastikan pengguna sudah login[cite: 1]
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Memanggil file koneksi dan model tiket untuk mengambil data dari database[cite: 1]
require_once '../config/Database.php';
// CATATAN: File Tiket.php ini akan kita buat setelah langkah ini
require_once '../model/Tiket.php';

$database = new Database();
$db = $database->getConnection();
$tiket = new Tiket($db);

// Menangkap kata kunci pencarian jika pengguna menggunakan fitur Search[cite: 1]
$keyword = isset($_GET['search']) ? $_GET['search'] : '';
$stmt = $tiket->readAll($keyword);
$num = $stmt->rowCount();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pemesanan Tiket</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body { background-color: #f4f7f6; display: flex; }
        
        /* Desain Sidebar */
        .sidebar { width: 250px; background: linear-gradient(135deg, #71b7e6, #9b59b6); height: 100vh; color: white; padding: 20px; position: fixed; }
        .sidebar h2 { text-align: center; margin-bottom: 40px; font-size: 22px; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 12px; margin-bottom: 10px; border-radius: 5px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); }
        .logout-btn { background: #e74c3c !important; text-align: center; margin-top: 50px; }
        .logout-btn:hover { background: #c0392b !important; }
        
        /* Desain Konten Utama */
        .content { margin-left: 250px; padding: 30px; width: 100%; }
        .header { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        
        /* Desain Tabel & Tombol */
        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .search-form input { padding: 10px; border: 1px solid #ddd; border-radius: 5px 0 0 5px; outline: none; width: 250px; }
        .search-form button { padding: 10px 15px; border: none; background: #9b59b6; color: white; border-radius: 0 5px 5px 0; cursor: pointer; }
        .btn-group a { text-decoration: none; padding: 10px 15px; border-radius: 5px; color: white; font-size: 14px; margin-right: 5px; }
        .btn-add { background: #3498db; }
        .btn-pdf { background: #e74c3c; }
        .btn-excel { background: #2ecc71; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #eee; padding: 12px; text-align: left; font-size: 14px; }
        th { background-color: #f9f9f9; color: #333; }
        .action-btn { padding: 6px 10px; color: white; text-decoration: none; border-radius: 3px; font-size: 12px; }
        .btn-edit { background: #f1c40f; color: #333; }
        .btn-delete { background: #e74c3c; }
    </style>
</head>
<body>

    <!-- Area Sidebar -->
    <div class="sidebar">
        <h2>Sistem Tiket</h2>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="tambah_tiket.php">Tambah Tiket</a>
        <!-- Tombol logout diarahkan ke controller untuk menghapus session -->
        <a href="../controller/AuthController.php?action=logout" class="logout-btn">Logout</a>
    </div>

    <!-- Area Konten -->
    <div class="content">
        <div class="header">
            <h3>Selamat datang, <?php echo $_SESSION['nama_lengkap']; ?>!</h3>
            <p style="color: #666; font-size: 14px; margin-top: 5px;">Kelola pemesanan tiket Anda dengan mudah.</p>
        </div>

        <div class="card">
            <div class="toolbar">
                <div class="btn-group">
                    <a href="tambah_tiket.php" class="btn-add">+ Tambah Tiket</a>
                    <a href="export_pdf.php" class="btn-pdf">Export PDF</a>
                    <a href="export_excel.php" class="btn-excel">Export Excel</a>
                </div>
                
                <!-- Form Pencarian (Searching)[cite: 1] -->
                <form action="dashboard.php" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Cari nama atau tujuan..." value="<?php echo htmlspecialchars($keyword); ?>">
                    <button type="submit">Cari</button>
                </form>
            </div>

            <!-- Tabel Data CRUD[cite: 1] -->
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID (NIM)</th>
                        <th>Nama Pemesan</th>
                        <th>Tujuan</th>
                        <th>Tanggal Berangkat</th>
                        <th>Kelas</th>
                        <th>Bukti Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if($num > 0) {
                        $no = 1;
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            // Mengekstrak array menjadi variabel langsung ($id, $nama_pemesan, dll)
                            extract($row);
                            echo "<tr>";
                            echo "<td>{$no}</td>";
                            echo "<td>{$id}</td>";
                            echo "<td>{$nama_pemesan}</td>";
                            echo "<td>{$tujuan}</td>";
                            echo "<td>{$tanggal_berangkat}</td>";
                            echo "<td>{$jenis_kelas}</td>";
                            
                            // Menampilkan gambar bukti pembayaran yang di-upload[cite: 1]
                            $bukti = !empty($bukti_pembayaran) ? $bukti_pembayaran : 'default.jpg';
                            echo "<td><img src='../uploads/{$bukti}' alt='Bukti' style='width: 60px; border-radius: 4px;'></td>";
                            
                            echo "<td>
                                    <a href='edit_tiket.php?id={$id}' class='action-btn btn-edit'>Edit</a>
                                    <a href='../controller/TiketController.php?action=delete&id={$id}' class='action-btn btn-delete' onclick='return confirm(\"Yakin ingin menghapus tiket ini?\")'>Hapus</a>
                                  </td>";
                            echo "</tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='8' style='text-align:center; padding: 20px;'>Data tiket tidak ditemukan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>