<?php
session_start();
include 'connection.php';

if (isset($_GET['id'])) {
    $id_booking = mysqli_real_escape_string($conn, $_GET['id']);
    
    // 1. Ambil data ID Member dan Invoice
    $query = mysqli_query($conn, "SELECT id_member, noInvoice FROM tbooking WHERE id_booking='$id_booking'");
    $data = mysqli_fetch_assoc($query);
    $id_member = $data['id_member'];
    $noInvoice = $data['noInvoice'];

    // 2. Update status transaksi jadi Ditolak
    $update_query = mysqli_query($conn, "UPDATE tbooking SET statusBayar='Ditolak', statusBayar='Ditolak', totalBayar=0 WHERE id_booking='$id_booking'");

    if ($update_query) {
        // 3. KIRIM NOTIFIKASI KE DATABASE
        $pesan = "Mohon maaf, transaksi booking nomor $noInvoice Anda telah DITOLAK oleh Admin.";
        mysqli_query($conn, "INSERT INTO tnotifikasi (id_member, pesan) VALUES ('$id_member', '$pesan')");
        
        header("Location: admin-verifikasi.php?filter=Ditolak&msg=success_reject");
        exit;
    }
}
?>