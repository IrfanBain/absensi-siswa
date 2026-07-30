<?php

require_once __DIR__ . '/../../config/Database.php';

class Siswa {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function tambah($nis, $nama, $id_kelas) {
        try {
            $sql = "INSERT INTO siswa (nis, nama_siswa, id_kelas) 
                    VALUES (:nis, :nama, :kelas)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['nis' => $nis, 'nama' => $nama, 'kelas' => $id_kelas]);
            return true;
        } catch (PDOException $e) { return false; }
    }


    public function getAll() {
        $sql = "SELECT s.*, k.nama_kelas 
                FROM siswa s 
                LEFT JOIN kelas k ON s.id_kelas = k.id_kelas 
                ORDER BY s.id_siswa DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }


    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM siswa WHERE id_siswa = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }


    public function update($id, $nis, $nama, $id_kelas) {
        try {
            $sql = "UPDATE siswa SET nis = :nis, nama_siswa = :nama, id_kelas = :kelas 
                    WHERE id_siswa = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['nis' => $nis, 'nama' => $nama, 'kelas' => $id_kelas, 'id' => $id]);
            return true;
        } catch (PDOException $e) { return false; }
    }


    public function hapus($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM siswa WHERE id_siswa = :id");
            $stmt->execute(['id' => $id]);
            return true;
        } catch (PDOException $e) { return false; }
    }

    public function countTotal() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM kelas");
        return $stmt->fetch()->total;
    }

    public function getByKelas($idKelas) {
        $sql = "SELECT * FROM siswa WHERE id_kelas = :id ORDER BY nama_siswa ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $idKelas]);
        return $stmt->fetchAll();
    }
}