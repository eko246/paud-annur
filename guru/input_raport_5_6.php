<?php
// guru/input_raport_5_6.php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('guru');

// 1. CEK APAKAH INI MODE EDIT ATAU BARU
$id_edit = $_GET['id'] ?? null;
$data_edit = [];

// Jika ada ID, ambil data dari database untuk ditampilkan
if ($id_edit) {
    $stmt = $pdo->prepare("SELECT * FROM raport_5_6 WHERE id = ?");
    $stmt->execute([$id_edit]);
    $data_edit = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$data_edit) {
        setFlashMessage('Data raport tidak ditemukan!', 'danger');
        header('Location: view_raport.php');
        exit();
    }

    // Decode JSON agar bisa dibaca checkbox
    $data_edit['perkembangan_I'] = json_decode($data_edit['perkembangan_nilai_agama_dan_moral'], true) ?? [];
    $data_edit['perkembangan_II'] = json_decode($data_edit['perkembangan_fisik_motorik'], true) ?? [];
    $data_edit['perkembangan_III'] = json_decode($data_edit['perkembangan_kognitif'], true) ?? [];
    $data_edit['perkembangan_IV'] = json_decode($data_edit['perkembangan_bahasa'], true) ?? [];
    $data_edit['perkembangan_V'] = json_decode($data_edit['perkembangan_sosial_emosional'], true) ?? [];
    $data_edit['perkembangan_VI'] = json_decode($data_edit['perkembangan_seni'], true) ?? [];
    $data_edit['ekstrakurikuler'] = json_decode($data_edit['ekstrakurikuler'], true) ?? [];
}

