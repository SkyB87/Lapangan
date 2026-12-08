<?php
session_start();
include 'connection.php';

// Pastikan hanya request dari user yang login yang bisa mengubah statusnya
if (!isset($_SESSION['id_member'])) {
    http_response_code(401);
    die("Akses ditolak.");
}

$id_member = $_SESSION['id_member'];

if (isset($_GET['noInvoice'])) {
    $noInvoice = mysqli_real_escape_string($conn, $_GET['noInvoice']);
    
    // Pastikan transaksi yang di-hangus-kan adalah milik user yang sedang login 
    // dan statusnya masih 'Belum Bayar' (untuk menghindari penimpaan status Lunas/Konfirmasi)
    $update_query = "
        UPDATE tbooking
        SET statusBayar = 'Hangus'
        WHERE noInvoice = '$noInvoice' 
        AND id_member = '$id_member' 
        AND statusBayar = 'Belum Bayar'
    ";
    
    if (mysqli_query($conn, $update_query)) {
        http_response_code(200);
        echo "Status diupdate menjadi Hangus";
    } else {
        http_response_code(500);
        echo "Gagal mengupdate status: " . mysqli_error($conn);
    }
    
} else {
    http_response_code(400);
    echo "Invoice tidak ditemukan";
}

// Pastikan tidak ada output HTML lain
exit;
?>