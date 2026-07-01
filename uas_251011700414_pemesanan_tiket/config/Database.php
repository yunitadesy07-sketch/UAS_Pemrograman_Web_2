<?php
class Database {
    // Konfigurasi server lokal XAMPP
    private $host = "localhost";
    private $db_name = "db_pemesanan_tiket"; 
    private $username = "root";     // Default username XAMPP
    private $password = "";         // Default password XAMPP (kosong)
    public $conn;

    // Fungsi untuk membangun koneksi ke database
    public function getConnection() {
        $this->conn = null;
        try {
            // Menggunakan PDO untuk keamanan ekstra dan standar OOP
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Koneksi Error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>