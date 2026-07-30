<?php
session_start();
require_once '../src/Controllers/KelasController.php';
if (!isset($_SESSION['role'])) { header("Location: ../index.php"); exit; }

$controller = new KelasController();
$data = null;
if (isset($_GET['id'])) { $data = $controller->edit($_GET['id']); }
if (isset($_POST['simpan'])) { $controller->prosesSimpan(); }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Form Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { background: #e3f2fd; font-family: 'Poppins', sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; }</style>
</head>
<body>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="width: 400px;">
        <div class="card-header bg-primary text-white text-center py-3">
            <h5 class="m-0 fw-bold"><?= $data ? 'Edit Kelas' : 'Tambah Kelas Baru' ?></h5>
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <input type="hidden" name="id_kelas" value="<?= $data->id_kelas ?? '' ?>">
                <div class="mb-3">
                    <label class="form-label small text-muted">Nama Kelas</label>
                    <input type="text" name="nama" class="form-control" required value="<?= $data->nama_kelas ?? '' ?>" placeholder="Cth: XII IPA 1">
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" name="simpan" class="btn btn-primary rounded-pill fw-bold">Simpan Data</button>
                    <a href="kelas_index.php" class="btn btn-light rounded-pill text-muted">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>