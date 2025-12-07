<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('guru');

// Get students by teacher's assigned group (in real implementation, this would be filtered)
$stmt = $pdo->query("SELECT * FROM siswa ORDER BY kelompok_umur, nama");
$siswa = $stmt->fetchAll();

// Count students by group
$count_2_3 = $pdo->query("SELECT COUNT(*) FROM siswa WHERE kelompok_umur = '2-3'")->fetchColumn();
$count_3_4 = $pdo->query("SELECT COUNT(*) FROM siswa WHERE kelompok_umur = '3-4'")->fetchColumn();
$count_4_5 = $pdo->query("SELECT COUNT(*) FROM siswa WHERE kelompok_umur = '4-5'")->fetchColumn();
$count_5_6 = $pdo->query("SELECT COUNT(*) FROM siswa WHERE kelompok_umur = '5-6'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - PAUD AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4">Data Siswa</h2>

        <!-- Statistics -->
        <div class="row mb-4">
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

        <!-- Students Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Daftar Siswa</h5>
            </div>
            <div class="card-body">

                <!-- 🟢 Tombol Tambah Siswa -->
                <div class="d-flex justify-content-end mb-3">
                    <a href="tambah_siswa.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Siswa
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>NISN</th>
                                <th>Nama</th>
                                <th>Kelompok Umur</th>
                                <th>Tanggal Lahir</th>
                                <th>Orang Tua</th>
                                <th>Telepon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($siswa as $index => $s): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($s['nisn']) ?></td>
                                <td><strong><?= htmlspecialchars($s['nama']) ?></strong></td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $s['kelompok_umur'] == '2-3' ? 'info' : 
                                        ($s['kelompok_umur'] == '3-4' ? 'primary' : 
                                        ($s['kelompok_umur'] == '4-5' ? 'warning' : 'success')) 
                                    ?>">
                                        <?= $s['kelompok_umur'] ?> Tahun
                                    </span>
                                </td>
                                <td><?= formatTanggal($s['tanggal_lahir']) ?></td>
                                <td><?= htmlspecialchars($s['nama_ortu']) ?></td>
                                <td><?= htmlspecialchars($s['telepon_ortu']) ?></td>
                                <td>
                                    <a href="input_raport_<?= str_replace('-', '_', $s['kelompok_umur']) ?>.php?siswa_id=<?= $s['id'] ?>" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit"></i> Input Raport
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
