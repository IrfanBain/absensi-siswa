<?php
session_start();
require_once 'src/Controllers/AuthController.php';
require_once 'src/Exceptions/LoginException.php';

$auth = new AuthController();
$errorMsg = '';


if (isset($_GET['logout'])) {
    $auth->logout();
}


if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') header("Location: views/dashboard_admin.php");
    else header("Location: views/dashboard_guru.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $auth->login();
    } catch (LoginException $e) {
        $errorMsg = $e->errorMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
    
            background: linear-gradient(135deg, #0d47a1 0%, #42a5f5 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }
        
        .card-login {
            width: 100%;
            max-width: 400px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            padding: 40px;
            text-align: center;
        }

        .logo-icon {
            width: 80px; height: 80px;
            background: #e3f2fd;
            color: #0d47a1;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .form-control {
            background: #f5f5f5;
            border: none;
            height: 50px;
            padding-left: 20px;
            border-radius: 30px;
            margin-bottom: 20px;
        }
        .form-control:focus {
            background: #e3f2fd;
            box-shadow: none;
            color: #0d47a1;
        }

        .btn-login {
            background: #0d47a1;
            color: white;
            border: none;
            height: 50px;
            border-radius: 30px;
            width: 100%;
            font-weight: 600;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        .btn-login:hover {
            background: #1565c0;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3);
        }
    </style>
</head>
<body>

    <div class="card-login">
        <div class="logo-icon">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h4 class="fw-bold text-dark mb-1">E-ABSENSI</h4>
        <p class="text-muted small mb-4">Sistem Absensi Digital</p>

        <?php if($errorMsg): ?>
            <div class="alert alert-danger py-2 small rounded-3 mb-4">
                <?= $errorMsg ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" class="btn btn-login">MASUK</button>
        </form>

        <div class="mt-4 text-muted small">
            &copy; 2025 SMA Negeri 1 Digital
        </div>
    </div>

</body>
</html>