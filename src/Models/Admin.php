<?php
require_once __DIR__ . '/../Abstracts/User.php';

class Admin extends User {
    public function getRedirectUrl() {
        return 'views/dashboard_admin.php';
    }
}