<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('orangtua');

// In a real system, we would link parent to student
// For demo, we'll assume parent can view all students
$stmt = $pdo->query("SELECT * FROM siswa ORDER BY nama");
$siswa = $stmt->fetchAll();

// Get raports for parent's children
$raports = [];
$tables = ['raport_2_3', 'raport_3_4', 'raport_4_5', 'raport_5_6'];

foreach ($tables as $table) {
    $stmt = $pdo->query("SELECT r.*, s.nama as nama_siswa, s.kelompok_umur 
                         FROM $table r 
                         JOIN siswa s ON r.siswa_id = s.id 
                         ORDER BY r.tahun_ajaran DESC, r.semester DESC 
                         LIMIT 5");
    $table_raports = $stmt->fetchAll();
    
    foreach ($table_raports as $raport) {
        $raport['usia'] = str_replace('_', '-', substr($table, 7));
        $raports[] = $raport;
    }
}

// Sort by creation date
usort($raports, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Orang Tua - PAUD AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4">Dashboard Orang Tua</h2>
        <p class="text-center text-muted">Selamat datang, <?= $_SESSION['nama_lengkap'] ?>! Pantau perkembangan anak Anda di sini.</p>

        <!-- Welcome Card -->
        <div class="card feature-card mb-4">
            <div class="card-body text-center">
                <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                <h4>Pantau Perkembangan Anak Anda</h4>
                <p class="lead">Akses raport digital dan lihat perkembangan belajar anak Anda dengan mudah</p>
                <a href="view_raport.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-file-pdf"></i> Lihat Raport Anak
                </a>
            </div>
        </div>

        <!-- Recent Raport -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history"></i> Raport Terbaru
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($raports)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle"></i> Belum ada raport tersedia.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Anak</th>
                                    <th>Kelompok</th>
                                    <th>Semester</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Tanggal Update</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($raports as $raport): ?>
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
                                        <a href="../reports/generate_pdf.php?id=<?= $raport['id'] ?>&usia=<?= $raport['usia'] ?>" 
                                           class="btn btn-danger btn-sm" target="_blank">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Information Cards -->
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-alt fa-3x text-primary mb-3"></i>
                        <h5>Jadwal Kegiatan</h5>
                        <p>Lihat jadwal kegiatan dan acara sekolah</p>
                        <div class="mt-3">
                            <small class="text-muted">
                                <strong>Kegiatan Mendatang:</strong><br>
                                - Piknik Akhir Tahun: 15 Juni 2024<br>
                                - Pentas Seni: 20 Juni 2024
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                        <h5>Perkembangan Anak</h5>
                        <p>Pantau grafik perkembangan belajar anak</p>
                        <div class="mt-3">
                            <small class="text-muted">
                                <strong>Area Perkembangan:</strong><br>
                                • Motorik & Kognitif<br>
                                • Sosial & Emosional<br>
                                • Bahasa & Seni
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-comments fa-3x text-info mb-3"></i>
                        <h5>Komunikasi</h5>
                        <p>Hubungi guru dan pihak sekolah</p>
                        <div class="mt-3">
                            <small class="text-muted">
                                <strong>Kontak Penting:</strong><br>
                                • Guru Kelas: 0812-3456-7890<br>
                                • Admin: (021) 1234567<br>
                                • Email: info@paudannur.sch.id
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>