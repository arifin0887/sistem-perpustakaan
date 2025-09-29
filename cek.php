<?php
$password = "user123"; // Password asli
$hash = password_hash($password, PASSWORD_DEFAULT);
echo $hash;
?>
