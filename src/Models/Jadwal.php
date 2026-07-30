<?php
require_once __DIR__ . '/../../config/Database.php';

class Jadwal {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getJadwalGuru($idGuru) {
        $stmt = $this->db->prepare("SELECT * FROM jadwal WHERE id_guru = :id");
        $stmt->execute(['id' => $idGuru]);
        return $stmt->fetchAll();
    }
}