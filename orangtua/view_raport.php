<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('orangtua');

// Get all raports for parent view
$raports = [];
$tables = ['raport_2_3', 'raport_3_4', 'raport_4_5', 'raport_5_6'];

// Ambil Nama Lengkap Orang Tua dari Session
$nama_ortu_login = $_SESSION['nama_lengkap'];

foreach ($tables as $table) {
    // Tambahkan WHERE s.nama_ortu = ?
    $stmt = $pdo->prepare("SELECT r.*, s.nama as nama_siswa, s.kelompok_umur, s.nisn
                           FROM $table r 
                           JOIN siswa s ON r.siswa_id = s.id 
                           WHERE s.nama_ortu = ? 
                           ORDER BY r.tahun_ajaran DESC, r.semester DESC");
    $stmt->execute([$nama_ortu_login]);
    $table_raports = $stmt->fetchAll();
    
    foreach ($table_raports as $raport) {
        $raport['usia'] = str_replace('_', '-', substr($table, 7));
        $raports[] = $raport;
    }
}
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
        <h2 class="text-center mb-4">Raport Digital Anak</h2>
        <p class="text-center text-muted">Lihat dan unduh raport perkembangan anak Anda</p>

        <?php if (empty($raports)): ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle fa-2x mb-3"></i>
                <h4>Belum Ada Raport Tersedia</h4>
                <p>Raport anak Anda akan muncul di sini setelah diinput oleh guru.</p>
            </div>
        <?php else: ?>
            <!-- Raport List -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list"></i> Daftar Raport
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Anak</th>
                                    <th>NISN</th>
                                    <th>Kelompok</th>
                                    <th>Semester</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Tanggal Update</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($raports as $raport): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($raport['nama_siswa']) ?></strong>
                                    </td>
                                    <td><?= htmlspecialchars($raport['nisn']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $raport['usia'] == '2-3' ? 'info' : 
                                            ($raport['usia'] == '3-4' ? 'primary' : 
                                            ($raport['usia'] == '4-5' ? 'warning' : 'success')) 
                                        ?>">
                                            <?= $raport['usia'] ?> Tahun
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">Semester <?= $raport['semester'] ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($raport['tahun_ajaran']) ?></td>
                                    <td><?= formatTanggal($raport['created_at']) ?></td>
                                    <td>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check"></i> Selesai
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="../reports/generate_pdf.php?id=<?= $raport['id'] ?>&usia=<?= $raport['usia'] ?>" 
                                               class="btn btn-danger btn-sm" target="_blank" title="Download PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <button type="button" class="btn btn-info btn-sm" 
                                                    onclick="showRaportDetail(<?= htmlspecialchars(json_encode($raport)) ?>)" 
                                                    title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Raport Detail Modal -->
            <div class="modal fade" id="raportDetailModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Detail Raport</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" id="raportDetailContent">
                            <!-- Content will be loaded by JavaScript -->
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="button" class="btn btn-primary" onclick="printRaport()">
                                <i class="fas fa-print"></i> Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Information Section -->
        <div class="row mt-5">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-info-circle"></i> Informasi Raport
                        </h6>
                    </div>
                    <div class="card-body">
                        <h6>Skala Penilaian:</h6>
                        <ul class="list-unstyled">
                            <li><strong>BB</strong> (Belum Berkembang) - Belum menunjukkan tanda-tanda perkembangan</li>
                            <li><strong>MB</strong> (Mulai Berkembang) - Mulai menunjukkan tanda-tanda perkembangan</li>
                            <li><strong>BSH</strong> (Berkembang Sesuai Harapan) - Perkembangan sesuai dengan yang diharapkan</li>
                            <li><strong>BSB</strong> (Berkembang Sangat Baik) - Perkembangan melebihi harapan</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-question-circle"></i> Bantuan
                        </h6>
                    </div>
                    <div class="card-body">
                        <h6>Pertanyaan Umum:</h6>
                        <ul class="list-unstyled">
                            <li><strong>Q:</strong> Bagaimana cara mengunduh raport?</li>
                            <li><strong>A:</strong> Klik tombol <i class="fas fa-file-pdf text-danger"></i> untuk download PDF</li>
                            <br>
                            <li><strong>Q:</strong> Kapan raport diupdate?</li>
                            <li><strong>A:</strong> Raport diupdate setiap akhir semester</li>
                            <br>
                            <li><strong>Q:</strong> Siapa yang bisa dihubungi untuk pertanyaan?</li>
                            <li><strong>A:</strong> Hubungi guru kelas atau admin sekolah</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
    function showRaportDetail(raport) {
        const modalContent = document.getElementById('raportDetailContent');
        modalContent.innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nama Anak:</strong> ${raport.nama_siswa}</p>
                    <p><strong>NISN:</strong> ${raport.nisn}</p>
                    <p><strong>Kelompok Umur:</strong> ${raport.usia} Tahun</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Semester:</strong> ${raport.semester}</p>
                    <p><strong>Tahun Ajaran:</strong> ${raport.tahun_ajaran}</p>
                    <p><strong>Tanggal Update:</strong> ${raport.created_at}</p>
                </div>
            </div>
            <hr>
            <h6>Catatan Perkembangan:</h6>
            <p>${raport.catatan_perkembangan || 'Tidak ada catatan khusus.'}</p>
            <hr>
            <h6>Perkembangan Fisik:</h6>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Berat Badan:</strong> ${raport.berat_badan || '-'} kg</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Tinggi Badan:</strong> ${raport.tinggi_badan || '-'} cm</p>
                </div>
            </div>
            <hr>
            <h6>Ketidakhadiran:</h6>
            <div class="row">
                <div class="col-md-4">
                    <p><strong>Sakit:</strong> ${raport.sakit || 0} hari</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Izin:</strong> ${raport.izin || 0} hari</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Tanpa Keterangan:</strong> ${raport.tanpa_keterangan || 0} hari</p>
                </div>
            </div>
        `;
        
        const modal = new bootstrap.Modal(document.getElementById('raportDetailModal'));
        modal.show();
    }

    function printRaport() {
        window.print();
    }
    </script>
</body>
</html>