<?php
$hostname = "localhost";
$username = "root";
$password = "";
$db_name  = "ainmarthin";

$db = mysqli_connect($hostname, $username, $password, $db_name);

if (!$db) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>