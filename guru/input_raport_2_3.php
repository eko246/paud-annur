<?php
// guru/input_raport_2_3.php (Bagian PHP Paling Atas)
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('guru');

$development_data = getDevelopmentData('2-3');

// Handle form submission
if ($_POST && isset($_POST['simpan_raport'])) {
    $siswa_id = $_POST['siswa_id'];
    $semester = $_POST['semester'];
    $tahun_ajaran = $_POST['tahun_ajaran'];
    
    // Ambil data raw dari POST
    $p = $_POST['perkembangan'] ?? [];
    
    // PERBAIKAN LOGIC: Mapping data agar membaca Titik (.) ATAU Underscore (_)
    // Karena PHP otomatis mengubah II.A menjadi II_A
    $perkembangan_db = [];
    
    // Bidang I (Biasanya tidak ada sub)
    $perkembangan_db['I'] = $p['I'] ?? [];
    
    // Bidang II (Fisik Motorik)
    $perkembangan_db['II'] = [
        'II.A' => $p['II.A'] ?? $p['II_A'] ?? [],
        'II.B' => $p['II.B'] ?? $p['II_B'] ?? [],
        'II.C' => $p['II.C'] ?? $p['II_C'] ?? [],
    ];
    
    // Bidang III (Kognitif)
    $perkembangan_db['III'] = [
        'III.A' => $p['III.A'] ?? $p['III_A'] ?? [],
        'III.B' => $p['III.B'] ?? $p['III_B'] ?? [],
        'III.C' => $p['III.C'] ?? $p['III_C'] ?? [],
    ];
    
    // Bidang IV (Bahasa)
    $perkembangan_db['IV'] = [
        'IV.A' => $p['IV.A'] ?? $p['IV_A'] ?? [],
        'IV.B' => $p['IV.B'] ?? $p['IV_B'] ?? [],
        // IV.C mungkin tidak ada di 2-3, tapi kita siapkan saja
        'IV.C' => $p['IV.C'] ?? $p['IV_C'] ?? [], 
    ];
    
    // Bidang V (Sosial Emosional)
    $perkembangan_db['V'] = [
        'V.A' => $p['V.A'] ?? $p['V_A'] ?? [],
        'V.B' => $p['V.B'] ?? $p['V_B'] ?? [],
        'V.C' => $p['V.C'] ?? $p['V_C'] ?? [],
    ];
    
// Bidang VI (Seni)
    $perkembangan_db['VI'] = [
        'VI.A' => $p['VI.A'] ?? $p['VI_A'] ?? [],
        'VI.B' => $p['VI.B'] ?? $p['VI_B'] ?? [],
        // --- TAMBAHKAN BARIS INI ---
        'VI.C' => $p['VI.C'] ?? $p['VI_C'] ?? [], 
    ];
    
    // Collect ekstrakurikuler
    $ekstrakurikuler = [];
    if (isset($_POST['ekstrakurikuler'])) {
        foreach ($_POST['ekstrakurikuler'] as $index => $ekstra) {
            if (!empty($ekstra['nama'])) {
                $ekstrakurikuler[] = [
                    'nama' => $ekstra['nama'],
                    'nilai' => $ekstra['nilai'],
                    'keterangan' => $ekstra['keterangan']
                ];
            }
        }
    }
    
    // Data Fisik
    $berat_badan = $_POST['berat_badan'];
    $tinggi_badan = $_POST['tinggi_badan'];
    $sakit = $_POST['sakit'];
    $izin = $_POST['izin'];
    $tanpa_keterangan = $_POST['tanpa_keterangan'];
    $catatan_perkembangan = $_POST['catatan_perkembangan'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO raport_2_3 (
            siswa_id, semester, tahun_ajaran, 
            perkembangan_nilai_agama_dan_moral, perkembangan_fisik_motorik, 
            perkembangan_kognitif, perkembangan_bahasa, 
            perkembangan_sosial_emosional, perkembangan_seni,
            ekstrakurikuler, berat_badan, tinggi_badan, 
            sakit, izin, tanpa_keterangan, catatan_perkembangan
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $siswa_id, $semester, $tahun_ajaran,
            json_encode($perkembangan_db['I']),
            json_encode($perkembangan_db['II']),
            json_encode($perkembangan_db['III']),
            json_encode($perkembangan_db['IV']),
            json_encode($perkembangan_db['V']),
            json_encode($perkembangan_db['VI']),
            json_encode($ekstrakurikuler),
            $berat_badan, $tinggi_badan,
            $sakit, $izin, $tanpa_keterangan,
            $catatan_perkembangan
        ]);
        
        setFlashMessage('Raport 2-3 tahun berhasil disimpan!', 'success');
        header('Location: view_raport.php');
        exit();
        
    } catch (PDOException $e) {
        setFlashMessage('Error: ' . $e->getMessage(), 'danger');
    }
}

