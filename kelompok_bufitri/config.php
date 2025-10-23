<?php
// Konfigurasi Database
$host = "localhost";
$username = "root";  // Sesuaikan dengan username MySQL Anda
$password = "";      // Sesuaikan dengan password MySQL Anda
$database = "pendaftaran_siswa"; // Pastikan database sudah dibuat

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die(json_encode([
        'success' => false, 
        'message' => 'Koneksi database gagal: ' . $conn->connect_error
    ]));
}

// Set charset ke utf8
$conn->set_charset("utf8");
?>