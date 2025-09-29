<?php
// Koneksi ke database
include 'koneksi.php';

// Menangkap data yang dikirim dari form
$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$jurusan = $_POST['jurusan'];
$kelas = $_POST['kelas'];
$telepon = $_POST['telepon'];

// Update data buku
mysqli_query($koneksi, "UPDATE tbl_anggota SET nama='$nama', email='$email', jenis_kelamin='$jenis_kelamin', jurusan='$jurusan', kelas='$kelas',telepon='$telepon' WHERE id='$id'");

// Redirect kembali ke halaman data buku setelah update
header("location:dataanggota.php");
?>
