<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('admin');

// Add user
if ($_POST && isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $nama_lengkap = $_POST['nama_lengkap'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role, nama_lengkap) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $password, $role, $nama_lengkap]);
        setFlashMessage('User berhasil ditambahkan!');
    } catch (PDOException $e) {
        setFlashMessage('Error: ' . $e->getMessage(), 'danger');
    }
}

// Delete user
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    
    // Prevent deleting own account
    if ($user_id == $_SESSION['user_id']) {
        setFlashMessage('Tidak dapat menghapus akun sendiri!', 'danger');
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        setFlashMessage('User berhasil dihapus!', 'success');
    }
}

// Get all users
$stmt = $pdo->query("SELECT * FROM users ORDER BY role, username");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - PAUD AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4">Manage Users</h2>

        <?php showFlashMessage(); ?>

        <!-- Add User Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Tambah User Baru</h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <select class="form-select" name="role" required>
                                    <option value="admin">Admin</option>
                                    <option value="guru">Guru</option>
                                    <option value="kepsek">Kepala Sekolah</option>
                                    <option value="orangtua">Orang Tua</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama_lengkap" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit" name="add_user" class="btn btn-primary">Tambah User</button>
                </form>
            </div>
        </div>

        <!-- Users Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Daftar Users</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Role</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
    <?php foreach ($users as $index => $user): ?>
    <tr>
        <td><?= $index + 1 ?></td>
        <td><?= htmlspecialchars($user['username']) ?></td>
        <td><?= htmlspecialchars($user['nama_lengkap']) ?></td>
        <td>
            <span class="badge bg-<?= 
                $user['role'] == 'admin' ? 'danger' : 
                ($user['role'] == 'guru' ? 'warning' : 
                ($user['role'] == 'kepsek' ? 'info' : 'success')) 
            ?>">
                <?= ucfirst($user['role']) ?>
            </span>
        </td>
        <td><?= formatTanggal($user['created_at']) ?></td>
        <td>
            <?php if ($user['id'] == $_SESSION['user_id']): ?>
                <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm text-white">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <span class="badge bg-secondary ms-1">Akun Saya</span>
            
            <?php else: ?>
                <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm text-white">
                    <i class="fas fa-edit"></i> Edit
                </a>
                
                <a href="?delete=<?= $user['id'] ?>" class="btn btn-danger btn-sm" 
                   onclick="return confirm('Yakin ingin menghapus user ini? Data raport yang terkait mungkin akan kehilangan referensi.')">
                    <i class="fas fa-trash"></i> Hapus
                </a>
            <?php endif; ?>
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