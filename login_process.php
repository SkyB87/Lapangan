<?php
session_start();
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$query = mysqli_query($conn, "SELECT * FROM tmember WHERE email='$email'");
$user = mysqli_fetch_assoc($query);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['id_member'] = $user['id_member'];
    $_SESSION['nama']      = $user['nama'];   // ← FIX
    $_SESSION['email']     = $user['email'];

    header("Location: home.php");
    exit;

} else {
    echo "<script>alert('Email atau password salah!'); window.location='index.php';</script>";
    exit;
}
?>
