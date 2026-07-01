<?php
session_start();
require_once '../config/Database.php';
require_once '../model/Tiket.php';

// Proteksi agar file ini tidak bisa diakses langsung tanpa login
if(!isset($_SESSION['user_id'])) {
    header("Location: ../view/login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$tiket = new Tiket($db);

// --- LOGIKA TAMBAH DATA & UPLOAD GAMBAR ---
if(isset($_POST['tambah_tiket'])) {
    
    // Menangkap data dari form
    $tiket->id = $_POST['id'];
    $tiket->nama_pemesan = $_POST['nama_pemesan'];
    $tiket->tujuan = $_POST['tujuan'];
    $tiket->tanggal_berangkat = $_POST['tanggal_berangkat'];
    $tiket->jenis_kelas = $_POST['jenis_kelas'];

    // Manajemen Upload File[cite: 1]
    $target_dir = "../uploads/";
    
    // Membuat nama file menjadi unik (menggabungkan waktu saat ini dengan nama asli file)
    $file_name = time() . "_" . basename($_FILES["bukti_pembayaran"]["name"]);
    $target_file = $target_dir . $file_name;
    
    // Mengambil ekstensi file
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validasi 1: Pastikan yang diupload benar-benar gambar
    $check = getimagesize($_FILES["bukti_pembayaran"]["tmp_name"]);
    if($check === false) {
        die("File bukan berupa gambar.");
    }

    // Validasi 2: Batasi ekstensi yang diperbolehkan
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        die("Maaf, hanya file JPG, JPEG, & PNG yang diizinkan.");
    }

    // Memindahkan gambar dari komputer user ke folder uploads
    if (move_uploaded_file($_FILES["bukti_pembayaran"]["tmp_name"], $target_file)) {
        
        // Memasukkan nama gambar ke dalam properti model
        $tiket->bukti_pembayaran = $file_name;
        
        // Menyimpan data ke database
        if($tiket->create()) {
            header("Location: ../view/dashboard.php?msg=success");
            exit;
        } else {
            echo "Gagal menyimpan data ke database.";
        }
    } else {
        echo "Maaf, terjadi kesalahan saat mengupload file Anda.";
    }
}

// --- LOGIKA HAPUS DATA ---
if(isset($_GET['action']) && $_GET['action'] == 'delete') {
    $tiket->id = $_GET['id'];
    
    if($tiket->delete()) {
        header("Location: ../view/dashboard.php?msg=deleted");
    } else {
        echo "Gagal menghapus data.";
    }
}

// --- LOGIKA EDIT DATA ---
if(isset($_POST['edit_tiket'])) {
    $tiket->id = $_POST['id'];
    $tiket->nama_pemesan = $_POST['nama_pemesan'];
    $tiket->tujuan = $_POST['tujuan'];
    $tiket->tanggal_berangkat = $_POST['tanggal_berangkat'];
    $tiket->jenis_kelas = $_POST['jenis_kelas'];

    // Cek apakah pengguna mengunggah gambar baru
    if(!empty($_FILES["bukti_pembayaran"]["name"])) {
        $target_dir = "../uploads/";
        $file_name = time() . "_" . basename($_FILES["bukti_pembayaran"]["name"]);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validasi gambar
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
            die("Hanya file JPG, JPEG, & PNG yang diizinkan.");
        }

        if (move_uploaded_file($_FILES["bukti_pembayaran"]["tmp_name"], $target_file)) {
            $tiket->bukti_pembayaran = $file_name;
        } else {
            die("Gagal mengupload gambar baru.");
        }
    }

    if($tiket->update()) {
        header("Location: ../view/dashboard.php?msg=updated");
        exit;
    } else {
        echo "Gagal mengupdate data.";
    }
}
?>