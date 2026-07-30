<?php
session_start();
require_once '../src/Controllers/AbsensiController.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'guru') { header("Location: ../index.php"); exit; }

$controller = new AbsensiController();
$listKelas = $controller->index(); 


$listSiswa = [];
$selectedKelas = $_GET['kelas'] ?? '';
$selectedTgl = $_GET['tgl'] ?? date('Y-m-d');


if ($selectedKelas) {
    $listSiswa = $controller->getSiswaByKelas($selectedKelas);
}


if (isset($_POST['simpan_absensi'])) {
    $controller->prosesSimpan();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Input Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --primary: #0d47a1; --bg: #e3f2fd; --sidebar-width: 260px; }
        body { background-color: var(--bg); font-family: 'Poppins', sans-serif; }
        .sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: var(--sidebar-width); background: linear-gradient(180deg, #0d47a1 0%, #1565c0 100%); color: white; padding: 25px; z-index: 1000; }
        .nav-link { color: rgba(255,255,255,0.7); padding: 12px 15px; border-radius: 10px; margin-bottom: 5px; text-decoration: none; display: block; }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.15); color: white; }
        .main-content { margin-left: var(--sidebar-width); padding: 30px 40px; }
        
        .card-custom { background: white; border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 25px; margin-bottom: 20px; }
        
   
        .btn-check:checked + .btn-outline-success { background-color: #198754; color: white; }
        .btn-check:checked + .btn-outline-primary { background-color: #0d6efd; color: white; }
        .btn-check:checked + .btn-outline-warning { background-color: #ffc107; color: black; }
        .btn-check:checked + .btn-outline-danger { background-color: #dc3545; color: white; }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="mb-4 fw-bold fs-4 text-white"><i class="fas fa-chalkboard-teacher me-2"></i> E-ABSENSI</div>
        <a href="dashboard_guru.php" class="nav-link"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="absensi_form.php" class="nav-link active"><i class="fas fa-calendar-check me-2"></i> Input Absensi</a>
        <a href="absensi_list.php" class="nav-link"><i class="fas fa-list-ul me-2"></i> Daftar Absensi</a>
        <a href="../index.php?logout=true" class="nav-link text-warning mt-5"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </nav>

    <main class="main-content">
        <div class="card-custom">
            <h5 class="fw-bold mb-3 text-primary"><i class="fas fa-filter me-2"></i> Pilih Kelas & Tanggal</h5>
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-muted">Kelas</label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach($listKelas as $k): ?>
                            <option value="<?= $k->id_kelas ?>" <?= $selectedKelas == $k->id_kelas ? 'selected' : '' ?>>
                                <?= $k->nama_kelas ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-muted">Tanggal Absensi</label>
                    <input type="date" name="tgl" class="form-control" value="<?= $selectedTgl ?>" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100 fw-bold" style="background: #0d47a1;">Buka</button>
                </div>
            </form>
        </div>

        <?php if($selectedKelas && !empty($listSiswa)): ?>
        <form method="POST">
            <input type="hidden" name="id_kelas" value="<?= $selectedKelas ?>">
            <input type="hidden" name="tanggal" value="<?= $selectedTgl ?>">

            <div class="card-custom">
                <div class="d-flex justify-content-between mb-3">
                    <h5 class="fw-bold">Daftar Siswa</h5>
                    <span class="badge bg-info text-dark"><?= count($listSiswa) ?> Siswa</span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th class="text-center" width="40%">Status Kehadiran</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($listSiswa as $s): ?>
                            <tr>
                                <td class="fw-bold text-muted"><?= $s->nis ?></td>
                                <td class="fw-bold"><?= $s->nama_siswa ?></td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <input type="radio" class="btn-check" name="absensi[<?= $s->id_siswa ?>]" value="Hadir" id="h_<?= $s->id_siswa ?>" checked>
                                        <label class="btn btn-sm btn-outline-success" for="h_<?= $s->id_siswa ?>">Hadir</label>

                                        <input type="radio" class="btn-check" name="absensi[<?= $s->id_siswa ?>]" value="Izin" id="i_<?= $s->id_siswa ?>">
                                        <label class="btn btn-sm btn-outline-primary" for="i_<?= $s->id_siswa ?>">Izin</label>

                                        <input type="radio" class="btn-check" name="absensi[<?= $s->id_siswa ?>]" value="Sakit" id="s_<?= $s->id_siswa ?>">
                                        <label class="btn btn-sm btn-outline-warning" for="s_<?= $s->id_siswa ?>">Sakit</label>

                                        <input type="radio" class="btn-check" name="absensi[<?= $s->id_siswa ?>]" value="Alpha" id="a_<?= $s->id_siswa ?>">
                                        <label class="btn btn-sm btn-outline-danger" for="a_<?= $s->id_siswa ?>">Alpha</label>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" name="keterangan[<?= $s->id_siswa ?>]" class="form-control form-control-sm" placeholder="Opsional">
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" name="simpan_absensi" class="btn btn-primary px-5 py-2 rounded-pill fw-bold shadow" style="background: #0d47a1;">
                        <i class="fas fa-save me-2"></i> SIMPAN ABSENSI
                    </button>
                </div>
            </div>
        </form>
        <?php elseif($selectedKelas): ?>
            <div class="alert alert-warning text-center">Belum ada data siswa di kelas ini.</div>
        <?php endif; ?>

    </main>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        if(urlParams.get('status') === 'saved') {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Absensi telah disimpan.', timer: 1500, showConfirmButton: false });
        }
    </script>

</body>
</html>