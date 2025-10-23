<?php
// Aktifkan error reporting untuk debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Header supaya browser tahu responsnya JSON
header('Content-Type: application/json; charset=utf-8');

// Panggil file koneksi database
require_once 'config.php';

try {
    // Cek koneksi
    if (!$conn || $conn->connect_error) {
        throw new Exception("Koneksi database gagal: " . $conn->connect_error);
    }

    // Cek method harus POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Request harus menggunakan metode POST.");
    }

    // Ambil data dari form
    $fields = [
        'nama', 'nisn', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama',
        'alamat', 'no_hp', 'email', 'sekolah_asal', 'tahun_lulus', 'jurusan',
        'nama_ortu', 'pekerjaan_ortu', 'alamat_ortu'
    ];

    $data = [];
    foreach ($fields as $f) {
        $data[$f] = isset($_POST[$f]) ? trim($_POST[$f]) : '';
    }

    // Validasi wajib isi
    if (empty($data['nama']) || empty($data['nisn']) || empty($data['email'])) {
        throw new Exception("Nama, NISN, dan Email wajib diisi.");
    }

    // Buat nomor pendaftaran unik
    $no_pendaftaran = 'REG-' . date('YmdHis');

    // Siapkan query
    $stmt = $conn->prepare("
        INSERT INTO pendaftaran (
            no_pendaftaran, nama, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin,
            agama, alamat, no_hp, email, sekolah_asal, tahun_lulus, jurusan,
            nama_ortu, pekerjaan_ortu, alamat_ortu, tanggal_daftar
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    if (!$stmt) {
        throw new Exception("Gagal menyiapkan query: " . $conn->error);
    }

    // Bind data ke query
    $stmt->bind_param(
        "ssssssssssissssss",
        $no_pendaftaran,
        $data['nama'],
        $data['nisn'],
        $data['tempat_lahir'],
        $data['tanggal_lahir'],
        $data['jenis_kelamin'],
        $data['agama'],
        $data['alamat'],
        $data['no_hp'],
        $data['email'],
        $data['sekolah_asal'],
        $data['tahun_lulus'],
        $data['jurusan'],
        $data['nama_ortu'],
        $data['pekerjaan_ortu'],
        $data['alamat_ortu']
    );

    // Eksekusi query
    if (!$stmt->execute()) {
        throw new Exception("Gagal menyimpan data: " . $stmt->error);
    }

    // Kirim hasil sukses dalam format JSON
    echo json_encode([
        'success' => true,
        'message' => '✅ Data pendaftaran berhasil disimpan!',
        'no_pendaftaran' => $no_pendaftaran
    ]);
    exit;

} catch (Exception $e) {
    // Kalau ada error, kirim JSON juga (bukan HTML)
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
    exit;
}
?>
