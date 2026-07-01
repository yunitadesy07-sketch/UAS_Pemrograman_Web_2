<?php
class User {
    private $conn;
    private $table_name = "users";

    // Properti yang mewakili kolom di tabel users
    public $id;
    public $nama_lengkap;
    public $username;
    public $password;

    public function __construct($db) {
        $this->conn = $db; // Menerima jembatan koneksi dari Database.php
    }

    // Fungsi untuk mendaftarkan akun baru (Registrasi)
    public function register() {
        $query = "INSERT INTO " . $this->table_name . " SET nama_lengkap=:nama_lengkap, username=:username, password=:password";
        $stmt = $this->conn->prepare($query);

        // Enkripsi password agar aman di database
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);

        $stmt->bindParam(":nama_lengkap", $this->nama_lengkap);
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":password", $this->password);

        return $stmt->execute(); // Mengeksekusi perintah ke MySQL
    }

    // Fungsi untuk memverifikasi saat user mencoba Login
    public function login() {
        $query = "SELECT id, nama_lengkap, password FROM " . $this->table_name . " WHERE username = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->username);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Memeriksa apakah password yang diketik cocok dengan password acak di database
        if($row && password_verify($this->password, $row['password'])) {
            $this->id = $row['id'];
            $this->nama_lengkap = $row['nama_lengkap'];
            return true;
        }
        return false;
    }
}
?>