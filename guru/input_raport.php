<?php
include '../includes/config.php';
include '../includes/auth.php';

checkAuth('guru');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Raport - PAUD AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4">Pilih Kelompok Usia untuk Input Raport</h2>
        
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-baby fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">2-3 Tahun</h5>
                        <p class="card-text">Input raport untuk kelompok bermain usia 2-3 tahun</p>
                        <a href="input_raport_2_3.php" class="btn btn-primary">Input Raport</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-child fa-3x text-success mb-3"></i>
                        <h5 class="card-title">3-4 Tahun</h5>
                        <p class="card-text">Input raport untuk kelompok A usia 3-4 tahun</p>
                        <a href="input_raport_3_4.php" class="btn btn-success">Input Raport</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-user-graduate fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">4-5 Tahun</h5>
                        <p class="card-text">Input raport untuk kelompok B usia 4-5 tahun</p>
                        <a href="input_raport_4_5.php" class="btn btn-warning">Input Raport</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-graduation-cap fa-3x text-info mb-3"></i>
                        <h5 class="card-title">5-6 Tahun</h5>
                        <p class="card-text">Input raport untuk persiapan SD usia 5-6 tahun</p>
                        <a href="input_raport_5_6.php" class="btn btn-info">Input Raport</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>