<?php
require_once __DIR__ . '/../Abstracts/User.php';

class Guru extends User {
    
    public function getRedirectUrl() {
        return 'views/dashboard_guru.php';
    }

   
    public function countTotal() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM users WHERE role = 'guru'");
        return $stmt->fetch()->total;
    }
}