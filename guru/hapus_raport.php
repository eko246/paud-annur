<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

checkAuth('guru');

// Cek apakah ada ID dan Usia yang dikirim
if (isset($_GET['id']) && isset($_GET['usia'])) {
    $id = $_GET['id'];
    $usia = $_GET['usia'];
    
    // Tentukan tabel mana yang mau dihapus berdasarkan usia
    // Contoh: usia 3-4 jadi tabel raport_3_4
    $tabel = 'raport_' . str_replace('-', '_', $usia);
    
    // Daftar tabel yang valid (keamanan)
    $tabel_valid = ['raport_2_3', 'raport_3_4', 'raport_4_5', 'raport_5_6'];
    
    if (in_array($tabel, $tabel_valid)) {
        try {
            // Hapus data dari database
            $stmt = $pdo->prepare("DELETE FROM $tabel WHERE id = ?");
            $stmt->execute([$id]);
            
            setFlashMessage("Data raport berhasil dihapus!", "success");
        } catch (PDOException $e) {
            setFlashMessage("Gagal menghapus: " . $e->getMessage(), "danger");
        }
    } else {
        setFlashMessage("Tabel tidak valid!", "danger");
    }
}

// Kembali ke halaman view raport
header("Location: view_raport.php");
exit();
?>