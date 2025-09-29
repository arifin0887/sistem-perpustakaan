<?php
session_start();

// koneksi database
include 'koneksi.php';

// menangkap data dari form login
$username = $_POST['username'];
$password = $_POST['password'];

// cek user berdasarkan username
$login = mysqli_query($koneksi, "SELECT * FROM login WHERE username='$username' LIMIT 1");
$data = mysqli_fetch_assoc($login);

// jika username ditemukan
if ($data) {
    // verifikasi password
    if (password_verify($password, $data['password'])) {
        // login sukses
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == "admin") {
            header("location: index_admin.php");
        } elseif ($data['role'] == "user") {
            header("location: index_user.php");
        } else {
            header("location: login.php?pesan=gagal");
        }
    } else {
        // password salah
        header("location: login.php?pesan=gagal");
    }
} else {
    // username tidak ditemukan
    header("location: login.php?pesan=gagal");
}
