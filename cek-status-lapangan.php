<?php
include 'connection.php';

$tanggal = $_GET['tanggal'] ?? '';
$jam = $_GET['jam'] ?? '';
$jumlahJam = (int)($_GET['jumlahJam'] ?? 1);

$lapanganOptions = [
    'BAS-001' => 'Basket A',
    'BAS-002' => 'Basket B',
    'BUL-001' => 'Bulutangkis A',
    'BUL-002' => 'Bulutangkis B'
];

$statuses = [];
foreach($lapanganOptions as $kd => $nama){
    $jamSelesai = date('H:i', strtotime($jam . " +$jumlahJam hours"));
    $cek = mysqli_query($conn, "
        SELECT * FROM tbooking
        WHERE kdLapangan='$kd'
          AND tanggal_boking='$tanggal'
          AND statusBayar != 'Ditolak'
          AND (kdJam < '$jamSelesai' AND ADDTIME(kdJam, SEC_TO_TIME(jumlahJam*3600)) > '$jam')
    ");
    $statuses[$kd] = (mysqli_num_rows($cek) > 0) ? 'Terisi' : 'Tersedia';
}

echo json_encode($statuses);
?>
