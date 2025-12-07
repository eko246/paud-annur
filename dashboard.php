<?php
// FILE: dashboard.php (Simpan di folder paling luar / root)

include 'includes/config.php';
include 'includes/auth.php';
include 'includes/functions.php';

// Cek apakah user sudah login
checkAuth();

// --- LOGIKA MENGHITUNG STATISTIK (DATA REAL) ---

// 1. Hitung Total Siswa
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM siswa");
    $total_siswa = $stmt->fetchColumn();
} catch (Exception $e) {
    $total_siswa = 0;
}

// 2. Hitung Total Guru
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'guru'");
    $total_guru = $stmt->fetchColumn();
} catch (Exception $e) {
    $total_guru = 0;
}

// 3. Hitung Total Raport (Gabungan semua tabel raport)
$total_raport = 0;
$tables = ['raport_2_3', 'raport_3_4', 'raport_4_5', 'raport_5_6'];

foreach ($tables as $table) {
    try {
        // Cek dulu apakah tabel ada agar tidak error jika belum create table
        $check = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($check->rowCount() > 0) {
            $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
            $total_raport += $count;
        }
    } catch (Exception $e) {
        // Abaikan error per tabel
    }
}

// 4. Data Akreditasi (Statik)
$akreditasi = "A"; 

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PAUD AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php include 'includes/header.php'; ?>

    <div class="container mb-5">
        <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border-start border-5 border-primary">
            <div class="container-fluid py-2">
                <h1 class="display-5 fw-bold text-primary">Halo, <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'User') ?>!</h1>
                <p class="col-md-8 fs-4">Selamat datang di Sistem Informasi Akademik PAUD AN-NUR. Anda login sebagai <strong><?= ucfirst($_SESSION['role'] ?? 'Guest') ?></strong>.</p>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-user-graduate fa-3x text-primary bg-primary bg-opacity-10 p-3 rounded-circle"></i>
                        </div>
                        <h2 class="card-title fw-bold"><?= $total_siswa ?></h2>
                        <p class="card-text text-muted">Total Siswa Aktif</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-chalkboard-teacher fa-3x text-success bg-success bg-opacity-10 p-3 rounded-circle"></i>
                        </div>
                        <h2 class="card-title fw-bold"><?= $total_guru ?></h2>
                        <p class="card-text text-muted">Total Guru</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-file-alt fa-3x text-warning bg-warning bg-opacity-10 p-3 rounded-circle"></i>
                        </div>
                        <h2 class="card-title fw-bold"><?= $total_raport ?></h2>
                        <p class="card-text text-muted">Raport Diterbitkan</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-medal fa-3x text-info bg-info bg-opacity-10 p-3 rounded-circle"></i>
                        </div>
                        <h2 class="card-title fw-bold"><?= $akreditasi ?></h2>
                        <p class="card-text text-muted">Akreditasi Sekolah</p>
                    </div>
                </div>
            </div>
        </div>

        <h4 class="mb-3 border-bottom pb-2">Akses Cepat</h4>
        <div class="row g-3">
            
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'guru'): ?>
                <div class="col-md-4">
                    <a href="guru/input_raport.php" class="btn btn-primary w-100 py-3 d-flex align-items-center justify-content-center shadow-sm">
                        <i class="fas fa-edit fa-lg me-2"></i> Input Raport Baru
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="guru/data_siswa.php" class="btn btn-success w-100 py-3 d-flex align-items-center justify-content-center shadow-sm">
                        <i class="fas fa-users fa-lg me-2"></i> Kelola Data Siswa
                    </a>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <div class="col-md-4">
                    <a href="admin/manage_users.php" class="btn btn-dark w-100 py-3 d-flex align-items-center justify-content-center shadow-sm">
                        <i class="fas fa-user-cog fa-lg me-2"></i> Kelola Pengguna
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="admin/manage_siswa.php" class="btn btn-success w-100 py-3 d-flex align-items-center justify-content-center shadow-sm">
                        <i class="fas fa-user-plus fa-lg me-2"></i> Kelola Siswa
                    </a>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'kepsek'): ?>
                <div class="col-md-4">
                    <a href="kepsek/view_raport.php" class="btn btn-info text-white w-100 py-3 d-flex align-items-center justify-content-center shadow-sm">
                        <i class="fas fa-chart-line fa-lg me-2"></i> Monitoring Raport
                    </a>
                </div>
            <?php endif; ?>

        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>