<?php
// Pastikan Config sudah di-load agar BASE_URL terbaca
require_once __DIR__ . '/config.php';
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/dashboard.php">
            <i class="fas fa-school me-2"></i>PAUD AN-NUR
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage == 'dashboard.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/dashboard.php">
                        <i class="fas fa-home me-1"></i> Dashboard
                    </a>
                </li>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-cogs me-1"></i> Admin
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/manage_users.php">Kelola User</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/manage_siswa.php">Kelola Siswa</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/settings.php">Pengaturan</a></li>
                    </ul>
                </li>
                <?php endif; ?>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'guru'): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-chalkboard-teacher me-1"></i> Guru
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/guru/data_siswa.php">Data Siswa</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/guru/input_raport.php">Input Raport</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/guru/view_raport.php">Lihat Raport</a></li>
                    </ul>
                </li>
                <?php endif; ?>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'kepsek'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/kepsek/view_raport.php">
                        <i class="fas fa-file-signature me-1"></i> Monitoring
                    </a>
                </li>
                <?php endif; ?>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'orangtua'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/orangtua/view_raport.php">
                        <i class="fas fa-book-open me-1"></i> Raport Anak
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> 
                            <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'User') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text text-muted small">Role: <?= ucfirst($_SESSION['role']) ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger fw-bold" href="<?= BASE_URL ?>/logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/login.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>