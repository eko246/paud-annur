<?php
// guru/input_raport_4_5.php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('guru');

// Handle form submission
if ($_POST && isset($_POST['simpan_raport'])) {
    $siswa_id = $_POST['siswa_id'];
    $semester = $_POST['semester'];
    $tahun_ajaran = $_POST['tahun_ajaran'];
    
    // Collect perkembangan data
    $perkembangan_data = $_POST['perkembangan'] ?? [];
    
    // PERBAIKAN: Cek kunci dengan titik (.) ATAU underscore (_)
    // PHP otomatis ubah II.A jadi II_A di $_POST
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

    // Collect ekstrakurikuler (Perbaikan logic array)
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
    
    // Physical development
    $berat_badan = $_POST['berat_badan'];
    $tinggi_badan = $_POST['tinggi_badan'];
    $sakit = $_POST['sakit'];
    $izin = $_POST['izin'];
    $tanpa_keterangan = $_POST['tanpa_keterangan'];
    $catatan_perkembangan = $_POST['catatan_perkembangan'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO raport_4_5 (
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
        
        setFlashMessage('Raport 4-5 tahun berhasil disimpan!', 'success');
        header('Location: view_raport.php');
        exit();
        
    } catch (PDOException $e) {
        setFlashMessage('Error: ' . $e->getMessage(), 'danger');
    }
}

$siswa = getSiswaByKelompok($pdo, '4-5');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Raport 4-5 Tahun - PAUD AN-NUR</title>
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
        <h2 class="text-center mb-4">Input Raport 4-5 Tahun</h2>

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
                                    <th width="5%">NO</th>
                                    <th width="45%">LINGKUP PERKEMBANGAN</th>
                                    <th colspan="4">SEMESTER 1</th>
                                    <th colspan="4">SEMESTER 2</th>
                                </tr>
                                <tr>
                                    <th></th><th></th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
    <?php 
    // DEFINISI MANUAL DATA BIDANG I (Sama seperti cara kerja Bidang II, III, dst)
    $items_I = [
        1 => "Mengetahui sifat Tuhan sebagai pencipta, mengenal ciptaan-Nya",
        2 => "Menghargai diri sendiri, orang lain, dan lingkungan sebagai rasa syukur kepada Tuhan",
        3 => "Mengenal kegiatan beribadah sehari-hari",
        4 => "Melakukan kegiatan beribadah sehari-hari dengan tuntunan orang dewasa",
        5 => "Mengenal perilaku baik sebagai cerminan akhlak mulia",
        6 => "Menunjukkan perilaku santun sebagai cerminan akhlak mulia"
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
                                <tr>
                                    <th></th><th></th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IIA = [
                                    1 => "Menirukan gerakan binatang, pohon tertiup angin, pesawat terbang, dsb",
                                    2 => "Melakukan gerakan menggantung (bergelayut)",
                                    3 => "Melakukan gerakan melompat, meloncat, dan berlari secara terkoordinasi",
                                    4 => "Melempar sesuatu secara terarah",
                                    5 => "Menangkap sesuatu secara tepat",
                                    6 => "Melakukan gerakan antisipasi",
                                    7 => "Menendang sesuatu secara terarah",
                                    8 => "Memanfaatkan alat permainan di luar kelas"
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
                                <tr>
                                    <th></th><th></th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IIB = [
                                    1 => "Membuat garis vertikal, horizontal, lengkung kiri/kanan, miring kiri/kanan, dan lingkaran",
                                    2 => "Menjiplak bentuk",
                                    3 => "Mengkoordinaskan mata dan tangan untuk melakukan gerakan yang rumit",
                                    4 => "Melakukan gerakan manipulatif untuk menghasilkan suatu bentuk dengan menggunakan berbagai media",
                                    5 => "Mengekspresikan diri dengan berkarya seni menggunakan berbagai media",
                                    6 => "Mengontrol gerakan tangan yang menggunakan otot halus/menjumput, mengelus, mencolek, mengepal"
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
                                <tr>
                                    <th></th><th></th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IIC = [
                                    1 => "Berat badan sesuai tingkat usia",
                                    2 => "Tinggi badan sesuai tingkat usia",
                                    3 => "Berat badan sesuai dengan standar tinggi badan",
                                    4 => "Lingkar kepala sesuai tingkat usia",
                                    5 => "Menggunakan toilet (penggunaan air, membersihkan diri) dengan bantuan minimal",
                                    6 => "Memahami berbagai alarm bahaya (kebakaran, banjir, gempa)",
                                    7 => "Mengenal rambu lalu lintas yang ada di jalan"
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
                                <tr>
                                    <th></th><th></th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IIIA = [
                                    1 => "Mengenal benda berdasarkan fungsi (pisau untuk memotong, pensil untuk menulis)",
                                    2 => "Menggunakan benda-benda sebagai permainan simbolik (kursi sebagai mobil)",
                                    3 => "Mengenal konsep sederhana dalam kehidupan sehari-hari (gerimis, hujan, gelap, terang, temaram, dsb)",
                                    4 => "Mengetahui konsep banyak dan sedikit",
                                    5 => "Mengkreasikan sesuatu sesuai dengan idenya sendiri yang terkait dengan berbagai pemecahan masalah",
                                    6 => "Mengamati benda dan gejala dengan rasa ingin tahu",
                                    7 => "Mengenal pola kegiatan dan menyadari pentingnya waktu",
                                    8 => "Memahami posisi/kedudukan dalam keluarga, ruang, lingkungan sosial (misal: sebagai peserta didik/anak/teman)"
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

                    <h6 class="mt-3 bg-secondary text-white p-2">III.B. BERPIKIR LOGIS</h6>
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
                                $items_IIIB = [
                                    1 => "Mengklasifikasikan benda berdasarkan fungsi, bentuk atau warna atau ukuran",
                                    2 => "Mengenal gejala sebab-akibat yang terkait dengan dirinya",
                                    3 => "Mengklasifikasikan benda ke dalam kelompok yang sama atau kelompok yang sejenis atau kelompok yang berpasangan dengan 2 variasi",
                                    4 => "Mengenal pola (misal, AB-AB dan ABC-ABC) dan mengulanginya",
                                    5 => "Mengurutkan benda berdasarkan 5 seriasi ukuran atau warna"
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

                    <h6 class="mt-3 bg-secondary text-white p-2">III.C. BERPIKIR SIMBOLIK</h6>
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
                                $items_IIIC = [
                                    1 => "Membilang banyak benda satu sampai sepuluh",
                                    2 => "Mengenal konsep bilangan",
                                    3 => "Mengenal lambang bilangan",
                                    4 => "Mengenal lambang huruf"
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
                                <tr>
                                    <th></th><th></th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IVA = [
                                    1 => "Menyimak perkataan orang lain (bahasa ibu atau bahasa lainnya)",
                                    2 => "Mengerti dua perintah yang diberikan bersamaan",
                                    3 => "Memahami cerita yang dibacakan",
                                    4 => "Mengenal perbendaharaan kata mengenai kata sifat (nakal, pelit, baik hati, berani, baik, jelek, dsb)",
                                    5 => "Mendengar dan membedakan bunyi-bunyian dalam Bahasa Indonesia (contoh, bunyi dan ucapan harus sama)"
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
                                <tr>
                                    <th></th><th></th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IVB = [
                                    1 => "Mengulang kalimat sederhana",
                                    2 => "Bertanya dengan kalimat yang benar",
                                    3 => "Menjawab pertanyaan sesuai pertanyaan",
                                    4 => "Mengungkapkan perasaan dengan kata sifat (baik, senang, nakal, pelit, baik hati, berani, baik, jelek, dsb)",
                                    5 => "Menyebutkan kata-kata yang dikenal",
                                    6 => "Mengutarakan pendapat kepada orang lain",
                                    7 => "Menyatakan alasan terhadap sesuatu yang diinginkan atau ketidaksetujuan",
                                    8 => "Menceritakan kembali cerita/dongeng yang pernah didengar",
                                    9 => "Memperkaya perbendaharaan kata",
                                    10 => "Berpartisipasi dalam percakapan"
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
                                <tr>
                                    <th></th><th></th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_IVC = [
                                    1 => "Mengenal simbol-simbol",
                                    2 => "Mengenal suara-suara hewan/benda yang ada di sekitarnya",
                                    3 => "Membuat coretan yang bermakna",
                                    4 => "Meniru (menuliskan dan mengucapkan) huruf A-Z"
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
                                <tr>
                                    <th></th><th></th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_VA = [
                                    1 => "Menunjukkan sikap mandiri dalam memilih kegiatan",
                                    2 => "Mengendalikan perasaan",
                                    3 => "Menunjukkan rasa percaya diri",
                                    4 => "Memahami peraturan dan disiplin",
                                    5 => "Memiliki sikap gigih (tidak mudah menyerah)",
                                    6 => "Bangga terhadap hasil karya sendiri"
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

                    <h6 class="mt-3 bg-secondary text-white p-2">V.B. RASA TANGGUNG JAWAB DIRI SENDIRI DAN ORANG LAIN</h6>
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
                                $items_VB = [
                                    1 => "Menjaga diri sendiri dari lingkungannya",
                                    2 => "Menghargai keunggulan orang lain",
                                    3 => "Mau berbagi, menolong, dan membantu teman"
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
                                <tr>
                                    <th></th><th></th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_VC = [
                                    1 => "Menunjukkan antusiasme dalam melakukan permainan kompetitif secara positif",
                                    2 => "Menaati aturan yang berlaku dalam suatu permainan",
                                    3 => "Menghargai orang lain",
                                    4 => "Menunjukkan rasa empati"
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
                                <tr>
                                    <th></th><th></th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_VIA = [
                                    1 => "Senang mendengarkan berbagai macam musik atau lagu kesukaannya",
                                    2 => "Memainkan alat musik/instrument/benda yang dapat membentuk irama yang teratur"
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
                                <tr>
                                    <th></th><th></th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                    <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items_VIB = [
                                    1 => "Memilih jenis lagu yang disukai",
                                    2 => "Menyanyi sendiri",
                                    3 => "Menggunakan imajinasi untuk mencerminkan perasaan dalam sebuah peran",
                                    4 => "Membedakan peran fantasi dan kenyataan",
                                    5 => "Menggunakan dialog, perilaku, dan berbagai materi dalam menceritakan suatu cerita",
                                    6 => "Mengekspresikan gerakan dengan irama yang bervariasi",
                                    7 => "Menggambar objek di sekitarnya",
                                    8 => "Membentuk berdasarkan objek yang dilihatnya (mis. Dengan plastisin, tanah liat)",
                                    9 => "Mendeskripsikan sesuatu (seperti binatang) dengan ekspresif yang berirama (contoh, anak menceritakan gajah dengan gerak dan mimik tertentu)",
                                    10 => "Mengkombinasikan berbagai warna ketika menggambar atau mewarnai"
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
        let rowCount = 1;
        function addRow() {
            const table = document.getElementById('ekstrakurikulerTable').getElementsByTagName('tbody')[0];
            const newRow = table.insertRow();
            rowCount++;
            // Perbaikan kecil: Ambil rowCount dari panjang tabel aktual untuk konsistensi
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