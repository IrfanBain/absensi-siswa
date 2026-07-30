<?php

require_once __DIR__ . '/../Models/Kelas.php';

class KelasController {
    private $model;

    public function __construct() {
        $this->model = new Kelas();
    }

    public function index() {
       
        if (isset($_GET['hapus'])) {
            if ($this->model->hapus($_GET['hapus'])) {
                header("Location: kelas_index.php?status=deleted");
            } else {
                
                header("Location: kelas_index.php?status=error&msg=Kelas masih ada siswanya!");
            }
            exit;
        }
        return $this->model->getAll();
    }

    
    public function prosesSimpan() {
        if (isset($_POST['simpan'])) {
            $id = $_POST['id_kelas'] ?? null;
            $nama = $_POST['nama'];

            if ($id) {
                $this->model->update($id, $nama);
            } else {
                $this->model->tambah($nama);
            }
            header("Location: kelas_index.php?status=saved");
            exit;
        }
    }

   
    public function edit($id) {
        return $this->model->getById($id);
    }
}