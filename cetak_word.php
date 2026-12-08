<?php
session_start();
include 'connection.php'; 

// === VALIDASI & OTENTIKASI ===
if (!isset($_SESSION['id_member'])) {
    die("Akses ditolak. Silakan login.");
}

$noInvoice = $_GET['noInvoice'] ?? '';
if (empty($noInvoice)) {
    die("Nomor Invoice tidak valid.");
}

$id_member = $_SESSION['id_member'];

// === AMBIL DATA INVOICE DARI DATABASE (Menggunakan Prepared Statement) ===
// Kueri sudah benar: m.nama AS nama_member
$query = "SELECT b.*, l.harga, l.namaLapangan, m.nama AS nama_member 
          FROM tbooking b
          JOIN tlapangan l ON b.kdLapangan = l.kdLapangan
          JOIN tmember m ON b.id_member = m.id_member
          WHERE b.noInvoice = ? AND b.id_member = ?";

$stmt = mysqli_prepare($conn, $query);
if ($stmt === false) {
    die("Gagal menyiapkan query."); 
}
mysqli_stmt_bind_param($stmt, "ss", $noInvoice, $id_member);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$invoice = mysqli_fetch_assoc($result);

if (!$invoice) {
    die("Invoice tidak ditemukan atau Anda tidak memiliki akses.");
}

// === PERSIAPAN VARIABEL DATA ===
$hargaPerJam = $invoice['harga'];
$jumlahJam = $invoice['jumlahJam'];
$totalBayar = $invoice['totalBayar'] ?? ($hargaPerJam * $jumlahJam); 
$statusBayar = $invoice['statusBayar'];
$tanggalCetak = date('d F Y H:i:s');
$namaLapangan = htmlspecialchars($invoice['namaLapangan'] ?? $invoice['kdLapangan']);
$namaMember = htmlspecialchars($invoice['nama_member']); 

// === HEADERS UNTUK MENGUNDUH SEBAGAI DOKUMEN WORD (.doc) ===
header("Content-Type: application/vnd.ms-word");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=INVOICE_$noInvoice.doc"); // Nama file yang diunduh
?>

<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Invoice Word <?php echo htmlspecialchars($noInvoice); ?></title>
    <style>
        body { font-family: 'Calibri', 'Arial', sans-serif; font-size: 11pt; line-height: 1.5; color: #333; }
        .invoice-container { max-width: 750px; margin: 0 auto; }
        .header-word { text-align: center; border-bottom: 2px solid #007bff; padding-bottom: 10px; margin-bottom: 20px; }
        .header-word h2 { color: #007bff; margin: 5px 0; font-size: 18pt; }
        .header-word h3 { color: #555; margin: 0; font-size: 12pt; font-weight: normal; }
        
        .section-title { font-weight: bold; margin-top: 20px; color: #007bff; font-size: 11pt; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        
        /* Detail Pelanggan */
        .details p { margin: 5px 0; }
        .details strong { font-weight: bold; color: #000; }

        /* Tabel Item */
        table { border-collapse: collapse; width: 100%; margin-top: 15px; border: 1px solid #000; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; font-size: 10pt; }
        th { background-color: #f0f0f0; font-weight: bold; color: #333; text-align: center; }
        
        .total-row td { 
            background-color: #e6f7ff; 
            border-top: 2px solid #007bff; 
            font-weight: bold; 
            font-size: 11pt; 
            color: #007bff;
        }

        .note-footer { margin-top: 30px; text-align: center; font-size: 9pt; color: #777; }
    </style>
</head>
<body>
<div class="invoice-container">
    
    <div class="header-word">
        <h2>INVOICE BOOKING LAPANGAN</h2>
        <h3>Sport Arena</h3>
    </div>

    <p class="section-title">DETAIL INVOICE</p>
    <div class="details">
        <p>No. Invoice: <strong><?php echo htmlspecialchars($noInvoice); ?></strong></p>
        <p>Tanggal Booking: <strong><?php echo date('d M Y', strtotime($invoice['tanggal_boking'])); ?></strong></p>
        <p>Status Pembayaran: <strong style="color:#1e8449;"><?php echo htmlspecialchars($statusBayar); ?></strong></p>
    </div>

    <p class="section-title">DETAIL PELANGGAN</p>
    <div class="details">
        <p>Nama: <strong><?php echo $namaMember; ?></strong></p>
        <p>ID Member: <?php echo htmlspecialchars($id_member); ?></p>
    </div>

    <p class="section-title">DETAIL LAYANAN</p>
    <table>
        <thead>
            <tr>
                <th style="width: 45%;">Deskripsi Layanan</th>
                <th>Waktu Mulai</th>
                <th>Durasi</th>
                <th>Total Biaya</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Lapangan: <?php echo $namaLapangan; ?></td>
                <td style="text-align: center;"><?php echo htmlspecialchars($invoice['kdJam']); ?></td>
                <td style="text-align: center;"><?php echo htmlspecialchars($jumlahJam); ?> Jam</td>
                <td style="text-align: right;">Rp <?php echo number_format($totalBayar, 0, ',', '.'); ?></td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" style="text-align: right;">TOTAL YANG DIBAYAR</td>
                <td style="text-align: right;">Rp <?php echo number_format($totalBayar, 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="note-footer">
        <p>Dokumen ini dicetak sebagai arsip pada tanggal <?php echo $tanggalCetak; ?>.</p>
        <p>Terima kasih atas kepercayaan Anda. Harap tunjukkan bukti ini saat menggunakan lapangan.</p>
    </div>
</div>
</body>
</html>