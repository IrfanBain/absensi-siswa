<?php
class LoginException extends Exception {
    public function errorMessage() {
        return "Akses Ditolak: " . $this->getMessage();
    }
}