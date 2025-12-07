<?php
// reports/generate_pdf.php

include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// Validasi Parameter
if (isset($_GET['id']) && isset($_GET['usia'])) {
    $raport_id = $_GET['id'];
    $usia = $_GET['usia'];
    
    // Tentukan tabel target
    $table = 'raport_' . str_replace('-', '_', $usia);
    
    // Ambil Data Raport
    try {
        $stmt = $pdo->prepare("SELECT r.*, s.nama as nama_siswa, s.nisn, s.alamat, s.tanggal_lahir, 
                                      s.nama_ortu, s.telepon_ortu, s.kelompok_umur
                               FROM $table r 
                               JOIN siswa s ON r.siswa_id = s.id 
                               WHERE r.id = ?");
        $stmt->execute([$raport_id]);
        $raport = $stmt->fetch(PDO::FETCH_ASSOC); // Fetch Assoc agar mudah diakses
        
        if (!$raport) {
            die("<h3 style='text-align:center; margin-top:50px;'>Data Raport tidak ditemukan!</h3>");
        }
    } catch (PDOException $e) {
        die("Error Database: " . $e->getMessage());
    }
    
    // Ambil Indikator Penilaian (Fungsi dari includes/functions.php)
    $development_data = getDevelopmentData($usia);
    
    // --- PERBAIKAN UTAMA DI SINI ---
    // Decode SEMUA kolom JSON dari database ke dalam array PHP agar bisa dibaca checkbox-nya
    $perkembangan_data = [];
    
    // Mapping kode Romawi ke nama kolom di database
    $map_kolom = [
        'I'   => 'perkembangan_nilai_agama_dan_moral',
        'II'  => 'perkembangan_fisik_motorik',
        'III' => 'perkembangan_kognitif',
        'IV'  => 'perkembangan_bahasa',
        'V'   => 'perkembangan_sosial_emosional',
        'VI'  => 'perkembangan_seni'
    ];

    foreach ($map_kolom as $kode => $kolom) {
        // Ambil data JSON mentah, lalu decode jadi Array
        $raw_json = $raport[$kolom] ?? '{}';
        $perkembangan_data[$kode] = json_decode($raw_json, true);
    }
    
    // Ambil data ekstrakurikuler
    $ekstra_data = json_decode($raport['ekstrakurikuler'] ?? '[]', true);

} else {
    die("Parameter URL tidak valid!");
}

// Fungsi Helper untuk Ceklis (Agar kodingan HTML di bawah lebih rapi)
function isChecked($data, $section, $sub, $no, $smt, $val) {
    if ($sub) {
        // Cek struktur dengan titik (II.A) ATAU underscore (II_A)
        // Karena di database mungkin tersimpan salah satu dari keduanya
        $sub_dot = str_replace('_', '.', $sub); // II.A
        $sub_usc = str_replace('.', '_', $sub); // II_A

        if (isset($data[$section][$sub_dot][$no][$smt][$val])) return 'checked';
        if (isset($data[$section][$sub_usc][$no][$smt][$val])) return 'checked';
        return '';
    } else {
        // Struktur Flat (I)
        return isset($data[$section][$no][$smt][$val]) ? 'checked' : '';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raport <?= htmlspecialchars($raport['nama_siswa']) ?></title>
    <style>
        /* CSS untuk Tampilan Layar & Cetak */
        body { font-family: 'Arial', sans-serif; font-size: 12px; margin: 0; padding: 20px; }
        
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2, .header h3 { margin: 5px 0; }
        
        .biodata-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .biodata-table td { padding: 4px; vertical-align: top; }
        .label { width: 140px; font-weight: bold; }
        
        .main-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .main-table th, .main-table td { border: 1px solid #000; padding: 5px; }
        .main-table th { background-color: #f0f0f0; text-align: center; font-weight: bold; }
        .col-desc { text-align: left; }
        .col-center { text-align: center; }
        
        /* Gaya Judul Bidang */
        .bidang-row { background-color: #d1ecf1; font-weight: bold; }
        .sub-bidang-row { background-color: #e2e6ea; font-style: italic; font-weight: bold; }
        
        /* Checkbox Simulasi (Kotak Hitam jika tercentang) */
        .check-box {
            display: inline-block;
            width: 14px; height: 14px;
            border: 1px solid #000;
            text-align: center;
            line-height: 12px;
            font-size: 12px;
        }
        .checked { background-color: #000; color: #fff; }
        .checked::after { content: '✓'; } /* Tambahan visual */

        .ttd-table { width: 100%; margin-top: 40px; }
        .ttd-table td { text-align: center; vertical-align: bottom; height: 80px; }
        
        /* Tombol Print (Hilang saat diprint) */
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
        .btn-print {
            padding: 10px 20px; background: #0d6efd; color: white; 
            border: none; border-radius: 5px; cursor: pointer; text-decoration: none;
            display: inline-block; margin-bottom: 20px;
        }
        .btn-close {
            padding: 10px 20px; background: #6c757d; color: white; 
            border: none; border-radius: 5px; cursor: pointer; text-decoration: none;
            margin-left: 10px;
        }
    </style>
</head>
<body>

    <div class="no-print" style="text-align: center;">
        <button onclick="window.print()" class="btn-print">🖨️ Cetak Raport</button>
        <button onclick="window.close()" class="btn-close">❌ Tutup</button>
    </div>

    <div class="header">
        <h2>PAUD AN-NUR</h2>
        <h3>LAPORAN PERKEMBANGAN PESERTA DIDIK</h3>
        <p>Jl. Pendidikan No. 123, Kota Tangerang Selatan | Telp: (021) 1234567</p>
    </div>

    <table class="biodata-table">
        <tr>
            <td class="label">Nama Siswa</td>
            <td>: <strong><?= htmlspecialchars($raport['nama_siswa']) ?></strong></td>
            <td class="label">Tahun Ajaran</td>
            <td>: <?= htmlspecialchars($raport['tahun_ajaran']) ?></td>
        </tr>
        <tr>
            <td class="label">NISN</td>
            <td>: <?= htmlspecialchars($raport['nisn']) ?></td>
            <td class="label">Semester</td>
            <td>: <?= htmlspecialchars($raport['semester']) ?></td>
        </tr>
        <tr>
            <td class="label">Kelompok Usia</td>
            <td>: <?= htmlspecialchars($raport['kelompok_umur']) ?> Tahun</td>
            <td class="label">Tanggal Lahir</td>
            <td>: <?= formatTanggal($raport['tanggal_lahir']) ?></td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th width="5%" rowspan="2">No</th>
                <th width="45%" rowspan="2">Lingkup Perkembangan</th>
                <th width="25%" colspan="4">Semester 1</th>
                <th width="25%" colspan="4">Semester 2</th>
            </tr>
            <tr>
                <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
                <th>BB</th><th>MB</th><th>BSH</th><th>BSB</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($development_data as $key => $bidang): ?>
                <tr class="bidang-row">
                    <td colspan="10"><?= $key ?>. <?= $bidang['title'] ?></td>
                </tr>

                <?php 
                // Cek apakah ada Sub-Bidang (A, B, C...)
                if (isset($bidang['sub'])): 
                    foreach ($bidang['sub'] as $subKey => $subData): ?>
                        <tr class="sub-bidang-row">
                            <td colspan="10" style="padding-left: 20px;"><?= $subKey ?>. <?= $subData['title'] ?></td>
                        </tr>
                        
                        <?php foreach ($subData['data'] as $no => $deskripsi): ?>
                        <tr>
                            <td class="col-center"><?= $no ?></td>
                            <td class="col-desc"><?= $deskripsi ?></td>
                            
                            <?php 
                            $ratings = ['BB', 'MB', 'BSH', 'BSB'];
                            foreach (['semester_1', 'semester_2'] as $smt): 
                                foreach ($ratings as $rate):
                                    // Panggil Helper Function Checkbox
                                    $class = isChecked($perkembangan_data, $key, $subKey, $no, $smt, $rate);
                            ?>
                                <td class="col-center">
                                    <div class="check-box <?= $class ?>"></div>
                                </td>
                            <?php 
                                endforeach;
                            endforeach; 
                            ?>
                        </tr>
                        <?php endforeach; ?>

                    <?php endforeach; ?>
                
                <?php else: // Jika TIDAK ada sub-bidang (langsung data) ?>
                    
                    <?php foreach ($bidang['data'] as $no => $deskripsi): ?>
                    <tr>
                        <td class="col-center"><?= $no ?></td>
                        <td class="col-desc"><?= $deskripsi ?></td>
                        
                        <?php 
                        $ratings = ['BB', 'MB', 'BSH', 'BSB'];
                        foreach (['semester_1', 'semester_2'] as $smt): 
                            foreach ($ratings as $rate):
                                // subKey dikosongkan (null)
                                $class = isChecked($perkembangan_data, $key, null, $no, $smt, $rate);
                        ?>
                            <td class="col-center">
                                <div class="check-box <?= $class ?>"></div>
                            </td>
                        <?php 
                            endforeach;
                        endforeach; 
                        ?>
                    </tr>
                    <?php endforeach; ?>

                <?php endif; ?>

            <?php endforeach; ?>
        </tbody>
    </table>

    <h3 style="margin-top: 30px;">Ekstrakurikuler</h3>
    <table class="main-table">
        <thead>
            <tr>
                <th width="10%">No</th>
                <th width="40%">Kegiatan</th>
                <th width="20%">Nilai</th>
                <th width="30%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($ekstra_data)): ?>
                <?php foreach ($ekstra_data as $i => $eks): ?>
                <tr>
                    <td class="col-center"><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($eks['nama']) ?></td>
                    <td class="col-center"><?= htmlspecialchars($eks['nilai']) ?></td>
                    <td><?= htmlspecialchars($eks['keterangan']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" class="col-center">- Tidak ada data ekstrakurikuler -</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <table style="width:100%; margin-top: 20px; border: 1px solid #000;">
        <tr>
            <td width="50%" style="padding: 10px; border-right: 1px solid #000; vertical-align: top;">
                <strong>Perkembangan Fisik:</strong><br><br>
                Berat Badan: <?= $raport['berat_badan'] ?> kg<br>
                Tinggi Badan: <?= $raport['tinggi_badan'] ?> cm
            </td>
            <td width="50%" style="padding: 10px; vertical-align: top;">
                <strong>Ketidakhadiran:</strong><br><br>
                Sakit: <?= $raport['sakit'] ?> hari<br>
                Izin: <?= $raport['izin'] ?> hari<br>
                Tanpa Keterangan: <?= $raport['tanpa_keterangan'] ?> hari
            </td>
        </tr>
    </table>

    <h3 style="margin-top: 20px;">Catatan Perkembangan</h3>
    <div style="border: 1px solid #000; padding: 10px; min-height: 80px;">
        <?= nl2br(htmlspecialchars($raport['catatan_perkembangan'] ?? '-')) ?>
    </div>

    <table class="ttd-table">
        <tr>
            <td width="33%">
                Orang Tua / Wali<br><br><br>
                ( .................................... )
            </td>
            <td width="33%">
                Mengetahui,<br>Kepala Sekolah<br><br><br>
                ( .................................... )
            </td>
            <td width="33%">
                Tangerang Selatan, <?= date('d F Y') ?><br>
                Guru Kelas<br><br><br>
                ( .................................... )
            </td>
        </tr>
    </table>

</body>
</html>