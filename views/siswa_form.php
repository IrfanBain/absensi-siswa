<?php
session_start();
require_once '../src/Controllers/SiswaController.php';
require_once '../src/Models/Kelas.php';

if (!isset($_SESSION['role'])) { header("Location: ../index.php"); exit; }

$controller = new SiswaController();
$kelasModel = new Kelas();
$listKelas = $kelasModel->getAll();

$data = null;
if (isset($_GET['id'])) { $data = $controller->edit($_GET['id']); }
if (isset($_POST['simpan'])) { $controller->prosesSimpan(); }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Form Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background: #e3f2fd; font-family: 'Poppins', sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card-form { width: 450px; border: none; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden; }
        .card-header { background: #0d47a1; color: white; padding: 20px; text-align: center; } /* Warna Navy */
        .btn-primary { background: #0d47a1; border: none; }
        .btn-primary:hover { background: #1565c0; }
    </style>
</head>
<body>
    <div class="card card-form">
        <div class="card-header">
            <h5 class="m-0 fw-bold"><?= $data ? 'Edit Data Siswa' : 'Input Siswa Baru' ?></h5>
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <input type="hidden" name="id_siswa" value="<?= $data->id_siswa ?? '' ?>">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">NIS</label>
                    <input type="text" name="nis" class="form-control" required value="<?= $data->nis ?? '' ?>" placeholder="Nomor Induk Siswa">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required value="<?= $data->nama_siswa ?? '' ?>" placeholder="Nama Siswa">
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">Kelas</label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach($listKelas as $k): ?>
                            <option value="<?= $k->id_kelas ?>" <?= ($data && $data->id_kelas == $k->id_kelas) ? 'selected' : '' ?>>
                                <?= $k->nama_kelas ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" name="simpan" class="btn btn-primary rounded-pill fw-bold py-2">Simpan Data</button>
                    <a href="siswa_index.php" class="btn btn-light rounded-pill text-muted py-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>