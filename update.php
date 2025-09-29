<?php
// Koneksi ke database
include 'koneksi.php';

// Menangkap data yang dikirim dari form
$id_buku = $_POST['id_buku'];
$judul_buku = $_POST['judul_buku'];
$pengarang = $_POST['pengarang'];
$penerbit = $_POST['penerbit'];
$tahun_terbit = $_POST['tahun_terbit'];

// Update data buku
mysqli_query($koneksi, "UPDATE tbl_buku SET judul_buku='$judul_buku', pengarang='$pengarang', penerbit='$penerbit', tahun_terbit='$tahun_terbit' WHERE id_buku='$id_buku'");

// Redirect kembali ke halaman data buku setelah update
header("location:databuku.php");
?>
