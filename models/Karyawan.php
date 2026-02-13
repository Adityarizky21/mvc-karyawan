<?php
class Karyawan {
    private $conn;
    private $table = "karyawan";
    
    public $id;
    public $nama_karyawan;
    public $tanggal_lahir;
    public $id_jabatan;
    public $id_kota;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT k.*, j.nama_jabatan, kt.nama_kota
                  FROM karyawan k
                  LEFT JOIN jabatan j ON k.id_jabatan = j.id_jabatan
                  LEFT JOIN kota kt ON k.id_kota = kt.id_kota
                  ORDER BY k.id ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addData() {
        $query = "INSERT INTO karyawan (nama_karyawan, tanggal_lahir, id_jabatan, id_kota) 
                  VALUES (:nama, :tgl, :jabatan, :kota)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":nama", $this->nama_karyawan);
        $stmt->bindParam(":tgl", $this->tanggal_lahir);
        $stmt->bindParam(":jabatan", $this->id_jabatan);
        $stmt->bindParam(":kota", $this->id_kota);
        
        return $stmt->execute();
    }

    public function getById() {
        $query = "SELECT * FROM karyawan WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($data) {
            $this->nama_karyawan = $data['nama_karyawan'];
            $this->tanggal_lahir = $data['tanggal_lahir'];
            $this->id_jabatan = $data['id_jabatan'];
            $this->id_kota = $data['id_kota'];
            return true;
        }
        
        return false;
    }

    public function update() {
        $query = "UPDATE karyawan 
                  SET nama_karyawan = :nama, 
                      tanggal_lahir = :tgl, 
                      id_jabatan = :jabatan, 
                      id_kota = :kota
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":nama", $this->nama_karyawan);
        $stmt->bindParam(":tgl", $this->tanggal_lahir);
        $stmt->bindParam(":jabatan", $this->id_jabatan);
        $stmt->bindParam(":kota", $this->id_kota);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    public function deleteData() {
        $query = "DELETE FROM karyawan WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    public function getJabatan() {
        $query = "SELECT * FROM jabatan ORDER BY nama_jabatan";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getKota() {
        $query = "SELECT * FROM kota ORDER BY nama_kota";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>