<?php

require_once __DIR__ . '/../Interfaces/ICetak.php';

class LaporanAbsensi implements ICetak {
    

    public function cetakOutput($data) {

        return $data;
    }
}