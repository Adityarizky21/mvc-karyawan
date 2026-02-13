<?php
class Database {
    private $host = "localhost";
    private $db_name = "karyawan_db";
    private $username = "root";
    private $password = "root";
    
    public $conn;

    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch(PDOException $err) {
            echo "Connection error: " . $err->getMessage();
        }
        
        return $this->conn;
    }
}
?>