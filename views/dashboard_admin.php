<?php
session_start();
require_once '../src/Models/Siswa.php';
require_once '../src/Models/Kelas.php';
require_once '../src/Models/Guru.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php"); exit;
}

$siswaModel = new Siswa();
$kelasModel = new Kelas();
$guruModel = new Guru();

$totalSiswa = $siswaModel->countTotal();
$totalKelas = $kelasModel->countTotal();
$totalGuru = $guruModel->countTotal();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard - E-Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #0d47a1; 
            --bg: #e3f2fd; 
            --sidebar-width: 250px;
        }
        body { background-color: var(--bg); font-family: 'Poppins', sans-serif; color: #333; }
        
       
        .sidebar { 
            position: fixed; 
            top: 0; left: 0; bottom: 0; 
            width: var(--sidebar-width); 
            background: linear-gradient(180deg, #0d47a1 0%, #1565c0 100%); 
            color: white; 
            padding: 20px; 
            z-index: 1000; 
        }
        
        .brand { 
            font-size: 1.3rem; 
            font-weight: 700; 
            margin-bottom: 30px; 
            display: flex; 
            align-items: center; 
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .nav-link { 
            color: rgba(255,255,255,0.8); 
            padding: 12px 15px; 
            border-radius: 8px; 
            margin-bottom: 5px; 
            text-decoration: none; 
            display: flex; 
            align-items: center; 
            transition: 0.3s;
        }
        
        .nav-link:hover, .nav-link.active { 
            background: rgba(255,255,255,0.2); 
            color: white; 
            font-weight: 600;
        }
        
        .nav-link i { width: 25px; margin-right: 10px; }
        .nav-header { font-size: 0.75rem; text-transform: uppercase; color: rgba(255,255,255,0.5); margin-top: 20px; margin-bottom: 10px; padding-left: 10px; letter-spacing: 1px; }

       
        .main-content { margin-left: var(--sidebar-width); padding: 30px; }
        
       
        .card-stat { border: none; border-radius: 15px; padding: 25px; background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.05); transition: 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
        
        .icon-box { width: 55px; height: 55px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 15px; }
        .bg-soft-blue { background: #e3f2fd; color: #1565c0; }
        .bg-soft-green { background: #e8f5e9; color: #2e7d32; }
        .bg-soft-orange { background: #fff3e0; color: #ef6c00; }
        
       
        .hero-banner {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="brand"><i class="fas fa-clipboard-check me-2"></i> E-ABSENSI</div>
        
        <div class="nav flex-column">
            <a href="dashboard_admin.php" class="nav-link active"><i class="fas fa-home"></i> Dashboard</a>
            
            <div class="nav-header">Master Data</div>
            <a href="kelas_index.php" class="nav-link"><i class="fas fa-door-open"></i> Data Kelas</a>
            <a href="siswa_index.php" class="nav-link"><i class="fas fa-users"></i> Data Siswa</a>
            
            <div class="nav-header">Laporan</div>
            <a href="laporan_index.php" class="nav-link"><i class="fas fa-file-alt"></i> Rekap Absensi</a>
            
            <div class="mt-5 border-top pt-3" style="border-color: rgba(255,255,255,0.1)!important;">
                <a href="../index.php?logout=true" class="nav-link text-warning"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        
        <div class="hero-banner">
            <div>
                <h3 class="fw-bold text-dark m-0">Dashboard Admin</h3>
                <p class="text-muted m-0">Selamat datang di Sistem Absensi Digital</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-stat">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted mb-1 small text-uppercase">Siswa Terdaftar</h6>
                            <h2 class="fw-bold m-0"><?= $totalSiswa ?></h2>
                        </div>
                        <div class="icon-box bg-soft-blue"><i class="fas fa-user-graduate"></i></div>
                    </div>
                    <div class="mt-3 small text-muted">
                        <i class="fas fa-check-circle text-primary me-1"></i> Data Aktif
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card-stat">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted mb-1 small text-uppercase">Total Rombel</h6>
                            <h2 class="fw-bold m-0"><?= $totalKelas ?></h2>
                        </div>
                        <div class="icon-box bg-soft-green"><i class="fas fa-chalkboard"></i></div>
                    </div>
                    <div class="mt-3 small text-muted">
                        <i class="fas fa-layer-group text-success me-1"></i> Kelas / Jurusan
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-stat">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted mb-1 small text-uppercase">Guru Pengajar</h6>
                            <h2 class="fw-bold m-0"><?= $totalGuru ?></h2>
                        </div>
                        <div class="icon-box bg-soft-orange"><i class="fas fa-chalkboard-teacher"></i></div>
                    </div>
                    <div class="mt-3 small text-muted">
                        <i class="fas fa-user-tie text-warning me-1"></i> Tenaga Pendidik
                    </div>
                </div>
            </div>
        </div>

    </main>

</body>
</html>