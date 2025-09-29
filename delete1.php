<?php
// Koneksi ke database
include 'koneksi.php';

// Menangkap id_buku dari URL
$id_anggota = $_GET['id_anggota'];

// Menghapus data buku berdasarkan id_buku
mysqli_query($koneksi, "DELETE FROM tbl_anggota WHERE id_anggota='$id_anggota'");

// Redirect kembali ke halaman data buku setelah menghapus
header("location:dataanggota.php");
?>
