<?php
// user/pinjam.php - Form peminjaman alat dengan kalkulasi otomatis
require_once '../config/koneksi.php';

// Check auth user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    redirect('../index.php');
}

$user_id = $_SESSION['user_id'];
$alat_id = (int)($_GET['id'] ?? 0);
$error = $success = '';

if ($alat_id) {
    // Fetch alat detail
    $stmt = $pdo->prepare("SELECT * FROM alat WHERE id = ? AND stok > 0");
    $stmt->execute([$alat_id]);
    $alat = $stmt->fetch();
    
    if (!$alat) {
        $error = 'Alat tidak tersedia atau stok habis!';
    }
}

if ($_POST && isset($alat) && isset($alat['id'])) {
    $tgl_mulai = $_POST['tgl_mulai'];
    $tgl_selesai = $_POST['tgl_selesai'];
    
    $mulai = new DateTime($tgl_mulai);
    $selesai = new DateTime($tgl_selesai);
    $total_hari = $mulai->diff($selesai)->days + 1; // include both days
    
    if ($total_hari < 1) {
        $error = 'Tanggal mulai harus sebelum selesai!';
    } elseif ($total_hari > 30) {
        $error = 'Maksimal 30 hari!';
    } else {
        $total_biaya = $total_hari * $alat['harga_sewa_per_hari'];
        
        $stmt = $pdo->prepare("INSERT INTO peminjaman (user_id, alat_id, tgl_mulai, tgl_selesai, total_hari, total_biaya) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$user_id, $alat['id'], $tgl_mulai, $tgl_selesai, $total_hari, $total_biaya])) {
            // Kurangi stok sementara (admin approve later full logic)
            $pdo->prepare("UPDATE alat SET stok = stok - 1 WHERE id = ?")->execute([$alat['id']]);
            $success = 'Peminjaman berhasil diajukan! Menunggu approval admin.';
        } else {
            $error = 'Error submit peminjaman!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Alat - Alat Tani</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">Dashboard</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <a href="dashboard.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
        <h2><i class="bi bi-calendar-check"></i> Ajukan Peminjaman</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
            <a href="dashboard.php" class="btn btn-primary">Lihat Dashboard</a>
        <?php elseif ($alat): ?>
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5><?php echo htmlspecialchars($alat['nama']); ?></h5>
                            <p><?php echo htmlspecialchars($alat['deskripsi']); ?></p>
                            <?php if ($alat['foto']): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($alat['foto']); ?>" class="img-fluid rounded">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h6>Detail Sewa</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <label>Tanggal Mulai</label>
                                    <input type="date" class="form-control" name="tgl_mulai" required>
                                </div>
                                <div class="mb-3">
                                    <label>Tanggal Selesai</label>
                                    <input type="date" class="form-control" name="tgl_selesai" required>
                                </div>
                                <div class="mb-3">
                                    <label>Total Hari <small>(Auto calc)</small></label>
                                    <input type="text" class="form-control bg-light" id="total_hari" readonly>
                                </div>
                                <div class="mb-3">
                                    <label>Total Biaya (Rp) <small>Harga: Rp <?php echo number_format($alat['harga_sewa_per_hari'], 0, ',', '.'); ?>/hari</small></label>
                                    <input type="text" class="form-control bg-light" id="total_biaya" readonly>
                                </div>
                                <button type="submit" class="btn btn-success w-100">Ajukan Peminjaman</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Pilih alat dari dashboard untuk pinjam.</div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const mulai = document.querySelector('input[name="tgl_mulai"]');
        const selesai = document.querySelector('input[name="tgl_selesai"]');
        const hariEl = document.getElementById('total_hari');
        const biayaEl = document.getElementById('total_biaya');
        const harga = <?php echo isset($alat) ? ($alat['harga_sewa_per_hari'] ?? 0) : 0; ?>;
        
        function calc() {
            if (mulai.value && selesai.value) {
                const d1 = new Date(mulai.value);
                const d2 = new Date(selesai.value);
                const hari = Math.max(1, Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24)) + 1);
                hariEl.value = hari + ' hari';
                biayaEl.value = new Intl.NumberFormat('id-ID').format(hari * harga);
            }
        }
        mulai.addEventListener('change', calc);
        selesai.addEventListener('change', calc);
    </script>
</body>
</html>

