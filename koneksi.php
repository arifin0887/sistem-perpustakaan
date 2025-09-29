<?php
$host = "localhost";  
$user = "root";       
$pass = "";           
$dbname = "formdaftar";  

// Create connection
$koneksi = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$koneksi) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
