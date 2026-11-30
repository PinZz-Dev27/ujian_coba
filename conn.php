<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "datadepin";

$link = mysqli_connect($host, $user, $pass, $database);

if (!$link) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
