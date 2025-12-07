<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('kepsek');

// Get all raports for principal view
$raports = [];
$tables = ['raport_2_3', 'raport_3_4', 'raport_4_5', 'raport_5_6'];

// Filter parameters
$kelompok_umur = $_GET['kelompok_umur'] ?? '';
$semester = $_GET['semester'] ?? '';
$tahun_ajaran = $_GET['tahun_ajaran'] ?? '';

foreach ($tables as $table) {
    $sql = "SELECT r.*, s.nama as nama_siswa, s.kelompok_umur, s.nisn, s.nama_ortu
            FROM $table r 
            JOIN siswa s ON r.siswa_id = s.id 
            WHERE 1=1";
    
    $params = [];
    
    if ($kelompok_umur) {
        $sql .= " AND s.kelompok_umur = ?";
        $params[] = $kelompok_umur;
    }
    
    if ($semester) {
        $sql .= " AND r.semester = ?";
        $params[] = $semester;
    }
    
    if ($tahun_ajaran) {
        $sql .= " AND r.tahun_ajaran = ?";
        $params[] = $tahun_ajaran;
    }
    
    $sql .= " ORDER BY s.nama, r.tahun_ajaran DESC, r.semester DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $table_raports = $stmt->fetchAll();
    
    foreach ($table_raports as $raport) {
        $raport['usia'] = str_replace('_', '-', substr($table, 7));
        $raports[] = $raport;
    }
}

