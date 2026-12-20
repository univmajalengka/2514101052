<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "wisata_raja_ampat";

$conn = mysqli_connect($host,$user, $pass,$db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
