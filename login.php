<?php
session_start();
include 'config.php';

$error = '';
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Cek user berdasarkan username & password langsung
    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $row['username'];
        $_SESSION['role']     = $row['role'];

        if ($row['role'] === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Universitas Potensi Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(180deg, rgba(15,23,42,0.85), rgba(15,23,42,0.65)), url('uploads/gedung.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }
        .login-card {
            width: 380px;
            border: none;
            border-radius: 1.5rem;
            background: rgba(255,255,255,0.95);
            color: #102a43;
            box-shadow: 0 18px 60px rgba(15,23,42,0.25);
        }
        .login-card .form-control {
            border-radius: 1rem;
        }
        .login-card .btn-primary {
            border-radius: 1rem;
        }
        .login-marquee {
            background: rgba(29, 78, 216, 0.12);
            color: #0f172a;
            border-radius: 1rem;
            padding: 0.85rem 1rem;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        .login-marquee marquee {
            font-weight: 600;
            color: #1d4ed8;
        }
    </style>
</head>
<body>
<div class="card login-card p-4 shadow-sm">
    <div class="text-center mb-3">
        <h4 class="fw-bold">Universitas Potensi Utama</h4>
        <p class="text-muted small">Silakan login untuk melanjutkan</p>
    </div>
    <div class="login-marquee">
        <marquee behavior="scroll" direction="left" scrollamount="6">Halaman login ini hanya untuk pengguna resmi. Jangan mengakses tanpa izin atau membagikan kredensial login.</marquee>
    </div>
    <?php if($error): ?>
        <div class="alert alert-danger py-2 text-center small"><?= $error; ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    </form>
</div>
</body>
</html>