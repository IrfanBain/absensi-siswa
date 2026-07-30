<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'guru') { header("Location: ../index.php"); exit; }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Guru - E-Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root { --primary: #0d47a1; --bg: #e3f2fd; --sidebar-width: 260px; }
        body { background-color: var(--bg); font-family: 'Poppins', sans-serif; color: #333; }
        
       
        .sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: var(--sidebar-width); background: linear-gradient(180deg, #0d47a1 0%, #1565c0 100%); color: white; padding: 25px; z-index: 1000; }
        .brand { font-size: 1.4rem; font-weight: 700; margin-bottom: 40px; display: flex; align-items: center; color: white; }
        .nav-link { color: rgba(255,255,255,0.7); padding: 12px 15px; border-radius: 10px; margin-bottom: 5px; transition: 0.3s; display: block; text-decoration: none; }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.15); color: white; }
        .main-content { margin-left: var(--sidebar-width); padding: 30px 40px; }
        .hero-card { background: white; border-radius: 20px; padding: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="brand"><i class="fas fa-chalkboard-teacher me-2"></i> E-ABSENSI</div>
        <div class="nav flex-column">
            <a href="dashboard_guru.php" class="nav-link active"><i class="fas fa-home me-2"></i> Dashboard</a>
            <a href="absensi_form.php" class="nav-link"><i class="fas fa-calendar-check me-2"></i> Input Absensi</a>
            <a href="absensi_list.php" class="nav-link"><i class="fas fa-list-ul me-2"></i> Daftar Absensi</a>
            <div class="mt-5 pt-3 border-top" style="border-color: rgba(255,255,255,0.1)!important;">
                <a href="../index.php?logout=true" class="nav-link text-warning"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="hero-card text-center">
            <img src="https://ui-avatars.com/api/?name=<?= $_SESSION['nama'] ?>&background=0d47a1&color=fff&size=128" class="rounded-circle mb-3 shadow">
            <h2 class="fw-bold text-primary">Halo, <?= $_SESSION['nama'] ?>!</h2>
            <p class="text-muted">Selamat datang di Panel Guru. Silakan input absensi harian siswa.</p>
            <a href="absensi_form.php" class="btn btn-primary rounded-pill px-5 py-2 mt-3 fw-bold shadow-sm" style="background: #0d47a1;">
                <i class="fas fa-edit me-2"></i> Mulai Absensi
            </a>
        </div>
    </main>

</body>
</html>