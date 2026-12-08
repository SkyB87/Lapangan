<?php
// Pastikan ini adalah baris pertama, sebelum ada output HTML
session_start();

// Hapus semua variabel sesi
$_SESSION = array();

// Hancurkan sesi
session_destroy();

// Redirect ke halaman login admin
header("Location: login-admin.php"); 
exit;
?>