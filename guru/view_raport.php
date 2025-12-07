<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('guru');

// Get all raports
$raports = [];
$tables = ['raport_2_3', 'raport_3_4', 'raport_4_5', 'raport_5_6'];

foreach ($tables as $table) {
    // Ambil data dari setiap tabel umur
    $stmt = $pdo->query("SELECT r.*, s.nama as nama_siswa, s.kelompok_umur 
                         FROM $table r 
                         JOIN siswa s ON r.siswa_id = s.id 
                         ORDER BY r.created_at DESC 
                         LIMIT 10");
    $table_raports = $stmt->fetchAll();
    
    foreach ($table_raports as $raport) {
        // Normalisasi format usia (misal raport_2_3 jadi 2-3)
        $raport['usia'] = str_replace('_', '-', substr($table, 7));
        $raports[] = $raport;
    }
}

// Sort by creation date (Terbaru paling atas)
usort($raports, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Raport - PAUD AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4">View Raport</h2>

        <?php showFlashMessage(); ?>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Daftar Raport Terbaru</h5>
            </div>
            <div class="card-body">
                <?php if (empty($raports)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle"></i> Belum ada raport yang diinput.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelompok Umur</th>
                                    <th>Semester</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Tanggal Input</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                           <tbody>
    <?php foreach ($raports as $index => $raport): ?>
        <tr>
            <td class="align-middle"><?= $index + 1 ?></td>
            
            <td class="align-middle">
                <strong><?= htmlspecialchars($raport['nama_siswa']) ?></strong>
            </td>
            
            <td class="align-middle">
                <span class="badge bg-<?= 
                    $raport['usia'] == '2-3' ? 'info' : 
                    ($raport['usia'] == '3-4' ? 'primary' : 
                    ($raport['usia'] == '4-5' ? 'warning' : 'success')) 
                ?>">
                    <?= $raport['usia'] ?> Tahun
                </span>
            </td>
            
            <td class="align-middle">Semester <?= $raport['semester'] ?></td>
            
            <td class="align-middle"><?= htmlspecialchars($raport['tahun_ajaran']) ?></td>
            
            <td class="align-middle"><?= formatTanggal($raport['created_at']) ?></td>
            
            <td class="align-middle">
                <div class="btn-group" role="group">
                    <a href="../reports/generate_pdf.php?id=<?= $raport['id'] ?>&usia=<?= $raport['usia'] ?>" 
                       class="btn btn-danger btn-sm" target="_blank" title="Cetak PDF">
                        <i class="fas fa-file-pdf"></i>
                    </a>

                    <a href="hapus_raport.php?id=<?= $raport['id'] ?>&usia=<?= $raport['usia'] ?>" 
                       class="btn btn-dark btn-sm" 
                       onclick="return confirm('Yakin ingin menghapus raport siswa ini secara permanen? Data tidak bisa dikembalikan.')"
                       title="Hapus Data">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Cari Raport</h5>
            </div>
            <div class="card-body">
                <form method="get" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nama Siswa</label>
                        <input type="text" class="form-control" name="nama" placeholder="Cari nama siswa...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kelompok Umur</label>
                        <select class="form-select" name="kelompok_umur">
                            <option value="">Semua</option>
                            <option value="2-3">2-3 Tahun</option>
                            <option value="3-4">3-4 Tahun</option>
                            <option value="4-5">4-5 Tahun</option>
                            <option value="5-6">5-6 Tahun</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Semester</label>
                        <select class="form-select" name="semester">
                            <option value="">Semua</option>
                            <option value="1">Semester 1</option>
                            <option value="2">Semester 2</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>