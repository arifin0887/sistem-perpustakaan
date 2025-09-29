<?php
// Koneksi database
include 'koneksi.php';

// Menangkap data yang dikirim dari form
$judul_buku = $_POST['judul_buku'];
$pengarang = $_POST['pengarang'];
$penerbit = $_POST['penerbit'];
$tanggal = $_POST['tahun_terbit'];

// Validasi input
if (empty($judul_buku) || empty($pengarang) || empty($penerbit) || empty($tanggal)) {
    die("Semua field harus diisi!");
}

// Menginput data ke database menggunakan prepared statements
$stmt = $koneksi->prepare("INSERT INTO tbl_buku (judul_buku, pengarang, penerbit, tahun_terbit) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $judul_buku, $pengarang, $penerbit, $tanggal);

// Menjalankan query
if ($stmt->execute()) {
    // Jika berhasil, alihkan ke halaman databuku.php
    header("Location: databuku.php");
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