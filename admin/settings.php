<?php
// Gunakan include path absolut dari root
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('admin');

// 1. Proses Simpan Data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    $nama_sekolah = $_POST['nama_sekolah'];
    $alamat_sekolah = $_POST['alamat_sekolah'];
    $telepon_sekolah = $_POST['telepon_sekolah'];
    $email_sekolah = $_POST['email_sekolah'];
    $tahun_ajaran = $_POST['tahun_ajaran'];
    $semester_aktif = $_POST['semester_aktif'];

    try {
        // Update tabel settings (ID 1 selalu digunakan sebagai default)
        $stmt = $pdo->prepare("UPDATE settings SET 
            nama_sekolah = ?, 
            alamat_sekolah = ?, 
            telepon_sekolah = ?, 
            email_sekolah = ?, 
            tahun_ajaran = ?, 
            semester_aktif = ? 
            WHERE id = 1");
        
        $stmt->execute([
            $nama_sekolah, 
            $alamat_sekolah, 
            $telepon_sekolah, 
            $email_sekolah, 
            $tahun_ajaran, 
            $semester_aktif
        ]);

        setFlashMessage('Pengaturan sistem berhasil diperbarui!', 'success');
        
        // Refresh halaman agar data terbaru muncul
        header("Location: settings.php");
        exit;

    } catch (PDOException $e) {
        setFlashMessage('Gagal menyimpan: ' . $e->getMessage(), 'danger');
    }
}

// 2. Ambil Data Settings Saat Ini
$stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
$setting = $stmt->fetch(PDO::FETCH_ASSOC);

// Fallback jika data kosong (jaga-jaga)
if (!$setting) {
    $setting = [
        'nama_sekolah' => '',
        'alamat_sekolah' => '',
        'telepon_sekolah' => '',
        'email_sekolah' => '',
        'tahun_ajaran' => '',
        'semester_aktif' => '1'
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - PAUD AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4">System Settings</h2>

        <?php showFlashMessage(); ?>

        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0"><i class="fas fa-cogs"></i> Pengaturan Sistem</h5>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Nama Sekolah</label>
                                <input type="text" class="form-control" name="nama_sekolah" value="<?= htmlspecialchars($setting['nama_sekolah']) ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Alamat Sekolah</label>
                                <textarea class="form-control" name="alamat_sekolah" rows="3" required><?= htmlspecialchars($setting['alamat_sekolah']) ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Telepon Sekolah</label>
                                        <input type="text" class="form-control" name="telepon_sekolah" value="<?= htmlspecialchars($setting['telepon_sekolah']) ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email Sekolah</label>
                                        <input type="email" class="form-control" name="email_sekolah" value="<?= htmlspecialchars($setting['email_sekolah']) ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Tahun Ajaran Aktif</label>
                                        <input type="text" class="form-control" name="tahun_ajaran" value="<?= htmlspecialchars($setting['tahun_ajaran']) ?>" placeholder="Contoh: 2024/2025" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Semester Aktif</label>
                                        <select class="form-select" name="semester_aktif" required>
                                            <option value="1" <?= $setting['semester_aktif'] == '1' ? 'selected' : '' ?>>Semester 1 (Ganjil)</option>
                                            <option value="2" <?= $setting['semester_aktif'] == '2' ? 'selected' : '' ?>>Semester 2 (Genap)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" name="save_settings" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card mt-4 shadow-sm border-0">
                    <div class="card-body bg-info bg-opacity-10 rounded">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Versi Sistem:</strong> 1.0.0</p>
                                <p class="mb-1"><strong>Database:</strong> MySQL</p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <p class="mb-1"><strong>Server:</strong> <?= $_SERVER['SERVER_SOFTWARE'] ?></p>
                                <p class="mb-0"><strong>Status:</strong> <span class="badge bg-success">Online</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>