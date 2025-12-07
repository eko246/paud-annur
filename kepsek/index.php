<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('kepsek');

// Get statistics
$total_siswa = $pdo->query("SELECT COUNT(*) FROM siswa")->fetchColumn();
$total_guru = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'guru'")->fetchColumn();
$total_raport = $pdo->query("SELECT COUNT(*) FROM raport_2_3")->fetchColumn() +
                $pdo->query("SELECT COUNT(*) FROM raport_3_4")->fetchColumn() +
                $pdo->query("SELECT COUNT(*) FROM raport_4_5")->fetchColumn() +
                $pdo->query("SELECT COUNT(*) FROM raport_5_6")->fetchColumn();

// Get students by group
$count_2_3 = $pdo->query("SELECT COUNT(*) FROM siswa WHERE kelompok_umur = '2-3'")->fetchColumn();
$count_3_4 = $pdo->query("SELECT COUNT(*) FROM siswa WHERE kelompok_umur = '3-4'")->fetchColumn();
$count_4_5 = $pdo->query("SELECT COUNT(*) FROM siswa WHERE kelompok_umur = '4-5'")->fetchColumn();
$count_5_6 = $pdo->query("SELECT COUNT(*) FROM siswa WHERE kelompok_umur = '5-6'")->fetchColumn();

// Get recent activity
$recent_raports = [];
$tables = ['raport_2_3', 'raport_3_4', 'raport_4_5', 'raport_5_6'];

foreach ($tables as $table) {
    $stmt = $pdo->query("SELECT r.*, s.nama as nama_siswa, s.kelompok_umur 
                         FROM $table r 
                         JOIN siswa s ON r.siswa_id = s.id 
                         ORDER BY r.created_at DESC 
                         LIMIT 3");
    $table_raports = $stmt->fetchAll();
    
    foreach ($table_raports as $raport) {
        $raport['usia'] = str_replace('_', '-', substr($table, 7));
        $recent_raports[] = $raport;
    }
}

// Sort by creation date
usort($recent_raports, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepala Sekolah - PAUD AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4">Dashboard Kepala Sekolah</h2>
        <p class="text-center text-muted">Selamat datang, <?= $_SESSION['nama_lengkap'] ?>! Pantau keseluruhan aktivitas sekolah di sini.</p>

        <!-- Statistics Cards -->
        <div class="row mb-5">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-user-graduate fa-3x text-primary"></i>
                    <h3 class="mt-3"><?= $total_siswa ?></h3>
                    <p class="text-muted">Total Siswa</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-chalkboard-teacher fa-3x text-success"></i>
                    <h3 class="mt-3"><?= $total_guru ?></h3>
                    <p class="text-muted">Total Guru</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-file-alt fa-3x text-warning"></i>
                    <h3 class="mt-3"><?= $total_raport ?></h3>
                    <p class="text-muted">Total Raport</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-star fa-3x text-info"></i>
                    <h3 class="mt-3">A</h3>
                    <p class="text-muted">Akreditasi</p>
                </div>
            </div>
        </div>

        <!-- Students by Group -->
        <div class="row mb-5">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-baby fa-2x text-info"></i>
                    <h4 class="mt-2"><?= $count_2_3 ?></h4>
                    <p class="text-muted">2-3 Tahun</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-child fa-2x text-primary"></i>
                    <h4 class="mt-2"><?= $count_3_4 ?></h4>
                    <p class="text-muted">3-4 Tahun</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-user-graduate fa-2x text-warning"></i>
                    <h4 class="mt-2"><?= $count_4_5 ?></h4>
                    <p class="text-muted">4-5 Tahun</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-graduation-cap fa-2x text-success"></i>
                    <h4 class="mt-2"><?= $count_5_6 ?></h4>
                    <p class="text-muted">5-6 Tahun</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-5">
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-bar fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Laporan Statistik</h5>
                        <p class="card-text">Lihat laporan statistik perkembangan siswa dan aktivitas sekolah</p>
                        <a href="view_reports.php" class="btn btn-primary">Lihat Laporan</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Raport Siswa</h5>
                        <p class="card-text">Monitor dan review raport semua siswa dari berbagai kelompok usia</p>
                        <a href="view_reports.php" class="btn btn-danger">Monitor Raport</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Data Guru & Staff</h5>
                        <p class="card-text">Kelola informasi guru dan staff pengajar</p>
                        <a href="../admin/manage_users.php" class="btn btn-success">Kelola Staff</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history"></i> Aktivitas Terbaru
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($recent_raports)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle"></i> Belum ada aktivitas raport.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>Kelompok</th>
                                    <th>Semester</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Tanggal Input</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_raports as $raport): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($raport['nama_siswa']) ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $raport['usia'] == '2-3' ? 'info' : 
                                            ($raport['usia'] == '3-4' ? 'primary' : 
                                            ($raport['usia'] == '4-5' ? 'warning' : 'success')) 
                                        ?>">
                                            <?= $raport['usia'] ?> Tahun
                                        </span>
                                    </td>
                                    <td>Semester <?= $raport['semester'] ?></td>
                                    <td><?= htmlspecialchars($raport['tahun_ajaran']) ?></td>
                                    <td><?= formatTanggal($raport['created_at']) ?></td>
                                    <td>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check"></i> Selesai
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- School Information -->
        <div class="row mt-5">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-info-circle"></i> Informasi Sekolah
                        </h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Nama:</strong> PAUD AN-NUR</p>
                        <p><strong>Alamat:</strong> Jl. Pendidikan No. 123, Tangerang Selatan</p>
                        <p><strong>Telepon:</strong> (021) 1234567</p>
                        <p><strong>Email:</strong> info@paudannur.sch.id</p>
                        <p><strong>Akreditasi:</strong> A (Unggul)</p>
                        <p><strong>Jumlah Kelas:</strong> 4 Kelompok Usia</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-chart-line"></i> Statistik Cepat
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>Rasio Guru:Siswa:</strong> 
                            <span class="badge bg-info">1:8</span>
                        </div>
                        <div class="mb-3">
                            <strong>Tingkat Kelulusan:</strong> 
                            <span class="badge bg-success">98%</span>
                        </div>
                        <div class="mb-3">
                            <strong>Kepuasan Orang Tua:</strong> 
                            <span class="badge bg-warning">95%</span>
                        </div>
                        <div class="mb-3">
                            <strong>Kehadiran Siswa:</strong> 
                            <span class="badge bg-primary">92%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>