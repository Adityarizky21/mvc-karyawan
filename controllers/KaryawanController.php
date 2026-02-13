<?php
class KaryawanController {
    private $db;
    private $karyawan;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->karyawan = new Karyawan($this->db);
    }

    public function index() {
        $data_karyawan = $this->karyawan->getAll();
        include 'views/index.php';
    }

    public function create() {
        $data_jabatan = $this->karyawan->getJabatan();
        $data_kota = $this->karyawan->getKota();
        include 'views/create.php';
    }

    public function store() {
        if($_POST) {
            $this->karyawan->nama_karyawan = $_POST['nama_karyawan'];
            $this->karyawan->tanggal_lahir = $_POST['tanggal_lahir'];
            $this->karyawan->id_jabatan = $_POST['id_jabatan'];
            $this->karyawan->id_kota = $_POST['id_kota'];

            if($this->karyawan->addData()) {
                header("Location: index.php?pesan=berhasil_tambah");
            } else {
                header("Location: index.php?pesan=gagal");
            }
        }
    }

    public function edit() {
        $this->karyawan->id = $_GET['id'];
        $this->karyawan->getById();
        
        $data_karyawan = $this->karyawan;
        $data_jabatan = $this->karyawan->getJabatan();
        $data_kota = $this->karyawan->getKota();
        
        include 'views/edit.php';
    }

    public function update() {
        if($_POST) {
            $this->karyawan->id = $_POST['id'];
            $this->karyawan->nama_karyawan = $_POST['nama_karyawan'];
            $this->karyawan->tanggal_lahir = $_POST['tanggal_lahir'];
            $this->karyawan->id_jabatan = $_POST['id_jabatan'];
            $this->karyawan->id_kota = $_POST['id_kota'];

            if($this->karyawan->update()) {
                header("Location: index.php?pesan=berhasil_update");
            } else {
                header("Location: index.php?pesan=gagal");
            }
        }
    }

    public function deleteData() {
        $this->karyawan->id = $_GET['id'];
        
        if($this->karyawan->deleteData()) {
            header("Location: index.php?pesan=berhasil_hapus");
        } else {
            header("Location: index.php?pesan=gagal");
        }
    }
}
?>