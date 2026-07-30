<?php
class StatusException extends Exception {
  
    public function validasiStatus() {
        return "Error Status: " . $this->getMessage();
    }
}