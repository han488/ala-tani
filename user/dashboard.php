<?php
// user/dashboard.php - Dashboard user: lihat alat tersedia, history sewa
require_once '../config/koneksi.php';

// Check auth user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    redirect('../index.php');
}

$user_id = $_SESSION['user_id'];

// Fetch alat tersedia (stok > 0)
$alat_tersedia = $pdo->query("SELECT a.*, k.nama as kat_nama FROM alat a LEFT JOIN kategori k ON a.kategori_id = k.id WHERE stok > 0 ORDER BY a.nama")->fetchAll();

// History peminjaman user
$stmt = $pdo->prepare("SELECT p.*, a.nama as alat_nama FROM peminjaman p JOIN alat a ON p.alat_id = a.id WHERE p.user_id = ? ORDER BY p.created_at DESC LIMIT 10");
$stmt->execute([$user_id]);
$history = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Alat Tani</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="bi bi-person me-2"></i><?php echo htmlspecialchars($_SESSION['username']); ?></a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="pinjam.php"><i class="bi bi-calendar-check"></i> Pinjam Alat</a>
                <a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Dashboard Penyewa</h2>
        
        <!-- Alat Tersedia -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="bi bi-tools"></i> Alat Tersedia (Stok > 0)</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <?php foreach ($alat_tersedia as $alat): ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <?php if ($alat['foto']): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($alat['foto']); ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                            <?php endif; ?>
                            <div class="card-body">
                                <h6><?php echo htmlspecialchars($alat['nama']); ?></h6>
                                <p class="text-muted small"><?php echo htmlspecialchars($alat['kat_nama']); ?></p>
                                <p class="card-text"><?php echo substr($alat['deskripsi'] ?? '', 0, 100); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge bg-success"><?php echo $alat['stok']; ?> stok</span>
                                        <br><small>Rp <?php echo number_format($alat['harga_sewa_per_hari'], 0, ',', '.'); ?>/hari</small>
                                    </div>
                                    <a href="pinjam.php?id=<?php echo $alat['id']; ?>" class="btn btn-primary btn-sm">Pinjam</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php if (empty($alat_tersedia)): ?>
                <p class="text-center text-muted">Tidak ada alat tersedia saat ini.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- History Sewa -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-clock-history"></i> Riwayat Peminjaman</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Alat</th>
                                <th>Tgl Mulai - Selesai</th>
                                <th>Total Biaya</th>
                                <th>Denda</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['alat_nama']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['tgl_mulai'])); ?> - <?php echo date('d/m/Y', strtotime($row['tgl_selesai'])); ?></td>
                                <td>Rp <?php echo number_format($row['total_biaya'], 0, ',', '.'); ?></td>
                                <td>Rp <?php echo number_format($row['denda'], 0, ',', '.'); ?></td>
                                <td><span class="badge bg-<?php echo $row['status']=='dikembalikan' ? 'success' : ($row['status']=='dipinjam' ? 'warning' : 'secondary'); ?>"><?php echo ucfirst($row['status']); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

