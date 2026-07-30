<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../Exceptions/StatusException.php';

class Kehadiran {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }


    public function getLaporanPeriode($tglAwal, $tglAkhir) {
        $sql = "SELECT k.*, s.nama_siswa, s.nis, c.nama_kelas 
                FROM kehadiran k 
                JOIN siswa s ON k.id_siswa = s.id_siswa 
                JOIN kelas c ON s.id_kelas = c.id_kelas 
                WHERE k.tanggal BETWEEN :awal AND :akhir 
                ORDER BY k.tanggal DESC, c.nama_kelas ASC, s.nama_siswa ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['awal' => $tglAwal, 'akhir' => $tglAkhir]);
        return $stmt->fetchAll();
    }

    public function cekSudahAbsen($idSiswa, $tanggal) {
        $sql = "SELECT * FROM kehadiran WHERE id_siswa = :id AND tanggal = :tgl";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $idSiswa, 'tgl' => $tanggal]);
        return $stmt->fetch(); 
    }

    public function simpan($idSiswa, $tanggal, $status, $keterangan) {
        try {

            $validStatus = ['Hadir', 'Izin', 'Sakit', 'Alpha'];
            if (!in_array($status, $validStatus)) {
                throw new StatusException("Status absensi tidak valid!");
            }

            $cek = $this->cekSudahAbsen($idSiswa, $tanggal);
            if ($cek) {
                $sql = "UPDATE kehadiran SET status = :stat, keterangan = :ket WHERE id_kehadiran = :id";
                $stmt = $this->db->prepare($sql);
                $stmt->execute(['stat' => $status, 'ket' => $keterangan, 'id' => $cek->id_kehadiran]);
            } else {
                $sql = "INSERT INTO kehadiran (id_siswa, tanggal, status, keterangan) VALUES (:id, :tgl, :stat, :ket)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute(['id' => $idSiswa, 'tgl' => $tanggal, 'stat' => $status, 'ket' => $keterangan]);
            }
            return true;

        } catch (StatusException $e) {

            return false; 
        } catch (PDOException $e) { 
            return false; 
        }
    }

    public function getAbsensiHarian($idKelas, $tanggal) {
        $sql = "SELECT k.*, s.nama_siswa, s.nis 
                FROM kehadiran k 
                JOIN siswa s ON k.id_siswa = s.id_siswa 
                WHERE s.id_kelas = :kelas AND k.tanggal = :tgl 
                ORDER BY s.nama_siswa ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['kelas' => $idKelas, 'tgl' => $tanggal]);
        return $stmt->fetchAll();
    }

    public function getRekapPeriode($tglAwal, $tglAkhir, $idKelas = null) {
        $sql = "SELECT s.id_siswa, s.nama_siswa, s.nis, c.nama_kelas, k.tanggal, k.status, k.keterangan
                FROM siswa s
                JOIN kelas c ON s.id_kelas = c.id_kelas
                LEFT JOIN kehadiran k ON s.id_siswa = k.id_siswa 
                AND k.tanggal BETWEEN :awal AND :akhir";
        
        if (!empty($idKelas)) {
            $sql .= " WHERE s.id_kelas = :idKelas";
        }
        
        $sql .= " ORDER BY c.nama_kelas ASC, s.nama_siswa ASC, k.tanggal ASC";
        
        $stmt = $this->db->prepare($sql);
        
        $params = ['awal' => $tglAwal, 'akhir' => $tglAkhir];
        if (!empty($idKelas)) {
            $params['idKelas'] = $idKelas;
        }

        $stmt->execute($params);
        return $stmt->fetchAll();
    }

public function getAllKelas() {
        $sql = "SELECT * FROM kelas ORDER BY nama_kelas ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

}