// 2. PROSES PENYIMPANAN (INSERT ATAU UPDATE)
if ($_POST && isset($_POST['simpan_raport'])) {
    $siswa_id = $_POST['siswa_id'];
    $semester = $_POST['semester'];
    $tahun_ajaran = $_POST['tahun_ajaran'];
    $perkembangan_data = $_POST['perkembangan'] ?? [];
    
    // Mapping Data (Sama seperti sebelumnya)
    $perkembangan_db = [];
    $perkembangan_db['I'] = $perkembangan_data['I'] ?? [];
    
    $perkembangan_db['II'] = [
        'II.A' => $perkembangan_data['II.A'] ?? $perkembangan_data['II_A'] ?? [],
        'II.B' => $perkembangan_data['II.B'] ?? $perkembangan_data['II_B'] ?? [],
        'II.C' => $perkembangan_data['II.C'] ?? $perkembangan_data['II_C'] ?? [],
    ];
    $perkembangan_db['III'] = [
        'III.A' => $perkembangan_data['III.A'] ?? $perkembangan_data['III_A'] ?? [],
        'III.B' => $perkembangan_data['III.B'] ?? $perkembangan_data['III_B'] ?? [],
        'III.C' => $perkembangan_data['III.C'] ?? $perkembangan_data['III_C'] ?? [],
    ];
    $perkembangan_db['IV'] = [
        'IV.A' => $perkembangan_data['IV.A'] ?? $perkembangan_data['IV_A'] ?? [],
        'IV.B' => $perkembangan_data['IV.B'] ?? $perkembangan_data['IV_B'] ?? [],
        'IV.C' => $perkembangan_data['IV.C'] ?? $perkembangan_data['IV_C'] ?? [],
    ];
    $perkembangan_db['V'] = [
        'V.A' => $perkembangan_data['V.A'] ?? $perkembangan_data['V_A'] ?? [],
        'V.B' => $perkembangan_data['V.B'] ?? $perkembangan_data['V_B'] ?? [],
        'V.C' => $perkembangan_data['V.C'] ?? $perkembangan_data['V_C'] ?? [],
    ];
    $perkembangan_db['VI'] = [
        'VI.A' => $perkembangan_data['VI.A'] ?? $perkembangan_data['VI_A'] ?? [],
        'VI.B' => $perkembangan_data['VI.B'] ?? $perkembangan_data['VI_B'] ?? [],
    ];

    $ekstrakurikuler = [];
    if (isset($_POST['ekstrakurikuler'])) {
        foreach ($_POST['ekstrakurikuler'] as $ekstra) {
            if (!empty($ekstra['nama'])) {
                $ekstrakurikuler[] = [
                    'nama' => $ekstra['nama'],
                    'nilai' => $ekstra['nilai'],
                    'keterangan' => $ekstra['keterangan']
                ];
            }
        }
    }
    
    $berat_badan = $_POST['berat_badan'];
    $tinggi_badan = $_POST['tinggi_badan'];
    $sakit = $_POST['sakit'];
    $izin = $_POST['izin'];
    $tanpa_keterangan = $_POST['tanpa_keterangan'];
    $catatan_perkembangan = $_POST['catatan_perkembangan'];
    
    try {
        if ($id_edit) {
            // --- LOGIKA UPDATE ---
            $stmt = $pdo->prepare("UPDATE raport_5_6 SET 
                siswa_id=?, semester=?, tahun_ajaran=?, 
                perkembangan_nilai_agama_dan_moral=?, perkembangan_fisik_motorik=?, 
                perkembangan_kognitif=?, perkembangan_bahasa=?, 
                perkembangan_sosial_emosional=?, perkembangan_seni=?,
                ekstrakurikuler=?, berat_badan=?, tinggi_badan=?, 
                sakit=?, izin=?, tanpa_keterangan=?, catatan_perkembangan=?
                WHERE id=?");
            
            $stmt->execute([
                $siswa_id, $semester, $tahun_ajaran,
                json_encode($perkembangan_db['I']), json_encode($perkembangan_db['II']),
                json_encode($perkembangan_db['III']), json_encode($perkembangan_db['IV']),
                json_encode($perkembangan_db['V']), json_encode($perkembangan_db['VI']),
                json_encode($ekstrakurikuler),
                $berat_badan, $tinggi_badan,
                $sakit, $izin, $tanpa_keterangan, $catatan_perkembangan,
                $id_edit // Parameter ID untuk WHERE
            ]);
            $pesan = 'Raport berhasil diperbarui!';
        } else {
            // --- LOGIKA INSERT (BARU) ---
            $stmt = $pdo->prepare("INSERT INTO raport_5_6 (
                siswa_id, semester, tahun_ajaran, 
                perkembangan_nilai_agama_dan_moral, perkembangan_fisik_motorik, 
                perkembangan_kognitif, perkembangan_bahasa, 
                perkembangan_sosial_emosional, perkembangan_seni,
                ekstrakurikuler, berat_badan, tinggi_badan, 
                sakit, izin, tanpa_keterangan, catatan_perkembangan
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $siswa_id, $semester, $tahun_ajaran,
                json_encode($perkembangan_db['I']), json_encode($perkembangan_db['II']),
                json_encode($perkembangan_db['III']), json_encode($perkembangan_db['IV']),
                json_encode($perkembangan_db['V']), json_encode($perkembangan_db['VI']),
                json_encode($ekstrakurikuler),
                $berat_badan, $tinggi_badan,
                $sakit, $izin, $tanpa_keterangan, $catatan_perkembangan
            ]);
            $pesan = 'Raport berhasil disimpan!';
        }
        
        setFlashMessage($pesan, 'success');
        header('Location: view_raport.php');
        exit();
        
    } catch (PDOException $e) {
        setFlashMessage('Error: ' . $e->getMessage(), 'danger');
    }
}

$siswa = getSiswaByKelompok($pdo, '5-6');

