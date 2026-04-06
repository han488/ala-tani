<?php
// admin/dashboard.php - Dashboard admin dengan statistik
require_once '../config/koneksi.php';

// Check login dan role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    redirect('../index.php');
}

// Ambil statistik
$total_alat = $pdo->query("SELECT COUNT(*) FROM alat")->fetchColumn();
$total_kategori = $pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn();
$total_peminjaman = $pdo->query("SELECT COUNT(*) FROM peminjaman")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'booking'")->fetchColumn();
$dipinjam = $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam'")->fetchColumn();
$rejected = $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'rejected'")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_biaya + denda) FROM peminjaman WHERE status = 'dikembalikan'")->fetchColumn() ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Alat Tani</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="bi bi-house me-2"></i>Admin Panel</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a class="nav-link" href="booking.php"><i class="bi bi-calendar-check"></i> Kelola Booking</a>
                <a class="nav-link" href="alat.php"><i class="bi bi-tools"></i> Manajemen Alat</a>
                <a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Dashboard Admin</h2>
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5><i class="bi bi-grid-3x3-gap me-2"></i>Total Alat</h5>
                        <h2><?php echo $total_alat; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5><i class="bi bi-tags me-2"></i>Kategori</h5>
                        <h2><?php echo $total_kategori; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5><i class="bi bi-clock-history me-2"></i>Booking</h5>
                        <h2><?php echo $pending; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5><i class="bi bi-person-lines-fill me-2"></i>Dipinjam</h5>
                        <h2><?php echo $dipinjam; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-secondary">
                    <div class="card-body">
                        <h5><i class="bi bi-x-circle me-2"></i>Ditolak</h5>
                        <h2><?php echo $rejected ?? 0; ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <a href="booking.php" class="card text-decoration-none">
                    <div class="card-body text-center bg-light">
                        <h5><i class="bi bi-calendar-check text-warning"></i> Kelola Booking</h5>
                        <p class="fs-4"><?php echo $pending; ?> pending</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Total Peminjaman</h5>
                        <p class="fs-3"><?php echo $total_peminjaman; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Total Pendapatan (Rp)</h5>
                        <p class="fs-3 text-success"><?php echo number_format($total_revenue, 0, ',', '.'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

