<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('admin');

// Add student
if ($_POST && isset($_POST['add_siswa'])) {
    $nisn = $_POST['nisn'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $kelompok_umur = $_POST['kelompok_umur'];
    $nama_ortu = $_POST['nama_ortu'];
    $telepon_ortu = $_POST['telepon_ortu'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO siswa (nisn, nama, alamat, tanggal_lahir, kelompok_umur, nama_ortu, telepon_ortu) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nisn, $nama, $alamat, $tanggal_lahir, $kelompok_umur, $nama_ortu, $telepon_ortu]);
        setFlashMessage('Siswa berhasil ditambahkan!');
    } catch (PDOException $e) {
        setFlashMessage('Error: ' . $e->getMessage(), 'danger');
    }
}

// Delete student
if (isset($_GET['delete'])) {
    $siswa_id = $_GET['delete'];
    
    $stmt = $pdo->prepare("DELETE FROM siswa WHERE id = ?");
    $stmt->execute([$siswa_id]);
    setFlashMessage('Siswa berhasil dihapus!', 'success');
}

// Get all students
$stmt = $pdo->query("SELECT * FROM siswa ORDER BY kelompok_umur, nama");
$siswa = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Siswa - PAUD AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4">Manage Siswa</h2>

        <?php showFlashMessage(); ?>

        <!-- Add Student Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Tambah Siswa Baru</h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">NISN</label>
                                <input type="text" class="form-control" name="nisn" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" name="tanggal_lahir" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kelompok Umur</label>
                                <select class="form-select" name="kelompok_umur" required>
                                    <option value="2-3">2-3 Tahun</option>
                                    <option value="3-4">3-4 Tahun</option>
                                    <option value="4-5">4-5 Tahun</option>
                                    <option value="5-6">5-6 Tahun</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Orang Tua/Wali</label>
                                <input type="text" class="form-control" name="nama_ortu" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Telepon Orang Tua</label>
                                <input type="text" class="form-control" name="telepon_ortu">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" name="alamat" rows="3"></textarea>
                    </div>
                    <button type="submit" name="add_siswa" class="btn btn-primary">Tambah Siswa</button>
                </form>
            </div>
        </div>

        <!-- Students Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Daftar Siswa</h5>
            </div>
            <div class="card-body">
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
                                <td><?= htmlspecialchars($s['nama']) ?></td>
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
                                    <a href="?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Yakin ingin menghapus siswa ini?')">
                                        <i class="fas fa-trash"></i> Hapus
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