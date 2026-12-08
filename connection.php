<?php
$host = "localhost";
$user = "root";  // default XAMPP
$pass = "";
$db   = "db_lapangan";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
