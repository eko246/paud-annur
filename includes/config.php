<?php
// FILE: includes/config.php

// 1. Cek session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Konfigurasi Database & Base URL
// Ganti 'paud_an_nur' jika nama folder Anda berbeda
define('BASE_URL', 'http://localhost/paud_an_nur'); 

define('DB_HOST', 'localhost');
define('DB_NAME', 'paud_an_nur');
define('DB_USER', 'root');
define('DB_PASS', '');

// 3. Koneksi Database
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}

// 4. Fungsi Pembuatan Tabel Otomatis (Full Version)
function createTables($pdo) {
    $queries = [
        // --- A. TABEL USERS ---
        "CREATE TABLE IF NOT EXISTS users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin','guru','kepsek','orangtua') NOT NULL,
            nama_lengkap VARCHAR(100) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        // --- B. TABEL SISWA ---
        "CREATE TABLE IF NOT EXISTS siswa (
            id INT PRIMARY KEY AUTO_INCREMENT,
            nisn VARCHAR(20) UNIQUE NOT NULL,
            nama VARCHAR(100) NOT NULL,
            alamat TEXT,
            tanggal_lahir DATE,
            kelompok_umur ENUM('2-3','3-4','4-5','5-6') NOT NULL,
            nama_ortu VARCHAR(100),
            telepon_ortu VARCHAR(15),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        // --- C. TABEL PENGATURAN (SETTINGS) ---
        "CREATE TABLE IF NOT EXISTS settings (
            id INT PRIMARY KEY AUTO_INCREMENT,
            nama_sekolah VARCHAR(100) NOT NULL,
            alamat_sekolah TEXT,
            telepon_sekolah VARCHAR(20),
            email_sekolah VARCHAR(100),
            tahun_ajaran VARCHAR(20) NOT NULL,
            semester_aktif ENUM('1','2') NOT NULL
        )",

        // --- D. TABEL RAPORT (SEMUA USIA) ---
        
        // Raport 2-3 Tahun
        "CREATE TABLE IF NOT EXISTS raport_2_3 (
            id INT PRIMARY KEY AUTO_INCREMENT,
            siswa_id INT,
            semester ENUM('1','2') NOT NULL,
            tahun_ajaran VARCHAR(9) NOT NULL,
            perkembangan_nilai_agama_dan_moral JSON,
            perkembangan_fisik_motorik JSON,
            perkembangan_kognitif JSON,
            perkembangan_bahasa JSON,
            perkembangan_sosial_emosional JSON,
            perkembangan_seni JSON,
            ekstrakurikuler JSON,
            berat_badan DECIMAL(4,1),
            tinggi_badan DECIMAL(4,1),
            sakit INT DEFAULT 0,
            izin INT DEFAULT 0,
            tanpa_keterangan INT DEFAULT 0,
            catatan_perkembangan TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
        )",

        // Raport 3-4 Tahun
        "CREATE TABLE IF NOT EXISTS raport_3_4 (
            id INT PRIMARY KEY AUTO_INCREMENT,
            siswa_id INT,
            semester ENUM('1','2') NOT NULL,
            tahun_ajaran VARCHAR(9) NOT NULL,
            perkembangan_nilai_agama_dan_moral JSON,
            perkembangan_fisik_motorik JSON,
            perkembangan_kognitif JSON,
            perkembangan_bahasa JSON,
            perkembangan_sosial_emosional JSON,
            perkembangan_seni JSON,
            ekstrakurikuler JSON,
            berat_badan DECIMAL(4,1),
            tinggi_badan DECIMAL(4,1),
            sakit INT DEFAULT 0,
            izin INT DEFAULT 0,
            tanpa_keterangan INT DEFAULT 0,
            catatan_perkembangan TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
        )",

        // Raport 4-5 Tahun
        "CREATE TABLE IF NOT EXISTS raport_4_5 (
            id INT PRIMARY KEY AUTO_INCREMENT,
            siswa_id INT,
            semester ENUM('1','2') NOT NULL,
            tahun_ajaran VARCHAR(9) NOT NULL,
            perkembangan_nilai_agama_dan_moral JSON,
            perkembangan_fisik_motorik JSON,
            perkembangan_kognitif JSON,
            perkembangan_bahasa JSON,
            perkembangan_sosial_emosional JSON,
            perkembangan_seni JSON,
            ekstrakurikuler JSON,
            berat_badan DECIMAL(4,1),
            tinggi_badan DECIMAL(4,1),
            sakit INT DEFAULT 0,
            izin INT DEFAULT 0,
            tanpa_keterangan INT DEFAULT 0,
            catatan_perkembangan TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
        )",

        // Raport 5-6 Tahun
        "CREATE TABLE IF NOT EXISTS raport_5_6 (
            id INT PRIMARY KEY AUTO_INCREMENT,
            siswa_id INT,
            semester ENUM('1','2') NOT NULL,
            tahun_ajaran VARCHAR(9) NOT NULL,
            perkembangan_nilai_agama_dan_moral JSON,
            perkembangan_fisik_motorik JSON,
            perkembangan_kognitif JSON,
            perkembangan_bahasa JSON,
            perkembangan_sosial_emosional JSON,
            perkembangan_seni JSON,
            ekstrakurikuler JSON,
            berat_badan DECIMAL(4,1),
            tinggi_badan DECIMAL(4,1),
            sakit INT DEFAULT 0,
            izin INT DEFAULT 0,
            tanpa_keterangan INT DEFAULT 0,
            catatan_perkembangan TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
        )",

        // --- E. DATA DEFAULT ---
        
        // Default Admin
        "INSERT IGNORE INTO users (username, password, role, nama_lengkap) 
         VALUES ('admin', '" . password_hash('admin123', PASSWORD_DEFAULT) . "', 'admin', 'Administrator')",

        // Default Settings (Penting!)
        "INSERT IGNORE INTO settings (id, nama_sekolah, alamat_sekolah, telepon_sekolah, email_sekolah, tahun_ajaran, semester_aktif) 
         VALUES (1, 'PAUD AN-NUR', 'Jl. Pendidikan No. 123, Tangerang Selatan', '(021) 1234567', 'info@paudannur.sch.id', '2024/2025', '1')"
    ];

    foreach ($queries as $query) {
        try {
            $pdo->exec($query);
        } catch(PDOException $e) {
            // Error ditangkap diam-diam agar tidak crash jika tabel sudah ada
        }
    }
}

// Eksekusi fungsi
createTables($pdo);
?>