<?php
// Koneksi ke database
include 'koneksi.php';

// Menangkap id_buku dari URL
$id_buku = $_GET['id'];

// Menghapus data buku berdasarkan id_buku
mysqli_query($koneksi, "DELETE FROM tbl_buku WHERE id_buku='$id_buku'");

// Redirect kembali ke halaman data buku setelah menghapus
header("location:databuku.php");
?>
