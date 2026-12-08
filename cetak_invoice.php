<?php
session_start();
// Pastikan file connection.php Anda ada dan berisi variabel $conn
include 'connection.php'; 

// === VALIDASI & OTENTIKASI ===
if (!isset($_SESSION['id_member'])) {
    die("Akses ditolak. Silakan login.");
}

const HARGA_MEMBER_PER_JAM = 25000;
const HARGA_BIASA_PER_JAM = 30000;

$noInvoice = $_GET['noInvoice'] ?? '';
if (empty($noInvoice)) {
    die("Nomor Invoice tidak valid.");
}

$id_member = $_SESSION['id_member'];

// === AMBIL DATA INVOICE DARI DATABASE (Menggunakan Prepared Statement) ===
$query = "SELECT b.*, l.harga, l.namaLapangan, m.nama AS nama_member 
          FROM tbooking b
          JOIN tlapangan l ON b.kdLapangan = l.kdLapangan
          JOIN tmember m ON b.id_member = m.id_member
          WHERE b.noInvoice = ? AND b.id_member = ?"; 

$stmt = mysqli_prepare($conn, $query);

if ($stmt === false) {
    die("Gagal menyiapkan query: " . mysqli_error($conn)); 
}

mysqli_stmt_bind_param($stmt, "ss", $noInvoice, $id_member);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$invoice = mysqli_fetch_assoc($result);

if (!$invoice) {
    die("Invoice tidak ditemukan atau Anda tidak memiliki akses.");
    
}


// === PERSIAPAN VARIABEL DATA ===
// Gunakan kdLapangan untuk menentukan harga tampilan statis
$kdLapangan = $invoice['kdLapangan']; 

// Tentukan harga yang akan ditampilkan di invoice (sesuai permintaan statis)
if (strpos($kdLapangan, 'BUL') === 0) {
    $tarifTampil = HARGA_MEMBER_PER_JAM;
} elseif (strpos($kdLapangan, 'BUL') === 0) {
    $tarifTampil = HARGA_BADMINTON_PER_JAM;
} else {
    // Fallback ke harga DB jika jenis lapangan tidak dikenali
    $tarifTampil = $invoice['harga'];
}

$jumlahJam = $invoice['jumlahJam'];
// Total Bayar harus tetap menggunakan nilai dari database (totalBayar) 
// atau dihitung ulang dari harga database/booking untuk akurasi legalitas transaksi
$totalBayar = $invoice['totalBayar'] ?? ($invoice['harga'] * $jumlahJam); 

$statusBayar = $invoice['statusBayar'];
$tanggalCetak = date('d F Y H:i:s');
$namaLapangan = htmlspecialchars($invoice['namaLapangan'] ?? $invoice['kdLapangan']);

