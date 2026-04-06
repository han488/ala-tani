<?php
// admin/booking.php - Kelola approval peminjaman (ACC booking system)
require_once '../config/koneksi.php';

// Check auth admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    redirect('../index.php');
}

$message = '';

// Handle approve/reject
if ($_POST) {
    $id = (int)$_POST['id'];
    $action = $_POST['action'];
    
    $stmt = $pdo->prepare("SELECT alat_id, status FROM peminjaman WHERE id = ?");
    $stmt->execute([$id]);
    $booking = $stmt->fetch();
    
    if ($booking && $booking['status'] === 'booking') {
        if ($action === 'approve') {
            // Approve: status to 'dipinjam' (stok already -1)
            $stmt = $pdo->prepare("UPDATE peminjaman SET status = 'dipinjam' WHERE id = ?");
            if ($stmt->execute([$id])) {
                $message = '<div class="alert alert-success">Booking disetujui!</div>';
            }
        } elseif ($action === 'reject') {
            // Reject: status 'rejected', restore stok
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("UPDATE peminjaman SET status = 'rejected' WHERE id = ?");
                $stmt->execute([$id]);
                
                $stmt = $pdo->prepare("UPDATE alat SET stok = stok + 1 WHERE id = ?");
                $stmt->execute([$booking['alat_id']]);
                
                $pdo->commit();
                $message = '<div class="alert alert-warning">Booking ditolak dan stok dikembalikan.</div>';
            } catch (Exception $e) {
                $pdo->rollBack();
                $message = '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
            }
        }
    } else {
        $message = '<div class="alert alert-danger">Booking tidak valid atau sudah diproses.</div>';
    }
}

// Fetch all peminjaman with details, order by created_at DESC
$peminjaman = $pdo->query("
    SELECT p.*, u.username, a.nama as alat_nama 
    FROM peminjaman p 
    JOIN users u ON p.user_id = u.id 
    JOIN alat a ON p.alat_id = a.id 
    ORDER BY p.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Booking - Admin Alat Tani</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php"><i class="bi bi-house me-2"></i>Dashboard</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a class="nav-link" href="alat.php"><i class="bi bi-tools"></i> Alat</a>
                <a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <h2><i class="bi bi-calendar-check"></i> Kelola Peminjaman / Booking</h2>
        <?php echo $message ?? ''; ?>
        
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h6>Daftar Semua Peminjaman</h6>
                <span class="badge bg-warning fs-6">Prioritaskan status <strong>booking</strong></span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Alat</th>
                                <th>Tgl Mulai - Selesai</th>
                                <th>Total Biaya (Rp)</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($peminjaman as $row): ?>
                            <tr class="<?php echo $row['status'] === 'booking' ? 'table-warning' : ''; ?>">
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo htmlspecialchars($row['alat_nama']); ?></td>
                                <td>
                                    <small><?php echo date('d/m/Y', strtotime($row['tgl_mulai'])); ?> → <?php echo date('d/m/Y', strtotime($row['tgl_selesai'])); ?></small>
                                </td>
                                <td><strong>Rp <?php echo number_format($row['total_biaya'], 0, ',', '.'); ?></strong></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $row['status']=='booking' ? 'warning' : 
                                             ($row['status']=='dipinjam' ? 'info' : 
                                             ($row['status']=='dikembalikan' ? 'success' : 'secondary')); 
                                    ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'booking'): ?>
                                        <form method="POST" style="display:inline;" class="me-1">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="action" value="approve" class="btn btn-sm btn-success" onclick="return confirm('Setujui peminjaman ini?')">
                                                <i class="bi bi-check-circle"></i> Approve
                                            </button>
                                        </form>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger" onclick="return confirm('Tolak dan kembalikan stok?')">
                                                <i class="bi bi-x-circle"></i> Reject
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted small">Sudah diproses</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($peminjaman)): ?>
                            <tr><td colspan="7" class="text-center text-muted">Belum ada peminjaman.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