// Get unique years for filter
$tahun_ajaran_list = $pdo->query("SELECT DISTINCT tahun_ajaran FROM raport_2_3 
                                  UNION 
                                  SELECT DISTINCT tahun_ajaran FROM raport_3_4
                                  UNION 
                                  SELECT DISTINCT tahun_ajaran FROM raport_4_5
                                  UNION 
                                  SELECT DISTINCT tahun_ajaran FROM raport_5_6
                                  ORDER BY tahun_ajaran DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Reports - PAUD AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4">Laporan Raport Siswa</h2>
        <p class="text-center text-muted">Monitor dan review semua raport siswa PAUD AN-NUR</p>

        <!-- Filter Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-filter"></i> Filter Laporan
                </h5>
            </div>
            <div class="card-body">
                <form method="get" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Kelompok Umur</label>
                        <select class="form-select" name="kelompok_umur">
                            <option value="">Semua Kelompok</option>
                            <option value="2-3" <?= $kelompok_umur == '2-3' ? 'selected' : '' ?>>2-3 Tahun</option>
                            <option value="3-4" <?= $kelompok_umur == '3-4' ? 'selected' : '' ?>>3-4 Tahun</option>
                            <option value="4-5" <?= $kelompok_umur == '4-5' ? 'selected' : '' ?>>4-5 Tahun</option>
                            <option value="5-6" <?= $kelompok_umur == '5-6' ? 'selected' : '' ?>>5-6 Tahun</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Semester</label>
                        <select class="form-select" name="semester">
                            <option value="">Semua Semester</option>
                            <option value="1" <?= $semester == '1' ? 'selected' : '' ?>>Semester 1</option>
                            <option value="2" <?= $semester == '2' ? 'selected' : '' ?>>Semester 2</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tahun Ajaran</label>
                        <select class="form-select" name="tahun_ajaran">
                            <option value="">Semua Tahun</option>
                            <?php foreach ($tahun_ajaran_list as $tahun): ?>
                            <option value="<?= $tahun['tahun_ajaran'] ?>" <?= $tahun_ajaran == $tahun['tahun_ajaran'] ? 'selected' : '' ?>>
                                <?= $tahun['tahun_ajaran'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="view_reports.php" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Reports Summary -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-file-alt fa-2x text-primary"></i>
                    <h4 class="mt-2"><?= count($raports) ?></h4>
                    <p class="text-muted">Total Raport</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-user-graduate fa-2x text-success"></i>
                    <h4 class="mt-2"><?= count(array_unique(array_column($raports, 'siswa_id'))) ?></h4>
                    <p class="text-muted">Siswa Terdata</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-calendar-alt fa-2x text-warning"></i>
                    <h4 class="mt-2"><?= count(array_unique(array_column($raports, 'tahun_ajaran'))) ?></h4>
                    <p class="text-muted">Tahun Ajaran</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-chart-line fa-2x text-info"></i>
                    <h4 class="mt-2"><?= count($tables) ?></h4>
                    <p class="text-muted">Kelompok Usia</p>
                </div>
            </div>
        </div>

        <!-- Reports Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list"></i> Daftar Raport
                </h5>
                <div>
                    <button class="btn btn-success btn-sm" onclick="exportToExcel()">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </button>
                </div>
            </div>
            <div class="card-body">
                <?php if (empty($raports)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle fa-2x mb-3"></i>
                        <h4>Tidak Ada Data Raport</h4>
                        <p>Tidak ditemukan raport dengan filter yang dipilih.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped" id="reportsTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Siswa</th>
                                    <th>NISN</th>
                                    <th>Orang Tua</th>
                                    <th>Kelompok</th>
                                    <th>Semester</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Tanggal Input</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($raports as $index => $raport): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($raport['nama_siswa']) ?></strong>
                                    </td>
                                    <td><?= htmlspecialchars($raport['nisn']) ?></td>
                                    <td><?= htmlspecialchars($raport['nama_ortu']) ?></td>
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
                                        <div class="btn-group">
                                            <a href="../reports/generate_pdf.php?id=<?= $raport['id'] ?>&usia=<?= $raport['usia'] ?>" 
                                               class="btn btn-danger btn-sm" target="_blank" title="Download PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <button type="button" class="btn btn-info btn-sm" 
                                                    onclick="showRaportSummary(<?= htmlspecialchars(json_encode($raport)) ?>)" 
                                                    title="Ringkasan">
                                                <i class="fas fa-chart-bar"></i>
                                            </button>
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

        <!-- Raport Summary Modal -->
        <div class="modal fade" id="raportSummaryModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Ringkasan Raport</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="raportSummaryContent">
                        <!-- Content will be loaded by JavaScript -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
    function showRaportSummary(raport) {
        const modalContent = document.getElementById('raportSummaryContent');
        modalContent.innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nama Siswa:</strong> ${raport.nama_siswa}</p>
                    <p><strong>NISN:</strong> ${raport.nisn}</p>
                    <p><strong>Orang Tua:</strong> ${raport.nama_ortu}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Kelompok Umur:</strong> ${raport.usia} Tahun</p>
                    <p><strong>Semester:</strong> ${raport.semester}</p>
                    <p><strong>Tahun Ajaran:</strong> ${raport.tahun_ajaran}</p>
                </div>
            </div>
            <hr>
            <h6>Statistik Raport:</h6>
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="stats-card">
                        <h4>${raport.berat_badan || '-'}</h4>
                        <p class="text-muted">Berat Badan (kg)</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <h4>${raport.tinggi_badan || '-'}</h4>
                        <p class="text-muted">Tinggi Badan (cm)</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <h4>${raport.sakit || 0}</h4>
                        <p class="text-muted">Hari Sakit</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <h4>${raport.izin || 0}</h4>
                        <p class="text-muted">Hari Izin</p>
                    </div>
                </div>
            </div>
            <hr>
            <h6>Catatan Perkembangan:</h6>
            <p>${raport.catatan_perkembangan || 'Tidak ada catatan perkembangan.'}</p>
        `;
        
        const modal = new bootstrap.Modal(document.getElementById('raportSummaryModal'));
        modal.show();
    }

    function exportToExcel() {
        // Simple table export (in real implementation, use a library like SheetJS)
        const table = document.getElementById('reportsTable');
        const rows = table.querySelectorAll('tr');
        let csv = [];
        
        for (let i = 0; i < rows.length; i++) {
            const row = [], cols = rows[i].querySelectorAll('td, th');
            
            for (let j = 0; j < cols.length; j++) {
                let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, '').replace(/(\s\s)/gm, ' ');
                data = data.replace(/"/g, '""');
                row.push('"' + data + '"');
            }
            
            csv.push(row.join(','));
        }
        
        // Download CSV file
        const csvString = csv.join('\n');
        const blob = new Blob([csvString], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        
        a.setAttribute('hidden', '');
        a.setAttribute('href', url);
        a.setAttribute('download', 'laporan_raport_paud_an_nur.csv');
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        
        alert('Data berhasil diexport!');
    }
    </script>
</body>
</html>