<?php

require_once __DIR__ . '/../../config/Database.php';

class Kelas {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }


    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
        return $stmt->fetchAll();
    }


    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM kelas WHERE id_kelas = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }


    public function tambah($nama) {
        try {
            $stmt = $this->db->prepare("INSERT INTO kelas (nama_kelas) VALUES (:nama)");
            $stmt->execute(['nama' => $nama]);
            return true;
        } catch (PDOException $e) { return false; }
    }


    public function update($id, $nama) {
        try {
            $stmt = $this->db->prepare("UPDATE kelas SET nama_kelas = :nama WHERE id_kelas = :id");
            $stmt->execute(['nama' => $nama, 'id' => $id]);
            return true;
        } catch (PDOException $e) { return false; }
    }

 
    public function hapus($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM kelas WHERE id_kelas = :id");
            $stmt->execute(['id' => $id]);
            return true;
        } catch (PDOException $e) { return false; }
    }

    public function countTotal() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM kelas");
        return $stmt->fetch()->total;
    }
}