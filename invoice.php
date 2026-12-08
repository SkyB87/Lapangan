<?php
session_start();
include 'connection.php';

// === VALIDASI & OTENTIKASI ===
if (!isset($_SESSION['id_member'])) {
    die("Akses ditolak. Silakan login.");
}

$noInvoice = $_GET['inv'] ?? ''; // Menerima parameter 'inv' (sesuai yang dipanggil dari data-jadwal.php)
if (empty($noInvoice)) {
    die("Nomor Invoice tidak valid.");
}

$id_member = $_SESSION['id_member'];

// === AMBIL DATA INVOICE DARI DATABASE (Menggunakan Prepared Statement) ===
$query = "SELECT b.*, l.hargaPerJam, l.namaLapangan, l.jenis, m.nama AS nama_member 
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
$hargaPerJam = $invoice['hargaPerJam'];
$jumlahJam = $invoice['jumlahJam'];
// Gunakan totalBayar dari DB jika ada, jika tidak hitung manual (Fallback)
$totalBayar = $invoice['totalBayar'] ?? ($hargaPerJam * $jumlahJam);
$statusBayar = $invoice['statusBayar'];
$statusVerifikasi = $invoice['statusVerifikasi'];
$tanggalBooking = date('d F Y', strtotime($invoice['tanggal_boking']));
$namaLapangan = htmlspecialchars($invoice['namaLapangan'] ?? $invoice['kdLapangan']);
$namaMember = htmlspecialchars($invoice['nama_member']);
$jenisLapangan = htmlspecialchars($invoice['jenis'] ?? 'N/A');

// Tentukan ikon berdasarkan jenis lapangan
$ikon = '</i>';
if (stripos($jenisLapangan, 'basket') !== false) {
    $ikon = '</i>';
} elseif (stripos($jenisLapangan, 'bulu') !== false || stripos(htmlspecialchars($jenisLapangan), 'badminton') !== false) {
    $ikon = '</i>';
}

// Tentukan badge status
$badge_status = '';
if ($statusBayar == 'Lunas' && $statusVerifikasi == 'Disetujui') {
    $badge_status = '<span class="badge bg-success fs-6"><i class="fas fa-check-circle me-1"></i> LUNAS & DISETUJUI</span>';
} elseif ($statusBayar == 'Konfirmasi Bayar' && $statusVerifikasi == 'Pending') {
    $badge_status = '<span class="badge bg-warning text-dark fs-6"><i class="fas fa-hourglass-half me-1"></i> MENUNGGU VERIFIKASI</span>';
} elseif ($statusBayar == 'Belum Bayar') {
    $badge_status = '<span class="badge bg-danger fs-6"><i class="fas fa-exclamation-circle me-1"></i> MENUNGGU PEMBAYARAN</span>';
} else {
    $badge_status = '<span class="badge bg-secondary fs-6">STATUS LAIN</span>';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?php echo htmlspecialchars($noInvoice); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Gaya Khusus Invoice */
        body {
            background-color: #f8f9fa;
        }

        .invoice-box {
            max-width: 900px;
            margin: 40px auto;
            padding: 30px;
            border: 1px solid #ddd;
            background: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        .invoice-header {
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }

        .detail-item {
            border-left: 3px solid #007bff;
            padding-left: 15px;
            margin-bottom: 10px;
        }

        .table th {
            background-color: #007bff;
            color: white;
            font-weight: 600;
        }

        .total-footer {
            background-color: #e9f5ff;
            border-top: 3px solid #007bff;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-12">

                <div class="invoice-box">

                    <div class="row invoice-header">
                        <div class="col-sm-6">
                            <h1 class="text-primary fw-bold mb-0">GOR TRIJAYA</h1>
                            <small class="text-muted">Bukti Transaksi Booking Lapangan</small>
                        </div>
                        <div class="col-sm-6 text-end">
                            <h2 class="text-secondary mb-0">INVOICE #<?php echo htmlspecialchars($noInvoice); ?></h2>
                            <p class="mb-0 fs-5"><?php echo $badge_status; ?></p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3"><i class="fas fa-user-circle me-1"></i> Detail Pelanggan</h5>
                            <div class="detail-item">
                                <p class="mb-1"><strong>Nama Member:</strong> <?php echo $namaMember; ?></p>
                                <p class="mb-1"><strong>ID Member:</strong> <?php echo htmlspecialchars($id_member); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3"><i class="fas fa-calendar-check me-1"></i> Detail Booking</h5>
                            <div class="detail-item">
                                <p class="mb-1"><strong>Tanggal Booking:</strong> <?php echo $tanggalBooking; ?></p>
                                <p class="mb-1"><strong>Waktu Mulai:</strong> <?php echo htmlspecialchars($invoice['kdJam']); ?></p>
                                <p class="mb-1"><strong>Durasi:</strong> <?php echo htmlspecialchars($jumlahJam); ?> Jam</p>
                            </div>
                        </div>
                    </div>

                    <h5 class="text-primary mb-3"><i class="fas fa-list-alt me-1"></i> Item Transaksi</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 50%;">Lapangan</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-center">Durasi (Jam)</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <?php echo $ikon; ?>
                                        <strong><?php echo $namaLapangan; ?></strong> <br>
                                        <small class="text-muted">(Jenis: <?php echo $jenisLapangan; ?>)</small>
                                    </td>
                                    <td class="text-end">Rp <?php echo number_format($hargaPerJam, 0, ',', '.'); ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($jumlahJam); ?></td>
                                    <td class="text-end">Rp <?php echo number_format($totalBayar, 0, ',', '.'); ?></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr class="total-footer">
                                    <td colspan="3" class="text-end py-3 fs-5">TOTAL YANG DIBAYAR</td>
                                    <td class="text-end py-3 fs-5 text-success">Rp <?php echo number_format($totalBayar, 0, ',', '.'); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-4 p-3 bg-light border-start border-primary border-5">
                        <p class="mb-0 text-muted small">
                            Catatan: Dokumen ini adalah bukti transaksi yang sah. Harap tunjukkan saat akan menggunakan lapangan.
                        </p>
                    </div>

                    <div class="text-center mt-5">
                        <a href="data-jadwal.php" class="btn btn-primary shadow-sm px-4">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Jadwal
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>