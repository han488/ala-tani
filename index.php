<?php
// index.php - Halaman login utama
require_once 'config/koneksi.php';

// Jika sudah login, redirect ke dashboard sesuai role
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        redirect('admin/dashboard.php');
    } else {
        redirect('user/dashboard.php');
    }
}

$error = '';
if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];
            
            if ($user['role'] == 'admin') {
                redirect('admin/dashboard.php');
            } else {
                redirect('user/dashboard.php');
            }
        } else {
            $error = 'Username atau password salah!';
        }
    } else {
        $error = 'Mohon isi username dan password!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Peminjaman Alat Pertanian</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
        <div class="col-lg-5 col-md-8 col-12">
            <div class="glass-card position-relative overflow-hidden">
                <div class="hero-bg position-absolute top-0 start-0 w-100 h-100"></div>
                <div class="card-body p-5 position-relative z-2">
                    <div class="text-center mb-5">
                        <div class="logo-circle mb-4 mx-auto">
                            <i class="bi bi-tools display-3 text-white opacity-75"></i>
                        </div>
                        <h1 class="fw-bold hero-title mb-2">Alat Tani</h1>
                        <p class="lead text-white-50 mb-0">Sistem Peminjaman Alat Pertanian</p>
                    </div>
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form method="POST" class="login-form">
                            <div class="input-group mb-4">
                                <span class="input-icon"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control input-field" name="username" placeholder="Username" required autofocus>
                            </div>
                            <div class="input-group mb-4">
                                <span class="input-icon"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control input-field" name="password" placeholder="Password" required>
                            </div>
                            <button type="submit" class="btn btn-success btn-login w-100 mb-4">
                                <span class="btn-text">Masuk</span>
                                <span class="loading spinner-border spinner-border-sm ms-2 d-none" role="status"></span>
                            </button>
                        </form>
                        <div class="text-center mb-4">
                            <a href="register.php" class="btn btn-outline-light btn-sm px-4 py-2">Daftar Baru</a>
                        </div>
                        <div class="demo-creds text-center opacity-75 small">
                            <strong>Demo:</strong> admin / admin123
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

