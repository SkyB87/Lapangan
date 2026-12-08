<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['id_member'])) {
    echo "<script>alert('Silakan login!'); window.location='index.php';</script>";
    exit;
}

$inv = $_POST['inv'] ?? '';
if (!$inv) { echo "Invoice tidak ditemukan."; exit; }

// ambil data booking
$q = mysqli_query($conn, "SELECT * FROM tbooking WHERE noInvoice='$inv' AND id_member='{$_SESSION['id_member']}'");
$data = mysqli_fetch_assoc($q);

if (!$data) { echo "Invoice tidak ditemukan atau bukan milik Anda."; exit; }

// cek file upload
if(isset($_FILES['buktiBayar']) && $_FILES['buktiBayar']['error'] == 0){
    $allowed = ['jpg','jpeg','png'];
    $ext = strtolower(pathinfo($_FILES['buktiBayar']['name'], PATHINFO_EXTENSION));

    if(!in_array($ext, $allowed)){
        echo "<script>alert('File harus JPG atau PNG'); window.history.back();</script>";
        exit;
    }

    $namaFile = $data['noInvoice'] . '_' . time() . '.' . $ext;
    $uploadDir = 'uploads/';
    if(!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $uploadPath = $uploadDir . $namaFile;

    if(move_uploaded_file($_FILES['buktiBayar']['tmp_name'], $uploadPath)){
        // update database
        mysqli_query($conn, "UPDATE tbooking SET buktiBayar='$namaFile', statusBayar='Sudah Bayar' WHERE noInvoice='$inv'");

        echo "<script>alert('Bukti pembayaran berhasil dikirim'); window.location='pembayaran.php?inv=$inv';</script>";
        exit;
    } else {
        echo "<script>alert('Upload gagal'); window.history.back();</script>";
        exit;
    }
}else{
    echo "<script>alert('Silakan pilih file bukti pembayaran'); window.history.back();</script>";
    exit;
}
?>
