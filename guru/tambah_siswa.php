<?php
include '../includes/config.php';
include '../includes/auth.php'; // Pastikan auth di-include
include '../includes/functions.php'; // Opsional jika butuh fungsi lain

checkAuth('guru');
// 'functions.php' mungkin tidak diperlukan di sini kecuali ada fungsi khusus
// include '../includes/functions.php'; 

// Inisialisasi pesan
$message = '';
$message_type = ''; // 'success' or 'danger'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nisn = trim($_POST['nisn']);
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $kelompok_umur = $_POST['kelompok_umur'];
    $nama_ortu = trim($_POST['nama_ortu']);
    $telepon_ortu = trim($_POST['telepon_ortu']);

    // Validasi sederhana
    if (!empty($nisn) && !empty($nama) && !empty($kelompok_umur)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO siswa (nisn, nama, alamat, tanggal_lahir, kelompok_umur, nama_ortu, telepon_ortu) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nisn, $nama, $alamat, $tanggal_lahir, $kelompok_umur, $nama_ortu, $telepon_ortu]);
            
            // Set session flash message untuk redirect
            session_start(); // Pastikan session dimulai
            $_SESSION['flash_message'] = [
                'type' => 'success',
                'message' => 'Data siswa berhasil ditambahkan!'
            ];
            header("Location: data_siswa.php");
            exit;
            
        } catch (PDOException $e) {
            // Tangani error duplikat NISN atau lainnya
            $message = "Gagal menambahkan data. Error: " . $e->getMessage();
            $message_type = 'danger';
        }
    } else {
        // Jika validasi sisi klien gagal (meskipun sudah ada 'required')
        $message = 'Harap isi semua kolom wajib (NISN, Nama, Kelompok Umur)!';
        $message_type = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet"> 
</head>
<body class="bg-light">

    <?php 
    // Menggunakan path relatif '../' untuk naik satu level folder
    include '../includes/header.php'; 
    ?>

    <div class="container mt-5 mb-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Tambah Data Siswa</h4>
            </div>
            <div class="card-body">
                
                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">NISN</label>
                        <input type="text" name="nisn" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Siswa</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kelompok Umur</label>
                        <select name="kelompok_umur" class="form-select" required>
                            <option value="">-- Pilih Umur --</option>
                            <option value="2-3">2-3 Tahun</option>
                            <option value="3-4">3-4 Tahun</option>
                            <option value="4-5">4-5 Tahun</option>
                            <option value="5-6">5-6 Tahun</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Orang Tua</label>
                        <input type="text" name="nama_ortu" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telepon Orang Tua</label>
                        <input type="text" name="telepon_ortu" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="data_siswa.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>