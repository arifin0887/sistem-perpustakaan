<?php
// Koneksi database
include 'koneksi.php';

// Menangkap data yang dikirim dari form
$nama = $_POST['nama'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$jurusan = $_POST['jurusan'];
$kelas = $_POST['kelas'];
$telepon = $_POST['telepon'];

// Validasi input
if (empty($nama) || empty($jenis_kelamin) || empty($jurusan) || empty($kelas) || empty($telepon)) {
    die("Semua field harus diisi!");
}

// Menginput data ke database menggunakan prepared statements
$stmt = $koneksi->prepare("INSERT INTO tbl_anggota (nama, jenis_kelamin, jurusan, kelas, telepon) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nama, $jenis_kelamin, $jurusan, $kelas, $telepon);

// Menjalankan query
if ($stmt->execute()) {
    // Jika berhasil, alihkan ke halaman dataanggota.php
    header("Location: dataanggota.php");
    exit();
} else {
    // Jika gagal, tampilkan pesan kesalahan
    echo "Terjadi kesalahan: " . $stmt->error;
}

// Menutup statement
$stmt->close();

// Menutup koneksi database
$koneksi->close();
?>
