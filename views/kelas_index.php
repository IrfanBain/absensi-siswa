<?php
session_start();
require_once '../src/Controllers/KelasController.php';

// Cek Keamanan
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php"); exit;
}

$controller = new KelasController();
$data = $controller->index();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Kelas - E-Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary: #0d47a1;
            --bg: #e3f2fd;
            --sidebar-width: 250px;
        }
        body { background-color: var(--bg); font-family: 'Poppins', sans-serif; color: #333; }
        
        /* SIDEBAR KLASIK (Sama kayak Dashboard) */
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
            font-size: 1.3rem; font-weight: 700; margin-bottom: 30px; 
            display: flex; align-items: center; padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .nav-link { 
            color: rgba(255,255,255,0.8); padding: 12px 15px; border-radius: 8px; 
            margin-bottom: 5px; text-decoration: none; display: flex; align-items: center; transition: 0.3s; 
        }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.2); color: white; font-weight: 600; }
        .nav-link i { width: 25px; margin-right: 10px; }
        .nav-header { font-size: 0.75rem; text-transform: uppercase; color: rgba(255,255,255,0.5); margin-top: 20px; margin-bottom: 10px; padding-left: 10px; letter-spacing: 1px; }

        /* CONTENT */
        .main-content { margin-left: var(--sidebar-width); padding: 30px; }
        
        /* TABEL CARD */
        .card-table { 
            background: white; border: none; border-radius: 15px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.03); overflow: hidden; 
        }
        .table thead th { 
            background-color: #f8f9fa; color: #666; font-weight: 600; 
            border-bottom: 2px solid #eee; padding: 15px; text-transform: uppercase; font-size: 0.85rem; 
        }
        .table tbody td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f0f0f0; }
        
        /* BUTTONS */
        .btn-add { background: var(--primary); border: none; padding: 10px 25px; border-radius: 50px; font-weight: 500; transition: 0.3s; }
        .btn-add:hover { background: #1565c0; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3); }
        
        .btn-action { width: 35px; height: 35px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; transition: 0.3s; border: none; }
        .btn-edit { background: #e3f2fd; color: #1565c0; }
        .btn-edit:hover { background: #1565c0; color: white; }
        .btn-delete { background: #ffebee; color: #c62828; }
        .btn-delete:hover { background: #c62828; color: white; }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="brand"><i class="fas fa-clipboard-check me-2"></i> E-ABSENSI</div>
        <div class="nav flex-column">
            <a href="dashboard_admin.php" class="nav-link"><i class="fas fa-home"></i> Dashboard</a>
            
            <div class="nav-header">Master Data</div>
            <a href="kelas_index.php" class="nav-link active"><i class="fas fa-door-open"></i> Data Kelas</a>
            <a href="siswa_index.php" class="nav-link"><i class="fas fa-users"></i> Data Siswa</a>
            
            <div class="nav-header">Laporan</div>
            <a href="laporan_index.php" class="nav-link"><i class="fas fa-file-alt"></i> Rekap Absensi</a>
            <div class="mt-5 border-top pt-3" style="border-color: rgba(255,255,255,0.1)!important;">
                <a href="../index.php?logout=true" class="nav-link text-warning"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark m-0">Manajemen Kelas</h3>
                <p class="text-muted m-0 small">Kelola data rombongan belajar (Rombel)</p>
            </div>
            <a href="kelas_form.php" class="btn btn-primary btn-add">
                <i class="fas fa-plus me-2"></i> Tambah Kelas
            </a>
        </div>

        <div class="card card-table">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="10%" class="text-center">No</th>
                            <th>Nama Kelas / Jurusan</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($data)): ?>
                            <tr><td colspan="3" class="text-center py-5 text-muted">Belum ada data kelas.</td></tr>
                        <?php else: ?>
                            <?php $no=1; foreach($data as $row): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++ ?></td>
                                <td class="fw-bold text-dark fs-5"><?= $row->nama_kelas ?></td>
                                <td class="text-end pe-4">
                                    <a href="kelas_form.php?id=<?= $row->id_kelas ?>" class="btn-action btn-edit me-1"><i class="fas fa-edit"></i></a>
                                    <a href="?hapus=<?= $row->id_kelas ?>" class="btn-action btn-delete" onclick="return confirm('Hapus kelas ini? Data siswa di dalamnya mungkin ikut terhapus/error.')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        const msg = urlParams.get('msg');

        if(status === 'saved') Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Data kelas berhasil disimpan', timer: 1500, showConfirmButton: false });
        if(status === 'deleted') Swal.fire({ icon: 'success', title: 'Terhapus', text: 'Data kelas berhasil dihapus', timer: 1500, showConfirmButton: false });
        if(status === 'error') Swal.fire({ icon: 'error', title: 'Gagal', text: msg ? decodeURIComponent(msg) : 'Terjadi kesalahan sistem' });
        

        if(status) window.history.replaceState(null, null, window.location.pathname);
    </script>

</body>
</html>