// Get students for this age group
$siswa = getSiswaByKelompok($pdo, '2-3');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Raport 2-3 Tahun - PAUD AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .development-table {
            font-size: 0.85rem;
        }
        .development-table th {
            background-color: #f8f9fa;
            text-align: center;
            vertical-align: middle;
        }
        .development-table td {
            vertical-align: middle;
        }
        .checkbox-cell {
            text-align: center;
        }
        .form-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4">Input Raport 2-3 Tahun</h2>

        <?php showFlashMessage(); ?>

        <form method="post" id="raportForm">
            <!-- Identitas Sekolah & Peserta Didik -->
            <div class="form-section">
                <h4 class="text-center">LAPORAN PERKEMBANGAN PESERTA DIDIK</h4>
                <h5 class="text-center">PENDIDIKAN ANAK USIA DINI</h5>
                <h6 class="text-center">KOTA TANGERANG SELATAN</h6>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"><strong>Nama Peserta Didik</strong></label>
                            <select class="form-select" name="siswa_id" required onchange="updateNISN(this)">
                                <option value="">Pilih Siswa</option>
                                <?php foreach ($siswa as $s): ?>
                                <option value="<?= $s['id'] ?>" data-nisn="<?= $s['nisn'] ?>">
                                    <?= htmlspecialchars($s['nama']) ?> (NISN: <?= $s['nisn'] ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Nomor Induk / NISN</strong></label>
                            <input type="text" class="form-control" id="nisn_display" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"><strong>Semester</strong></label>
                            <select class="form-select" name="semester" required>
                                <option value="1">Semester 1</option>
                                <option value="2">Semester 2</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Tahun Ajaran</strong></label>
                            <input type="text" class="form-control" name="tahun_ajaran" required placeholder="Contoh: 2023/2024">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Perkembangan -->
            <div class="form-section">
                <h4 class="text-center mb-4">LINGKUP PERKEMBANGAN</h4>
                
                <?php foreach ($development_data as $kode_bidang => $bidang): ?>
                <div class="mb-4">
                    <h5 class="bg-primary text-white p-2"><?= $kode_bidang ?>. <?= $bidang['title'] ?></h5>
                    
                    <?php if (isset($bidang['sub'])): ?>
                        <?php foreach ($bidang['sub'] as $kode_sub => $sub): ?>
                        <h6 class="mt-3 bg-secondary text-white p-2"><?= $kode_sub ?>. <?= $sub['title'] ?></h6>
                        <div class="table-responsive">
                            <table class="table table-bordered development-table">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">NO</th>
                                        <th width="45%">LINGKUP PERKEMBANGAN</th>
                                        <th colspan="4">SEMESTER 1</th>
                                        <th colspan="4">SEMESTER 2</th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th>BB</th>
                                        <th>MB</th>
                                        <th>BSH</th>
                                        <th>BSB</th>
                                        <th>BB</th>
                                        <th>MB</th>
                                        <th>BSH</th>
                                        <th>BSB</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($sub['data'] as $no => $deskripsi): ?>
                                    <tr>
                                        <td class="text-center"><?= $no ?></td>
                                        <td class="text-start"><?= $deskripsi ?></td>
                                        
                                        <!-- Semester 1 Checkboxes -->
                                        <td class="checkbox-cell">
                                            <input type="checkbox" name="perkembangan[<?= $kode_sub ?>][<?= $no ?>][semester_1][BB]" 
                                                   onchange="handleCheckbox(this, '<?= $kode_sub ?>', '<?= $no ?>', 'semester_1')">
                                        </td>
                                        <td class="checkbox-cell">
                                            <input type="checkbox" name="perkembangan[<?= $kode_sub ?>][<?= $no ?>][semester_1][MB]" 
                                                   onchange="handleCheckbox(this, '<?= $kode_sub ?>', '<?= $no ?>', 'semester_1')">
                                        </td>
                                        <td class="checkbox-cell">
                                            <input type="checkbox" name="perkembangan[<?= $kode_sub ?>][<?= $no ?>][semester_1][BSH]" 
                                                   onchange="handleCheckbox(this, '<?= $kode_sub ?>', '<?= $no ?>', 'semester_1')">
                                        </td>
                                        <td class="checkbox-cell">
                                            <input type="checkbox" name="perkembangan[<?= $kode_sub ?>][<?= $no ?>][semester_1][BSB]" 
                                                   onchange="handleCheckbox(this, '<?= $kode_sub ?>', '<?= $no ?>', 'semester_1')">
                                        </td>
                                        
                                        <!-- Semester 2 Checkboxes -->
                                        <td class="checkbox-cell">
                                            <input type="checkbox" name="perkembangan[<?= $kode_sub ?>][<?= $no ?>][semester_2][BB]" 
                                                   onchange="handleCheckbox(this, '<?= $kode_sub ?>', '<?= $no ?>', 'semester_2')">
                                        </td>
                                        <td class="checkbox-cell">
                                            <input type="checkbox" name="perkembangan[<?= $kode_sub ?>][<?= $no ?>][semester_2][MB]" 
                                                   onchange="handleCheckbox(this, '<?= $kode_sub ?>', '<?= $no ?>', 'semester_2')">
                                        </td>
                                        <td class="checkbox-cell">
                                            <input type="checkbox" name="perkembangan[<?= $kode_sub ?>][<?= $no ?>][semester_2][BSH]" 
                                                   onchange="handleCheckbox(this, '<?= $kode_sub ?>', '<?= $no ?>', 'semester_2')">
                                        </td>
                                        <td class="checkbox-cell">
                                            <input type="checkbox" name="perkembangan[<?= $kode_sub ?>][<?= $no ?>][semester_2][BSB]" 
                                                   onchange="handleCheckbox(this, '<?= $kode_sub ?>', '<?= $no ?>', 'semester_2')">
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endforeach; ?>
                    
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th>
                                    <th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th>
                                    <th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th>BB</th>
                                    <th>MB</th>
                                    <th>BSH</th>
                                    <th>BSB</th>
                                    <th>BB</th>
                                    <th>MB</th>
                                    <th>BSH</th>
                                    <th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bidang['data'] as $no => $deskripsi): ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    
                                    <!-- Semester 1 Checkboxes -->
                                    <td class="checkbox-cell">
                                        <input type="checkbox" name="perkembangan[<?= $kode_bidang ?>][<?= $no ?>][semester_1][BB]" 
                                               onchange="handleCheckbox(this, '<?= $kode_bidang ?>', '<?= $no ?>', 'semester_1')">
                                    </td>
                                    <td class="checkbox-cell">
                                        <input type="checkbox" name="perkembangan[<?= $kode_bidang ?>][<?= $no ?>][semester_1][MB]" 
                                               onchange="handleCheckbox(this, '<?= $kode_bidang ?>', '<?= $no ?>', 'semester_1')">
                                    </td>
                                    <td class="checkbox-cell">
                                        <input type="checkbox" name="perkembangan[<?= $kode_bidang ?>][<?= $no ?>][semester_1][BSH]" 
                                               onchange="handleCheckbox(this, '<?= $kode_bidang ?>', '<?= $no ?>', 'semester_1')">
                                    </td>
                                    <td class="checkbox-cell">
                                        <input type="checkbox" name="perkembangan[<?= $kode_bidang ?>][<?= $no ?>][semester_1][BSB]" 
                                               onchange="handleCheckbox(this, '<?= $kode_bidang ?>', '<?= $no ?>', 'semester_1')">
                                    </td>
                                    
                                    <!-- Semester 2 Checkboxes -->
                                    <td class="checkbox-cell">
                                        <input type="checkbox" name="perkembangan[<?= $kode_bidang ?>][<?= $no ?>][semester_2][BB]" 
                                               onchange="handleCheckbox(this, '<?= $kode_bidang ?>', '<?= $no ?>', 'semester_2')">
                                    </td>
                                    <td class="checkbox-cell">
                                        <input type="checkbox" name="perkembangan[<?= $kode_bidang ?>][<?= $no ?>][semester_2][MB]" 
                                               onchange="handleCheckbox(this, '<?= $kode_bidang ?>', '<?= $no ?>', 'semester_2')">
                                    </td>
                                    <td class="checkbox-cell">
                                        <input type="checkbox" name="perkembangan[<?= $kode_bidang ?>][<?= $no ?>][semester_2][BSH]" 
                                               onchange="handleCheckbox(this, '<?= $kode_bidang ?>', '<?= $no ?>', 'semester_2')">
                                    </td>
                                    <td class="checkbox-cell">
                                        <input type="checkbox" name="perkembangan[<?= $kode_bidang ?>][<?= $no ?>][semester_2][BSB]" 
                                               onchange="handleCheckbox(this, '<?= $kode_bidang ?>', '<?= $no ?>', 'semester_2')">
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Ekstrakurikuler -->
            <div class="form-section">
                <h4>EKSTRAKURIKULER</h4>
                <div class="table-responsive">
                    <table class="table table-bordered" id="ekstrakurikulerTable">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">NO</th>
                                <th width="35%">EKSTRAKURIKULER</th>
                                <th width="20%">NILAI</th>
                                <th width="30%">KETERANGAN</th>
                                <th width="10%">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td><input type="text" name="ekstrakurikuler[0][nama]" class="form-control form-control-sm" placeholder="Nama kegiatan"></td>
                                <td><input type="text" name="ekstrakurikuler[0][nilai]" class="form-control form-control-sm" placeholder="Nilai"></td>
                                <td><input type="text" name="ekstrakurikuler[0][keterangan]" class="form-control form-control-sm" placeholder="Keterangan"></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" onclick="addRow()">
                    <i class="fas fa-plus"></i> Tambah Baris
                </button>
            </div>

            <!-- Perkembangan Fisik & Ketidakhadiran -->
            <div class="form-section">
                <div class="row">
                    <div class="col-md-6">
                        <h5>PERKEMBANGAN FISIK</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Berat Badan (kg)</label>
                                    <input type="number" step="0.1" class="form-control" name="berat_badan" placeholder="0.0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tinggi Badan (cm)</label>
                                    <input type="number" step="0.1" class="form-control" name="tinggi_badan" placeholder="0.0">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>KETIDAKHADIRAN</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Sakit</label>
                                    <input type="number" class="form-control" name="sakit" placeholder="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Izin</label>
                                    <input type="number" class="form-control" name="izin" placeholder="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Tanpa Keterangan</label>
                                    <input type="number" class="form-control" name="tanpa_keterangan" placeholder="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Catatan Perkembangan -->
            <div class="form-section">
                <h5>CATATAN PERKEMBANGAN</h5>
                <textarea class="form-control" name="catatan_perkembangan" rows="5" placeholder="Tuliskan catatan perkembangan siswa..."></textarea>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="simpan_raport" class="btn btn-success btn-lg">
                    <i class="fas fa-save"></i> Simpan Raport
                </button>
                <a href="input_raport.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>

    <?php include '../includes/footer.php'; ?>
    
    <script>
        // Update NISN when student is selected
        function updateNISN(select) {
            const selectedOption = select.options[select.selectedIndex];
            const nisn = selectedOption.getAttribute('data-nisn');
            document.getElementById('nisn_display').value = nisn || '';
        }

        // Handle checkbox selection - only one per row per semester
        function handleCheckbox(checkbox, bidang, no, semester) {
            if (checkbox.checked) {
                // Uncheck other checkboxes in the same row and semester
                const checkboxes = document.querySelectorAll(
                    `input[name^="perkembangan[${bidang}][${no}][${semester}]"]`
                );
                checkboxes.forEach(cb => {
                    if (cb !== checkbox) {
                        cb.checked = false;
                    }
                });
            }
        }

        // Dynamic rows for ekstrakurikuler
        let rowCount = 1;
        function addRow() {
            const table = document.getElementById('ekstrakurikulerTable').getElementsByTagName('tbody')[0];
            const newRow = table.insertRow();
            rowCount++;
            newRow.innerHTML = `
                <td>${rowCount}</td>
                <td><input type="text" name="ekstrakurikuler[${rowCount}][nama]" class="form-control form-control-sm" placeholder="Nama kegiatan"></td>
                <td><input type="text" name="ekstrakurikuler[${rowCount}][nilai]" class="form-control form-control-sm" placeholder="Nilai"></td>
                <td><input type="text" name="ekstrakurikuler[${rowCount}][keterangan]" class="form-control form-control-sm" placeholder="Keterangan"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;
        }

        function removeRow(button) {
            const row = button.closest('tr');
            if (document.getElementById('ekstrakurikulerTable').getElementsByTagName('tbody')[0].rows.length > 1) {
                row.remove();
                // Update row numbers
                const rows = document.getElementById('ekstrakurikulerTable').getElementsByTagName('tbody')[0].rows;
                for (let i = 0; i < rows.length; i++) {
                    rows[i].cells[0].innerText = i + 1;
                }
                rowCount = rows.length;
            }
        }

        // Form validation
        document.getElementById('raportForm').addEventListener('submit', function(e) {
            const siswaSelect = document.querySelector('select[name="siswa_id"]');
            const tahunAjaran = document.querySelector('input[name="tahun_ajaran"]');
            
            if (!siswaSelect.value) {
                e.preventDefault();
                alert('Pilih siswa terlebih dahulu!');
                siswaSelect.focus();
                return;
            }
            
            if (!tahunAjaran.value) {
                e.preventDefault();
                alert('Isi tahun ajaran terlebih dahulu!');
                tahunAjaran.focus();
                return;
            }
        });
    </script>
</body>
</html>