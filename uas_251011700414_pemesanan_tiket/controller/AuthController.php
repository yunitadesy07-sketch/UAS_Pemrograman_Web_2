<?php
// Memulai session management sesuai instruksi UAS
session_start();

// Memanggil file koneksi dan model user
require_once '../config/Database.php';
require_once '../model/User.php';

// Membuka koneksi ke database
$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// --- LOGIKA UNTUK REGISTRASI ---
if(isset($_POST['register'])) {
    $user->nama_lengkap = $_POST['nama_lengkap'];
    $user->username = $_POST['username']; 
    $user->password = $_POST['password'];
    
    if($user->register()) {
        // Jika sukses daftar, arahkan ke halaman login dengan pesan sukses
        header("Location: ../view/login.php?msg=registered");
        exit;
    } else {
        // Jika gagal, arahkan kembali ke halaman registrasi
        header("Location: ../view/register.php?msg=error");
        exit;
    }
}

// --- LOGIKA UNTUK LOGIN ---
if(isset($_POST['login'])) {
    $user->username = $_POST['username'];
    $user->password = $_POST['password'];
    
    if($user->login()) {
        // Jika login sukses, simpan data ke dalam Session
        $_SESSION['user_id'] = $user->id;
        $_SESSION['nama_lengkap'] = $user->nama_lengkap;
        $_SESSION['username'] = $user->username;
        
        // Arahkan masuk ke halaman Dashboard
        header("Location: ../view/dashboard.php");
        exit;
    } else {
        // Jika username/password salah
        header("Location: ../view/login.php?msg=failed");
        exit;
    }
}

// --- LOGIKA UNTUK LOGOUT ---
if(isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy(); // Menghapus session
    header("Location: ../view/login.php");
    exit;
}
?>