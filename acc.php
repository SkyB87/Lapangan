<?php
session_start();
include 'connection.php';

// Pastikan admin login (sesuaikan dengan sesi admin Anda)
if (!isset($_SESSION['admin'])) {
    // header("Location: login-admin.php");
    // exit;
}

if (isset($_GET['id'])) {
    $id_booking = mysqli_real_escape_string($conn, $_GET['id']);
    
    // 1. Update status di tbooking
    $update_query = mysqli_query($conn, "
        UPDATE tbooking 
        SET statusBayar='Lunas', 
            statusBayar='Disetujui'
        WHERE id_booking='$id_booking'
    ");

    if ($update_query) {
        // 2. Notifikasi (Sederhana: hanya redirect dengan pesan)
        // Di aplikasi nyata, Anda akan menambahkan data notifikasi ke tabel notifikasi user.
        header("Location: admin-verifikasi.php?filter=Disetujui&msg=success_acc");
        exit;
    } else {
        // Handle error
        die("Gagal mengupdate status: " . mysqli_error($conn));
    }
} else {
    header("Location: admin-verifikasi.php");
    exit;
}
?>