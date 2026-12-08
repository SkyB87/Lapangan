<?php
$page = $_GET['page'] ?? 'home';
switch ($page) {
    case 'home': include 'home.php'; break;
    case 'booking': include 'booking.php'; break;
    case 'info-lapangan': include 'info-lapangan.php'; break;
    case 'history': include 'history-booking.php'; break;
    default: echo "<div class='container mt-5'><h2>Halaman tidak ditemukan.</h2></div>";
}
?>