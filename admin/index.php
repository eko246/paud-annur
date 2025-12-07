<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('admin');

// Get stats
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_siswa = $pdo->query("SELECT COUNT(*) FROM siswa")->fetchColumn();
$total_guru = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'guru'")->fetchColumn();
$total_orangtua = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'orangtua'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PAUD AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4">Admin Dashboard</h2>

        <!-- Statistics Cards -->
        <div class="row mb-5">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-users fa-3x text-primary"></i>
                    <h3 class="mt-3"><?= $total_users ?></h3>
                    <p class="text-muted">Total Users</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-user-graduate fa-3x text-success"></i>
                    <h3 class="mt-3"><?= $total_siswa ?></h3>
                    <p class="text-muted">Total Siswa</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-chalkboard-teacher fa-3x text-warning"></i>
                    <h3 class="mt-3"><?= $total_guru ?></h3>
                    <p class="text-muted">Total Guru</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-user-friends fa-3x text-info"></i>
                    <h3 class="mt-3"><?= $total_orangtua ?></h3>
                    <p class="text-muted">Total Orang Tua</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-user-cog fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Manage Users</h5>
                        <p class="card-text">Kelola semua pengguna sistem (Admin, Guru, Kepsek, Orangtua)</p>
                        <a href="manage_users.php" class="btn btn-primary">Kelola Users</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-user-graduate fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Manage Siswa</h5>
                        <p class="card-text">Kelola data siswa dan informasi orang tua/wali</p>
                        <a href="manage_siswa.php" class="btn btn-success">Kelola Siswa</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-cogs fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">System Settings</h5>
                        <p class="card-text">Konfigurasi sistem dan pengaturan umum</p>
                        <a href="settings.php" class="btn btn-warning">System Settings</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Activity</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Activity</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Admin</td>
                                <td>Login ke sistem</td>
                                <td><?= date('d/m/Y H:i') ?></td>
                            </tr>
                            <tr>
                                <td>Guru A</td>
                                <td>Input raport siswa</td>
                                <td><?= date('d/m/Y H:i', strtotime('-1 hour')) ?></td>
                            </tr>
                            <tr>
                                <td>Orangtua B</td>
                                <td>Melihat raport anak</td>
                                <td><?= date('d/m/Y H:i', strtotime('-2 hours')) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>