<?php
// File: admin/edit_user.php

include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('admin');

// 1. Cek ID User
if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$id = $_GET['id'];

// 2. Ambil Data User Lama
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    setFlashMessage('User tidak ditemukan!', 'danger');
    header("Location: manage_users.php");
    exit();
}

// 3. Proses Update Data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    $username = trim($_POST['username']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $role = $_POST['role'];
    $password_baru = $_POST['password'];

    try {
        if (!empty($password_baru)) {
            // Skenario A: Update data DAN Password
            $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET username = ?, nama_lengkap = ?, role = ?, password = ? WHERE id = ?");
            $stmt->execute([$username, $nama_lengkap, $role, $password_hash, $id]);
        } else {
            // Skenario B: Update data TANPA ganti password (biarkan password lama)
            $stmt = $pdo->prepare("UPDATE users SET username = ?, nama_lengkap = ?, role = ? WHERE id = ?");
            $stmt->execute([$username, $nama_lengkap, $role, $id]);
        }

        setFlashMessage('Data user berhasil diperbarui!', 'success');
        header("Location: manage_users.php");
        exit();

    } catch (PDOException $e) {
        // Tangani jika username sudah dipakai orang lain (Duplicate entry)
        if ($e->getCode() == 23000) {
            setFlashMessage('Username sudah digunakan user lain!', 'danger');
        } else {
            setFlashMessage('Error: ' . $e->getMessage(), 'danger');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - PAUD AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0"><i class="fas fa-user-edit text-warning"></i> Edit User</h5>
                    </div>
                    <div class="card-body">
                        <?php showFlashMessage(); ?>

                        <form method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password Baru</label>
                                        <input type="password" class="form-control" name="password" placeholder="(Biarkan kosong jika tidak diganti)">
                                        <small class="text-muted">Isi hanya jika ingin mereset password.</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Role</label>
                                        <select class="form-select" name="role" required>
                                            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                            <option value="guru" <?= $user['role'] == 'guru' ? 'selected' : '' ?>>Guru</option>
                                            <option value="kepsek" <?= $user['role'] == 'kepsek' ? 'selected' : '' ?>>Kepala Sekolah</option>
                                            <option value="orangtua" <?= $user['role'] == 'orangtua' ? 'selected' : '' ?>>Orang Tua</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="nama_lengkap" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-3">
                                <a href="manage_users.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                                <button type="submit" name="update_user" class="btn btn-warning"><i class="fas fa-save"></i> Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>