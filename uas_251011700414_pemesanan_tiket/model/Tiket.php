<?php
class Tiket {
    // Koneksi database dan nama tabel
    private $conn;
    private $table_name = "tiket";

    // Properti object yang disesuaikan dengan kolom di tabel tiket
    public $id;
    public $nama_pemesan;
    public $tujuan;
    public $tanggal_berangkat;
    public $jenis_kelas;
    public $bukti_pembayaran;

    // Constructor untuk menerima koneksi saat class ini dipanggil
    public function __construct($db) {
        $this->conn = $db;
    }

    // --- FUNGSI READ & SEARCHING ---
    public function readAll($keyword = "") {
        $query = "SELECT * FROM " . $this->table_name;
        
        // Jika pengguna mengetikkan sesuatu di kolom pencarian
        if(!empty($keyword)) {
            $query .= " WHERE nama_pemesan LIKE :keyword OR tujuan LIKE :keyword";
        }
        
        $query .= " ORDER BY tanggal_berangkat DESC";
        $stmt = $this->conn->prepare($query);
        
        if(!empty($keyword)) {
            $keyword_param = "%{$keyword}%";
            $stmt->bindParam(':keyword', $keyword_param);
        }
        
        $stmt->execute();
        return $stmt;
    }

    // --- FUNGSI CREATE (TAMBAH DATA) ---
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET id=:id, nama_pemesan=:nama, tujuan=:tujuan, tanggal_berangkat=:tgl, jenis_kelas=:kelas, bukti_pembayaran=:bukti";
        
        $stmt = $this->conn->prepare($query);
        
        // Membersihkan data dari karakter berbahaya (Sanitasi)
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->nama_pemesan = htmlspecialchars(strip_tags($this->nama_pemesan));
        $this->tujuan = htmlspecialchars(strip_tags($this->tujuan));
        $this->tanggal_berangkat = htmlspecialchars(strip_tags($this->tanggal_berangkat));
        $this->jenis_kelas = htmlspecialchars(strip_tags($this->jenis_kelas));
        $this->bukti_pembayaran = htmlspecialchars(strip_tags($this->bukti_pembayaran));
        
        // Mengikat data (Binding)
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":nama", $this->nama_pemesan);
        $stmt->bindParam(":tujuan", $this->tujuan);
        $stmt->bindParam(":tgl", $this->tanggal_berangkat);
        $stmt->bindParam(":kelas", $this->jenis_kelas);
        $stmt->bindParam(":bukti", $this->bukti_pembayaran);

        // Eksekusi query
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // --- FUNGSI MENGAMBIL 1 DATA (UNTUK EDIT) ---
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->nama_pemesan = $row['nama_pemesan'];
            $this->tujuan = $row['tujuan'];
            $this->tanggal_berangkat = $row['tanggal_berangkat'];
            $this->jenis_kelas = $row['jenis_kelas'];
            $this->bukti_pembayaran = $row['bukti_pembayaran'];
        }
    }

    // --- FUNGSI UPDATE (UBAH DATA) ---
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET nama_pemesan=:nama, tujuan=:tujuan, tanggal_berangkat=:tgl, jenis_kelas=:kelas";
        
        // Jika ada bukti pembayaran baru, ikut diupdate
        if(!empty($this->bukti_pembayaran)) {
            $query .= ", bukti_pembayaran=:bukti";
        }
        
        $query .= " WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $this->nama_pemesan = htmlspecialchars(strip_tags($this->nama_pemesan));
        $this->tujuan = htmlspecialchars(strip_tags($this->tujuan));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        $stmt->bindParam(":nama", $this->nama_pemesan);
        $stmt->bindParam(":tujuan", $this->tujuan);
        $stmt->bindParam(":tgl", $this->tanggal_berangkat);
        $stmt->bindParam(":kelas", $this->jenis_kelas);
        $stmt->bindParam(":id", $this->id);
        
        if(!empty($this->bukti_pembayaran)) {
            $stmt->bindParam(":bukti", $this->bukti_pembayaran);
        }

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // --- FUNGSI DELETE (HAPUS DATA) ---
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>