// HELPER FUNCTION SEDERHANA UNTUK CEK CHECKBOX (PENTING!)
function isChecked($data, $bidang, $sub, $no, $sem, $val) {
    // Navigasi array JSON yang sudah di-decode
    // Contoh struktur: $data['perkembangan_I'][1]['semester_1']['BB']
    
    // Cek Bidang I (Tanpa Sub)
    if ($sub == '') {
        return isset($data['perkembangan_' . $bidang][$no][$sem][$val]) ? 'checked' : '';
    } 
    // Cek Bidang Lain (Dengan Sub, misal II.A)
    else {
        // Handle II.A vs II_A
        $subKey = str_replace('_', '.', $sub); // Pastikan pakai titik
        return isset($data['perkembangan_' . $bidang][$subKey][$no][$sem][$val]) ? 'checked' : '';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Raport 5-6 Tahun - PAUD AN-NUR</title>
    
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
        <h2 class="text-center mb-4">Input Raport 5-6 Tahun</h2>

        <?php showFlashMessage(); ?>

        <form method="post" id="raportForm">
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

            <div class="form-section">
                <h4 class="text-center mb-4">LINGKUP PERKEMBANGAN</h4>
                
                <div class="mb-4">
                    <h5 class="bg-primary text-white p-2">I. PERKEMBANGAN NILAI AGAMA DAN MORAL</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr>
                                    <th></th><th></th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // PERBAIKAN: Menambahkan koma di akhir setiap baris
                                $items_I = [
                                    1 => "Mengenal agama yang dianut, penolong, sopan, hormat, sportif, dsb 6. Menghormati (toleransi) agama orang lain",
                                    2 => "Mengerjakan ibadah",
                                    3 => "Berprilaku jujur",
                                    4 => "Menjaga kebersihan diri dan lingkungan",
                                    5 => "Mengetahui hari besar agama",
                                    6 => "Menghormati (toleransi) agama orang lain",
                                ];
                                foreach ($items_I as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[I][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'I', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[I][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'I', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[I][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'I', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[I][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'I', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[I][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'I', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[I][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'I', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[I][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'I', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[I][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'I', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="bg-primary text-white p-2">II. PERKEMBANGAN FISIK MOTORIK</h5>
                    
                    <h6 class="mt-3 bg-secondary text-white p-2">II.A. MOTORIK KASAR</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IIA = [
                                    1 => "Melakukan gerakan tubuh secara terkoordinasi untuk melatih kelenturan, keseimbangan, dan kelincahan",
                                    2 => "Melakukan koordinasi gerakan mata-kaki-tangan-kepala dalam menirukan tarian atau senam",
                                    3 => "Melakukan permainan fisik dengan aturan",
                                    4 => "Terampil menggunakan tangan kanan dan kiri",
                                    5 => "Melakukan kegiatan kebersihan diri",
                                ];
                                foreach ($items_IIA as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.A][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'II.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.A][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'II.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.A][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'II.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.A][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'II.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.A][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'II.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.A][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'II.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.A][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'II.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.A][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'II.A', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <h6 class="mt-3 bg-secondary text-white p-2">II.B. MOTORIK HALUS</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IIB = [
                                    1 => "Menggambar sesuai gagasannya berbagai media dan kegiatan",
                                    2 => "Meniru bentuk",
                                    3 => "Melakukan eksplorasi dengan",
                                    4 => "Menggunakan alat tulis dan alat makan dengan benar",
                                    5 => "Menggunting sesuai dengan pola",
                                    6 => "Menempel gambar dengan tepat",
                                    7 => "Mengekspresikan diri melalui gerakan menggambar secara rinci",
                                ];
                                foreach ($items_IIB as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.B][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'II.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.B][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'II.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.B][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'II.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.B][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'II.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.B][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'II.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.B][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'II.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.B][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'II.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.B][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'II.B', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <h6 class="mt-3 bg-secondary text-white p-2">II.C. KESEHATAN DAN PERILAKU KESELAMATAN</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IIC = [
                                    1 => "Berat badan sesuai tingkat usia",
                                    2 => "Tinggi badan sesuai tingkat usia",
                                    3 => "Berat badan sesuai dengan standar tinggi badan",
                                    4 => "Lingkar kepala sesuai tingkat usia",
                                    5 => "Menutup hidung dan mulut (misal, ketika batuk dan bersin)",
                                    6 => "Membersihkan, dan membereskan tempat bermain",
                                    7 => "Mengetahui situasi yang membahayakan diri",
                                    8 => "Memahami tata cara menyebrang",
                                    9 => "Mengenal kebiasaan buruk bagi kesehatan (rokok, minuman keras)",
                                ];
                                foreach ($items_IIC as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.C][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'II.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.C][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'II.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.C][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'II.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.C][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'II.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.C][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'II.C', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.C][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'II.C', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.C][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'II.C', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[II.C][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'II.C', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="bg-primary text-white p-2">III. PERKEMBANGAN KOGNITIF</h5>
                    
                    <h6 class="mt-3 bg-secondary text-white p-2">III.A. BELAJAR DAN PEMECAHAN MASALAH</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IIIA = [
                                    1 => "Menunjukkan aktivitas yang bersifat eksploratif dan menyelidik (seperti: apa yang terjadi ketika air ditumpahkan)",
                                    2 => "Memecahkan masalah sederhana dalam kehidupan sehari-hari dengan cara yang fleksibel dan diterima sosial",
                                    3 => "Menerapkan pengetahuan atau pengalaman dalam konteks yang baru",
                                    4 => "Menunjukkan sikap kreatif dalam menyelesaikan masalah (ide, gagasan di luar kebiasaan)",
                                ];
                                foreach ($items_IIIA as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.A][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'III.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.A][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'III.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.A][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'III.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.A][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'III.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.A][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'III.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.A][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'III.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.A][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'III.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.A][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'III.A', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <h6 class="mt-3 bg-secondary text-white p-2">III.B. BERFIKIR LOGIS</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IIIB = [
                                    1 => "Mengenal perbedaan berdasarkan ukuran: “lebih dari”; “kurang dari”; dan “paling/ter”",
                                    2 => "Menunjukkan inisiatif dalam memilih tema permainan (seperti: “ayo kita bermain pura-pura seperti burung”)",
                                    3 => "Menyusun perencanaan kegiatan yang akan dilakukan",
                                    4 => "Mengenal sebab-akibat tentang lingkungannya (angin bertiup menyebabkan daun bergerak, air dapat menyebabkan sesuatu menjadi basah)",
                                    5 => "Mengklasifikasikan benda berdasarkan warna, bentuk, dan ukuran (3 variasi)",
                                    6 => "Mengklasifikasikan benda yang lebih banyak ke dalam kelompok yang sama atau kelompok yang sejenis, atau kelompok berpasangan yang lebih dari 2 variasi",
                                    7 => "Mengenal pola ABCD-ABCD",
                                    8 => "Mengurutkan benda berdasarkan ukuran dari paling kecil ke paling besar atau sebaliknya",
                                ];
                                foreach ($items_IIIB as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.B][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'III.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.B][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'III.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.B][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'III.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.B][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'III.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.B][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'III.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.B][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'III.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.B][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'III.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.B][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'III.B', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <h6 class="mt-3 bg-secondary text-white p-2">III.C. BERFIKIR SIMBOLIK</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IIIC = [
                                    1 => "Menyebutkan lambang bilangan 1-10",
                                    2 => "Menggunakan lambang bilangan untuk menghitung",
                                    3 => "Mencocokkan bilangan dengan lambang bilangan",
                                    4 => "Mengenal berbagai macam lambang huruf vokal dan konsonan",
                                    5 => "Merepresentasikan berbagai macam benda dalam bentuk gambar atau tulisan (ada benda pensil yang diikuti tulisan dan gambar pensil)",
                                ];
                                foreach ($items_IIIC as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.C][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'III.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.C][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'III.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.C][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'III.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.C][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'III.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.C][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'III.C', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.C][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'III.C', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.C][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'III.C', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[III.C][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'III.C', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="bg-primary text-white p-2">IV. PERKEMBANGAN BAHASA</h5>
                    
                    <h6 class="mt-3 bg-secondary text-white p-2">IV.A. MEMAHAMI BAHASA</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IVA = [
                                    1 => "Mengerti beberapa perintah secara bersamaan",
                                    2 => "Mengulang kalimat yang lebih kompleks",
                                    3 => "Memahami aturan dalam suatu permainan",
                                    4 => "Senang dan menghargai bacaan",
                                ];
                                foreach ($items_IVA as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.A][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'IV.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.A][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'IV.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.A][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'IV.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.A][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'IV.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.A][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'IV.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.A][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'IV.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.A][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'IV.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.A][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'IV.A', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <h6 class="mt-3 bg-secondary text-white p-2">IV.B. MENGUNGKAPKAN BAHASA</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IVB = [
                                    1 => "Menjawab pertanyaan yang lebih kompleks",
                                    2 => "Menyebutkan kelompok gambar yang memiliki bunyi yang sama",
                                    3 => "Berkomunikasi secara lisan, memiliki perbendaharaan kata, serta mengenal simbol-simbol untuk persiapan membaca, menulis dan berhitung",
                                    4 => "Menyusun kalimat sederhana dalam struktur lengkap (pokok kalimat-predikat-keterangan)",
                                    5 => "Memiliki lebih banyak kata-kata untuk mengekspresikan ide pada orang lain",
                                    6 => "Melanjutkan sebagian cerita/dongeng yang telah diperdengarkan",
                                    7 => "Menunjukkan pemahaman konsep-konsep dalam buku cerita",
                                ];
                                foreach ($items_IVB as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.B][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'IV.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.B][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'IV.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.B][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'IV.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.B][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'IV.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.B][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'IV.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.B][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'IV.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.B][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'IV.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.B][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'IV.B', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <h6 class="mt-3 bg-secondary text-white p-2">IV.C. KEAKSARAAN</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IVC = [
                                    1 => "Menyebutkan simbol-simbol huruf yang dikenal",
                                    2 => "Mengenal suara huruf awal dari nama benda-benda yang ada di sekitarnya",
                                    3 => "Menyebutkan kelompok gambar yang memiliki bunyi/huruf awal yang sama",
                                    4 => "Memahami hubungan antara bunyi dan bentuk huruf",
                                    5 => "Membaca nama sendiri",
                                    6 => "Menuliskan nama sendiri",
                                    7 => "Memahami arti kata dalam cerita",
                                ];
                                foreach ($items_IVC as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.C][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'IV.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.C][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'IV.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.C][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'IV.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.C][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'IV.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.C][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'IV.C', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.C][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'IV.C', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.C][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'IV.C', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[IV.C][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'IV.C', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="bg-primary text-white p-2">V. PERKEMBANGAN SOSIAL EMOSIONAL</h5>
                    
                    <h6 class="mt-3 bg-secondary text-white p-2">V.A. KESADARAN DIRI</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_VA = [
                                    1 => "Memperlihatkan kemampuan diri untuk menyesuaikan dengan situasi",
                                    2 => "Memperlihatkan kehati-hatian kepada orang yang belum dikenal (menumbuhkan kepercayaan pada orang dewasa yang tepat)",
                                    3 => "Mengenal perasaan sendiri dan mengelolanya secara wajar (mengendalikan diri secara wajar)",
                                ];
                                foreach ($items_VA as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.A][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'V.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.A][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'V.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.A][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'V.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.A][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'V.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.A][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'V.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.A][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'V.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.A][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'V.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.A][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'V.A', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <h6 class="mt-3 bg-secondary text-white p-2">V.B. RASA TANGGUNG JAWAB UNTUK DIRI SENDIRI DAN ORANG LAIN</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_VB = [
                                    1 => "Tahu akan haknya",
                                    2 => "Mentaati aturan kelas (kegiatan, aturan)",
                                    3 => "Mengatur diri sendiri",
                                    4 => "Bertanggung jawab atas perilakunya untuk kebaikan diri sendiri",
                                ];
                                foreach ($items_VB as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.B][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'V.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.B][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'V.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.B][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'V.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.B][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'V.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.B][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'V.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.B][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'V.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.B][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'V.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.B][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'V.B', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <h6 class="mt-3 bg-secondary text-white p-2">V.C. PERILAKU PROSOSIAL</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_VC = [
                                    1 => "Bermain dengan teman sebaya",
                                    2 => "Mengetahui perasaan temannya dan merespon secara wajar",
                                    3 => "Berbagi dengan orang lain",
                                    4 => "Menghargai hak/pendapat/karya orang lain",
                                    5 => "Menggunakan cara yang diterima secara sosial dalam menyelesaikan masalah (menggunakan pikiran untuk menyelesaikan masalah)",
                                    6 => "Bersikap kooperatif dengan teman",
                                    7 => "Menunjukkan sikap toleran",
                                    8 => "Mengekspresikan emosi yang sesuai dengan kondisi yang ada (senang-sedih-antusias dsb)",
                                    9 => "Mengenal tata krama dan sopan santun sesuai dengan nilai sosial budaya setempat",
                                ];
                                foreach ($items_VC as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.C][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'V.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.C][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'V.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.C][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'V.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.C][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'V.C', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.C][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'V.C', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.C][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'V.C', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.C][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'V.C', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[V.C][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'V.C', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="bg-primary text-white p-2">VI. PERKEMBANGAN SENI</h5>
                    
                    <h6 class="mt-3 bg-secondary text-white p-2">VI.A. ANAK MAMPU MENIKMATI BERBAGAI ALUNAN LAGU ATAU SUARA</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_VIA = [
                                    1 => "Anak bersenandung atau bernyanyi sambil mengerjakan sesuatu",
                                    2 => "Memainkan alat musik/instrumen/benda bersama teman",
                                ];
                                foreach ($items_VIA as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.A][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'VI.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.A][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'VI.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.A][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'VI.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.A][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'VI.A', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.A][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'VI.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.A][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'VI.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.A][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'VI.A', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.A][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'VI.A', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <h6 class="mt-3 bg-secondary text-white p-2">VI.B. TERTARIK DENGAN KEGIATAN SENI</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered development-table">
                             <thead class="table-light">
                                <tr>
                                    <th width="5%">NO</th><th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th><th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr><th></th><th></th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th><th>BB</th><th>MB</th><th>BSH</th><th>BSB</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_VIB = [
                                    1 => "Menyanyikan lagu dengan sikap yang benar",
                                    2 => "Menggunakan berbagai macam alat musik tradisional maupun alat musik lain untuk menirukan suatu irama atau lagu tertentu",
                                    3 => "Bermain drama sederhana",
                                    4 => "Menggambar berbagai macam bentuk yang beragam",
                                    5 => "Melukis dengan berbagai cara dan objek",
                                    6 => "Membuat karya seperti bentuk sesungguhnya dengan berbagai bahan (kertas, plastisin, balok, dll)",
                                ];
                                foreach ($items_VIB as $no => $deskripsi):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-start"><?= $deskripsi ?></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.B][<?= $no ?>][semester_1][BB]" onchange="handleCheckbox(this, 'VI.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.B][<?= $no ?>][semester_1][MB]" onchange="handleCheckbox(this, 'VI.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.B][<?= $no ?>][semester_1][BSH]" onchange="handleCheckbox(this, 'VI.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.B][<?= $no ?>][semester_1][BSB]" onchange="handleCheckbox(this, 'VI.B', '<?= $no ?>', 'semester_1')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.B][<?= $no ?>][semester_2][BB]" onchange="handleCheckbox(this, 'VI.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.B][<?= $no ?>][semester_2][MB]" onchange="handleCheckbox(this, 'VI.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.B][<?= $no ?>][semester_2][BSH]" onchange="handleCheckbox(this, 'VI.B', '<?= $no ?>', 'semester_2')"></td>
                                    <td class="checkbox-cell"><input type="checkbox" name="perkembangan[VI.B][<?= $no ?>][semester_2][BSB]" onchange="handleCheckbox(this, 'VI.B', '<?= $no ?>', 'semester_2')"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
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
        function addRow() {
            const table = document.getElementById('ekstrakurikulerTable').getElementsByTagName('tbody')[0];
            const newRow = table.insertRow();
            let newIndex = table.rows.length - 1; 
            newRow.innerHTML = `
                <td>${newIndex + 1}</td>
                <td><input type="text" name="ekstrakurikuler[${newIndex}][nama]" class="form-control form-control-sm" placeholder="Nama kegiatan"></td>
                <td><input type="text" name="ekstrakurikuler[${newIndex}][nilai]" class="form-control form-control-sm" placeholder="Nilai"></td>
                <td><input type="text" name="ekstrakurikuler[${newIndex}][keterangan]" class="form-control form-control-sm" placeholder="Keterangan"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;
            updateRowNumbers();
        }

        function removeRow(button) {
            const tableBody = document.getElementById('ekstrakurikulerTable').getElementsByTagName('tbody')[0];
            if (tableBody.rows.length > 1) {
                button.closest('tr').remove();
                updateRowNumbers();
            }
        }
        
        function updateRowNumbers() {
             const rows = document.getElementById('ekstrakurikulerTable').getElementsByTagName('tbody')[0].rows;
             for (let i = 0; i < rows.length; i++) {
                rows[i].cells[0].innerText = i + 1;
                // Perbarui juga name attribute untuk konsistensi
                rows[i].querySelectorAll('input').forEach(input => {
                    let name = input.getAttribute('name');
                    if (name) {
                        input.setAttribute('name', name.replace(/\[\d+\]/, `[${i}]`));
                    }
                });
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