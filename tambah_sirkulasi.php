<?php
include 'koneksi.php';

$book_id = $_POST['book_id'];
$member_id = $_POST['member_id'];
$borrow_date = $_POST['borrow_date'];

// Insert new circulation record
$query = "INSERT INTO circulation (book_id, member_id, borrow_date) VALUES ('$book_id', '$member_id', '$borrow_date')";
if (mysqli_query($koneksi, $query));