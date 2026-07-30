<?php
require_once __DIR__ . '/../Models/Kehadiran.php';
require_once __DIR__ . '/../Models/Siswa.php';
require_once __DIR__ . '/../Models/Kelas.php';

class AbsensiController {
    private $model;
    private $siswaModel;
    private $kelasModel;

    public function __construct() {
        $this->model = new Kehadiran();
        $this->siswaModel = new Siswa();
        $this->kelasModel = new Kelas();
    }

  
    public function index() {
        return $this->kelasModel->getAll();
    }

   
    public function getSiswaByKelas($idKelas) {
        return $this->siswaModel->getByKelas($idKelas);
    }


    public function prosesSimpan() {
        if (isset($_POST['simpan_absensi'])) {
            $tanggal = $_POST['tanggal'];
            $dataAbsensi = $_POST['absensi']; 
            $keterangan = $_POST['keterangan'] ?? []; 

            foreach ($dataAbsensi as $idSiswa => $status) {
                $ket = $keterangan[$idSiswa] ?? '';
                $this->model->simpan($idSiswa, $tanggal, $status, $ket);
            }

           
            header("Location: absensi_form.php?status=saved&kelas=" . $_POST['id_kelas'] . "&tgl=" . $tanggal);
            exit;
        }
    }

    public function lihatData($idKelas, $tanggal) {
        return $this->model->getAbsensiHarian($idKelas, $tanggal);
    }
}