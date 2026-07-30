<?php

require_once __DIR__ . '/../Models/Siswa.php';

class SiswaController {
    private $model;

    public function __construct() {
        $this->model = new Siswa();
    }

    public function index() {
       
        if (isset($_GET['hapus'])) {
            if ($this->model->hapus($_GET['hapus'])) {
                header("Location: siswa_index.php?status=deleted");
            } else {
                header("Location: siswa_index.php?status=error&msg=Data Siswa ada di tabel Absensi!");
            }
            exit;
        }
        return $this->model->getAll();
    }

   
    public function prosesSimpan() {
        if (isset($_POST['simpan'])) {
            $id = $_POST['id_siswa'] ?? null;
            $nis = $_POST['nis'];
            $nama = $_POST['nama'];
            $kelas = $_POST['kelas'];

            if ($id) {
                $res = $this->model->update($id, $nis, $nama, $kelas);
            } else {
                $res = $this->model->tambah($nis, $nama, $kelas);
            }

            if ($res) header("Location: siswa_index.php?status=saved");
            else header("Location: siswa_index.php?status=error&msg=NIS sudah terdaftar!");
            exit;
        }
    }

    
    public function edit($id) {
        return $this->model->getById($id);
    }
}