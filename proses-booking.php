<?php
session_start();
include 'connection.php';

// 1. Pastikan user login
if (!isset($_SESSION['id_member'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='index.php';</script>";
    exit;
}

// 2. Ambil data dari form
$kdLapangan = $_POST['kdLapangan'] ?? '';
$tanggal = $_POST['tanggal'] ?? '';
$id_member = $_SESSION['id_member'];
$jumlahJam = $_POST['jumlahJam'] ?? 1; // default 1 jam
$kdJam = $_POST['kdJam'] ?? ''; // jam booking

// 3. Validasi input
if (!$kdLapangan || !$tanggal || !$kdJam) {
    echo "<script>alert('Harap pilih lapangan, tanggal, dan jam'); window.history.back();</script>";
    exit;
}

// 4. Ambil harga lapangan dari database
$lapanganQuery = mysqli_query($conn, "SELECT * FROM tlapangan WHERE kdLapangan='$kdLapangan'");
$lapangan = mysqli_fetch_assoc($lapanganQuery);

if (!$lapangan) {
    echo "<script>alert('Lapangan tidak ditemukan'); window.history.back();</script>";
    exit;
}

// 5. Hitung total bayar
$hargaPerJam = $lapangan['hargaPerJam'];
$totalBayar = $hargaPerJam * $jumlahJam;

// 6. Generate nomor invoice unik
$noInvoice = "INV" . time();


// 7. Simpan booking ke database tbooking
$query = "INSERT INTO tbooking 
            (id_member, kdLapangan, tanggal, kdJam, noInvoice, totalBayar, statusBayar) 
          VALUES 
            ('$id_member','$kdLapangan','$tanggal','$kdJam','$noInvoice','$totalBayar','Belum Bayar')";

if (mysqli_query($conn, $query)) {
    // 8. Redirect ke halaman pembayaran
    header("Location: pembayaran.php?inv=$noInvoice");
    exit;
} else {
    echo "<script>alert('Booking gagal. Silakan coba lagi.'); window.history.back();</script>";
    exit;
}
?>
