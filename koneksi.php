<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_sistempakar_kulit";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