// === Mulai Output HTML ===
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?php echo htmlspecialchars($noInvoice); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* BASE STYLES */
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background-color: #f8f9fa; }
        .invoice-box { 
            max-width: 800px; margin: 40px auto; padding: 40px; 
            background: #fff; border: 1px solid #dee2e6; 
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); 
            font-size: 15px; line-height: 1.6; color: #343a40; 
        }

        /* HEADER & BRANDING */
        .header-section { 
            display: flex; justify-content: space-between; align-items: center; 
            margin-bottom: 30px; border-bottom: 3px solid #007bff; padding-bottom: 15px;
        }
        .header-section h1 { 
            color: #007bff; margin: 0; font-size: 32px; font-weight: 700;
        }
        .header-section .brand {
            text-align: right;
        }
        .header-section .brand p {
            margin: 0; font-size: 14px; color: #6c757d;
        }
        
        /* DETAIL BOXES */
        .details-section { 
            margin-bottom: 30px; 
        }
        .details-table { 
            width: 100%; border-collapse: collapse; 
        }
        .details-table td { 
            padding: 10px 0; font-size: 14px; 
        }
        .detail-label { 
            font-weight: 600; color: #495057; 
        }
        .invoice-status { 
            color: #28a745; font-weight: 700; 
        }

        /* LINE ITEMS TABLE */
        .line-item-table { 
            width: 100%; border-collapse: collapse; text-align: left; 
            border: 1px solid #dee2e6;
        }
        .line-item-table th, .line-item-table td { 
            padding: 15px; border: 1px solid #dee2e6;
        }
        .line-item-table thead th { 
            background: #007bff; color: white; font-weight: 600; font-size: 14px;
        }
        .line-item-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        /* TOTAL ROW */
        .total-row td { 
            font-weight: 700; background-color: #e9ecef;
            border-top: 2px solid #007bff; font-size: 18px; color: #007bff; 
        }

        /* FOOTER & ACTIONS */
        .footer-note { 
            margin-top: 40px; padding-top: 20px; border-top: 1px solid #dee2e6;
            text-align: center; font-size: 12px; color: #6c757d;
        }
        .no-print button {
            padding: 10px 25px; cursor: pointer; background: #6c757d; color: white; 
            border: none; border-radius: 5px; transition: background-color 0.3s;
        }
        .no-print button:hover {
            background-color: #5a6268;
        }

        /* PRINT MEDIA QUERY */
        @media print {
            body { background: none; margin: 0; padding: 0; }
            .invoice-box { border: none; box-shadow: none; max-width: none; margin: 0; padding: 0; }
            .no-print { display: none; }
            @page { size: A4; margin: 1.5cm; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="invoice-box">
        
        <div class="header-section">
            <div class="brand">
                <h1>SPORT ARENA</h1>
                <p>Bukti Pembayaran Booking Lapangan</p>
            </div>
            <div class="info">
                <p class="detail-label" style="font-size: 18px; color: #343a40;">INVOICE</p>
                <p style="font-size: 24px; font-weight: 700; color: #007bff;"><?php echo htmlspecialchars($noInvoice); ?></p>
            </div>
        </div>

        <div class="details-section">
            <table class="details-table">
                <tr>
                    <td style="width: 50%;">
                        <span class="detail-label">INVOICE KEPADA:</span><br>
                        <strong style="color: #343a40; font-size: 16px;"><?php echo htmlspecialchars($invoice['nama_member']); ?></strong><br>
                        ID Member: <?php echo htmlspecialchars($invoice['id_member']); ?>
                    </td>
                    <td style="text-align: right;">
                        <span class="detail-label">TANGGAL TRANSAKSI:</span><br>
                        <?php echo date('d M Y', strtotime($invoice['tanggal_boking'])); ?><br>
                        <span class="detail-label">STATUS:</span> 
                        <span class="invoice-status"><?php echo htmlspecialchars($statusBayar); ?></span>
                    </td>
                </tr>
            </table>
        </div>
        
        <div class="line-item-section">
            <table class="line-item-table">
                <thead>
                    <tr>
                        <th style="width: 40%;">Deskripsi Layanan</th>
                        <th style="text-align: center;">Jadwal Mulai</th>
                        <th style="text-align: center;">Durasi</th>
                        <th style="text-align: right;">Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                           </i> Lapangan: <strong><?php echo $namaLapangan; ?></strong> <br>
                            <small style="color: #6c757d;">(Tarif: Rp <?php echo number_format($tarifTampil, 0, ',', '.'); ?> per Jam)</small>
                        </td>
                        <td style="text-align: center;"><?php echo htmlspecialchars($invoice['kdJam']); ?></td>
                        <td style="text-align: center;"><?php echo htmlspecialchars($jumlahJam); ?> Jam</td>
                        <td style="text-align: right;">Rp <?php echo number_format($totalBayar, 0, ',', '.'); ?></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="3" style="text-align: right; border: none; font-size: 16px;">TOTAL PEMBAYARAN</td>
                        <td style="text-align: right;">Rp <?php echo number_format($totalBayar, 0, ',', '.'); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="footer-note">
            <p style="font-weight: 600; color: #343a40;">TERIMA KASIH!</p>
            <p>Invoice ini dicetak pada <?php echo $tanggalCetak; ?>. Harap tunjukkan bukti ini saat akan menggunakan lapangan.</p>
        </div>
        
        <div class="no-print" style="text-align: center; margin-top: 20px;">
            <button onclick="window.close()">Tutup Jendela (Setelah Cetak)</button>
        </div>
    </div>
</body>
</html>