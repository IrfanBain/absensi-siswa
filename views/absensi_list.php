<?php
session_start();

require_once '../src/Controllers/AbsensiController.php'; 

require_once '../src/Models/Kehadiran.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'guru') { header("Location: ../index.php"); exit; }

$controller = new AbsensiController();
$listKelas = $controller->index(); 

$kehadiranModel = new Kehadiran();

$rekapData = [];
$listTanggal = [];
$tglAwal = date('Y-m-01'); 
$tglAkhir = date('Y-m-d'); 
$selectedKelas = '';


if (isset($_GET['filter'])) {
    $selectedKelas = $_GET['kelas'];
    $tglAwal = $_GET['awal'];
    $tglAkhir = $_GET['akhir'];
    
    
    $periode = new DatePeriod(
        new DateTime($tglAwal),
        new DateInterval('P1D'),
        (new DateTime($tglAkhir))->modify('+1 day')
    );

    foreach ($periode as $date) {
        $listTanggal[] = $date->format('Y-m-d');
    }

   
    $rawData = $kehadiranModel->getRekapPeriode($tglAwal, $tglAkhir, $selectedKelas);

    
    foreach ($rawData as $row) {
        $idSiswa = $row->id_siswa;
        
        if (!isset($rekapData[$idSiswa])) {
            $rekapData[$idSiswa] = [
                'nis' => $row->nis,
                'nama' => $row->nama_siswa,
                'kelas' => $row->nama_kelas,
                'absensi' => []
            ];
        }

        if ($row->tanggal) {
            $rekapData[$idSiswa]['absensi'][$row->tanggal] = $row->status;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Daftar Kehadiran (Rekap)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #0d47a1; --bg: #e3f2fd; --sidebar-width: 260px; }
        body { background-color: var(--bg); font-family: 'Poppins', sans-serif; }
        
        .sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: var(--sidebar-width); background: linear-gradient(180deg, #0d47a1 0%, #1565c0 100%); color: white; padding: 25px; z-index: 1000; }
        .nav-link { color: rgba(255,255,255,0.7); padding: 12px 15px; border-radius: 10px; margin-bottom: 5px; text-decoration: none; display: block; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.2); color: white; font-weight: 600; }
        
        .main-content { margin-left: var(--sidebar-width); padding: 30px 40px; }
        .card-custom { background: white; border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 25px; margin-bottom: 20px; }
        
       
        .table-matrix-wrapper { overflow-x: auto; position: relative; max-height: 600px; }
        .table-matrix { font-size: 0.85rem; white-space: nowrap; }
        .table-matrix thead th { 
            background-color: #f1f3f5; text-align: center; vertical-align: middle; 
            border: 1px solid #dee2e6; min-width: 35px; position: sticky; top: 0; z-index: 20;
        }
        .table-matrix tbody td { vertical-align: middle; border: 1px solid #dee2e6; padding: 8px; }
        
       
        .sticky-col { position: sticky; background-color: white; z-index: 10; }
        .col-no { left: 0; min-width: 40px; }
        .col-nama { left: 40px; min-width: 200px; border-right: 2px solid #ddd !important; }
        thead th.sticky-col { z-index: 30; } 

        
        .icon-hadir { color: #198754; } 
        .icon-izin { color: #fd7e14; background: #fff3cd; padding: 2px 6px; border-radius: 4px; font-weight: bold; font-size: 0.75rem; }
        .icon-sakit { color: #0d6efd; background: #cff4fc; padding: 2px 6px; border-radius: 4px; font-weight: bold; font-size: 0.75rem; }
        .icon-alpha { color: #dc3545; background: #f8d7da; padding: 2px 6px; border-radius: 4px; font-weight: bold; font-size: 0.75rem; }
        .tgl-header { font-size: 0.75rem; color: #666; }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="mb-4 fw-bold fs-4 text-white"><i class="fas fa-chalkboard-teacher me-2"></i> E-ABSENSI</div>
        <a href="dashboard_guru.php" class="nav-link"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="absensi_form.php" class="nav-link"><i class="fas fa-calendar-check me-2"></i> Input Absensi</a>
        <a href="absensi_list.php" class="nav-link active"><i class="fas fa-list-ul me-2"></i> Daftar Absensi</a>
        <a href="../index.php?logout=true" class="nav-link text-warning mt-5"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </nav>

    <main class="main-content">
        <div class="card-custom">
            <h5 class="fw-bold mb-3 text-primary"><i class="fas fa-search me-2"></i> Filter Rekap Absensi</h5>
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Dari Tanggal</label>
                    <input type="date" name="awal" class="form-control" value="<?= $tglAwal ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Sampai Tanggal</label>
                    <input type="date" name="akhir" class="form-control" value="<?= $tglAkhir ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Kelas</label>
                    <select name="kelas" class="form-select">
                        <option value="">-- Semua Kelas Saya --</option>
                        <?php foreach($listKelas as $k): ?>
                            <option value="<?= $k->id_kelas ?>" <?= $selectedKelas == $k->id_kelas ? 'selected' : '' ?>>
                                <?= $k->nama_kelas ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" name="filter" class="btn btn-primary w-100 fw-bold" style="background: #0d47a1;">
                        <i class="fas fa-search me-2"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>

        <?php if(isset($_GET['filter'])): ?>
        <div class="card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold m-0">Rekapitulasi Kehadiran</h5>
                    <small class="text-muted">Periode: <?= date('d/m/Y', strtotime($tglAwal)) ?> s/d <?= date('d/m/Y', strtotime($tglAkhir)) ?></small>
                </div>
                <a href="../views/laporan_cetak.php?awal=<?= $tglAwal ?>&akhir=<?= $tglAkhir ?>&kelas_id=<?= $selectedKelas ?>" target="_blank" class="btn btn-success btn-sm rounded-pill px-3">
                    <i class="fas fa-print me-2"></i> Cetak PDF
                </a>
            </div>
            
            <div class="table-matrix-wrapper">
                <table class="table table-matrix table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="sticky-col col-no">No</th>
                            <th class="sticky-col col-nama">Nama Siswa</th>
                            <th>Kelas</th>
                            
                            <?php foreach($listTanggal as $tgl): ?>
                                <th class="text-center">
                                    <div class="tgl-header"><?= date('d', strtotime($tgl)) ?></div>
                                    <div class="tgl-header"><?= date('M', strtotime($tgl)) ?></div>
                                </th>
                            <?php endforeach; ?>

                            <th class="bg-light text-success border-start">H</th>
                            <th class="bg-light text-warning">I</th>
                            <th class="bg-light text-primary">S</th>
                            <th class="bg-light text-danger">A</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($rekapData)): ?>
                            <tr><td colspan="<?= count($listTanggal) + 7 ?>" class="text-center py-5 text-muted">Tidak ada data absensi ditemukan.</td></tr>
                        <?php else: ?>
                            <?php 
                                $no=1; 
                                foreach($rekapData as $siswa): 
                                    $totH = 0; $totI = 0; $totS = 0; $totA = 0;
                            ?>
                            <tr>
                                <td class="sticky-col col-no text-center bg-white"><?= $no++ ?></td>
                                <td class="sticky-col col-nama bg-white fw-bold text-dark">
                                    <?= $siswa['nama'] ?>
                                </td>
                                <td><?= $siswa['kelas'] ?></td>
                                
                                <?php foreach($listTanggal as $tgl): ?>
                                    <td class="text-center">
                                        <?php 
                                            $status = $siswa['absensi'][$tgl] ?? '-';
                                            
                                            if($status == 'Hadir') {
                                                echo '<i class="fas fa-check icon-hadir"></i>';
                                                $totH++;
                                            } elseif($status == 'Izin') {
                                                echo '<span class="icon-izin">I</span>';
                                                $totI++;
                                            } elseif($status == 'Sakit') {
                                                echo '<span class="icon-sakit">S</span>';
                                                $totS++;
                                            } elseif($status == 'Alpha') {
                                                echo '<span class="icon-alpha">A</span>';
                                                $totA++;
                                            } else {
                                                echo '<span class="text-muted text-opacity-25 small">-</span>';
                                            }
                                        ?>
                                    </td>
                                <?php endforeach; ?>

                                <td class="fw-bold text-success text-center bg-light border-start"><?= $totH ?></td>
                                <td class="fw-bold text-warning text-center bg-light"><?= $totI ?></td>
                                <td class="fw-bold text-primary text-center bg-light"><?= $totS ?></td>
                                <td class="fw-bold text-danger text-center bg-light"><?= $totA ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3 small text-muted d-flex gap-3">
                <span><i class="fas fa-check text-success me-1"></i> Hadir</span>
                <span><span class="badge bg-warning text-dark me-1">I</span> Izin</span>
                <span><span class="badge bg-info text-dark me-1">S</span> Sakit</span>
                <span><span class="badge bg-danger me-1">A</span> Alpha</span>
            </div>
        </div>
        <?php endif; ?>
    </main>

</body>
</html>