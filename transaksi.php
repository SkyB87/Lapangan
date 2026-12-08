<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['id_member'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='index.php';</script>";
    exit;
}

$id_member = $_SESSION['id_member'];
$timeout_minutes = 30; // Batas waktu pembayaran dalam menit

// =================================================================================
// PENAMBAHAN LOGIKA: MENYIMPAN WAKTU AWAL KE SESSION AGAR STABIL SAAT REFRESH
// =================================================================================
if (!isset($_SESSION['booking_start_time'])) {
    $_SESSION['booking_start_time'] = [];
}
// =================================================================================


/* =======================================================
    1. LOGIKA AUTO HANGUS PADA SAAT LOAD
    ======================================================= */

/* =======================================================
    2. Ambil semua booking user
    ======================================================= */
$query = "SELECT b.id_booking, b.noInvoice, b.kdJam, b.jumlahJam, b.totalBayar, b.statusBayar, 
                    b.tanggal_boking, l.namaLapangan
                   FROM tbooking b
                   LEFT JOIN tlapangan l ON b.kdLapangan = l.kdLapangan
                   WHERE b.id_member='$id_member'
                   ORDER BY b.id_booking DESC";
$result = mysqli_query($conn, $query);

// Fungsi utilitas untuk menampilkan badge status
function getStatusBadge($status)
{
    switch ($status) {
        case 'Belum Bayar':
            return "<span class='badge bg-danger'><i class='fas fa-exclamation-circle me-1'></i>Belum Bayar</span>";
        case 'Menunggu Konfirmasi':
            return "<span class='badge bg-warning text-dark'><i class='fas fa-clock me-1'></i>Pending</span>";
        case 'Lunas':
            return "<span class='badge bg-success'><i class='fas fa-check-circle me-1'></i>Lunas</span>";
        case 'Ditolak':
            // SINTAKS ERROR SUDAH DIPERBAIKI (MENGGUNAKAN PETIK TUNGGAL PADA CLASS IKON)
            return "<span class='badge bg-secondary'><i class='fas fa-times-circle me-1'></i>Ditolak</span>";
        case 'Hangus':
            // SINTAKS ERROR SUDAH DIPERBAIKI (MENGGUNAKAN PETIK TUNGGAL PADA CLASS IKON)
            return "<span class='badge bg-dark'><i class='fas fa-ban me-1'></i>Hangus (Expired)</span>";
        default:
            return "<span class='badge bg-info text-dark'>$status</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <title>Transaksi Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .invoice-table-container {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 20px;
        }

        .table-dark th {
            font-weight: 600;
            background-color: #007bff;
            border-color: #007bff;
        }

        /* REVISI: HILANGKAN text-decoration: line-through dari sini */
        .hangus-row,
        .ditolak-row {
            background-color: #f8d7da !important;
            color: #6c757d;
            opacity: 0.7;
        }

        .countdown-timer {
            font-weight: bold;
            font-size: 0.9em;
        }

        .text-danger-pulse {
            animation: pulse 1s infinite;
        }

        @keyframes pulse {
            0% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }

            100% {
                opacity: 1;
            }
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="fas fa-receipt me-2 text-primary"></i>Transaksi Saya</h3>
            <div>
                <a href="home.php" class="btn btn-secondary me-2"><i class="fas fa-arrow-left me-2"></i>Kembali ke Home</a>
                <a href="booking.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Booking Baru</a>
            </div>
        </div>

        <div class="invoice-table-container">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Invoice</th>
                            <th>Tanggal Sewa</th>
                            <th>Lapangan</th>
                            <th>Waktu Sewa</th>
                            <th>Total Bayar</th>
                            <th>Status & Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <?php
                                $is_hangus = ($row['statusBayar'] == 'Hangus');
                                $is_ditolak = ($row['statusBayar'] == 'Ditolak');

                                // Tentukan kelas baris (hangus ATAU ditolak)
                                $row_class = '';
                                if ($is_hangus) {
                                    $row_class = 'hangus-row';
                                } elseif ($is_ditolak) {
                                    $row_class = 'ditolak-row';
                                }

                                $waktu_timeout_ms = 0;
                                $current_time_stamp = time();

                                // Logika countdown hanya berjalan untuk status 'Belum Bayar'
                                if ($row['statusBayar'] == 'Belum Bayar') {
                                    $invoice_id = $row['noInvoice'];

                                    if (!isset($_SESSION['booking_start_time'][$invoice_id])) {
                                        $_SESSION['booking_start_time'][$invoice_id] = $current_time_stamp;
                                    }

                                    $start_time = $_SESSION['booking_start_time'][$invoice_id];
                                    $waktu_timeout_ms = $start_time + ($timeout_minutes * 60);

                                    if ($waktu_timeout_ms < $current_time_stamp) {
                                        unset($_SESSION['booking_start_time'][$invoice_id]);
                                    }
                                }

                                // Logika Total Bayar dan Aksi
                                $display_total_bayar = $row['totalBayar'];
                                $aksi_button = '';
                                $total_bayar_class = 'text-danger'; // Default untuk Belum Bayar/Lunas

                                if ($is_ditolak || $is_hangus) {
                                    // Jika Ditolak atau Hangus, Total Bayar jadi 0 (untuk tampilan)
                                    $display_total_bayar = 0;
                                    $total_bayar_class = 'text-muted'; // Warna pudar, tanpa garis coret

                                    // Jika Ditolak atau Hangus, Aksi selalu Detail
                                    $aksi_button = '<a href="pembayaran.php?noInvoice=' . $row['noInvoice'] . '" class="btn btn-sm btn-outline-info"><i class="fas fa-info-circle"></i> Detail</a>';
                                } elseif ($row['statusBayar'] == 'Belum Bayar') {
                                    // Jika Belum Bayar, Aksi adalah Bayar
                                    $aksi_button = '<a href="pembayaran.php?noInvoice=' . $row['noInvoice'] . '" class="btn btn-sm btn-success pay-button" data-invoice="' . $row['noInvoice'] . '"><i class="fas fa-credit-card"></i> Bayar</a>';
                                } else {
                                    // Status Lain (Lunas, Menunggu Konfirmasi), Aksi adalah Detail
                                    $aksi_button = '<a href="pembayaran.php?noInvoice=' . $row['noInvoice'] . '" class="btn btn-sm btn-outline-info"><i class="fas fa-info-circle"></i> Detail</a>';
                                    $total_bayar_class = 'text-success'; // Lunas biasanya hijau/sukses
                                }
                                ?>
                                <tr class="<?= $row_class; ?>">
                                    <td><?= $row['noInvoice']; ?></td>
                                    <td><?= date('d-m-Y', strtotime($row['tanggal_boking'])); ?></td>
                                    <td class="text-start">
                                        </i><?= $row['namaLapangan'] ?? $row['kdLapangan']; ?>
                                        <br><small class="text-muted">(<?= $row['jumlahJam']; ?> Jam)</small>
                                    </td>
                                    <td><i class="fas fa-clock me-1"></i><?= $row['kdJam']; ?></td>

                                    <td class="fw-bold <?= $total_bayar_class; ?>">
                                        Rp <?= number_format($display_total_bayar, 0, ',', '.'); ?>
                                    </td>

                                    <td>
                                        <?= getStatusBadge($row['statusBayar']); ?>
                                        <?php if ($row['statusBayar'] == 'Belum Bayar'): ?>
                                            <div class="countdown-timer mt-1"
                                                id="countdown-<?= $row['noInvoice']; ?>"
                                                data-invoice="<?= $row['noInvoice']; ?>"
                                                data-timeout="<?= $waktu_timeout_ms; ?>">
                                                Menghitung...
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= $aksi_button; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="py-4 text-muted">Belum ada transaksi. Ayo mulai booking lapangan!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk memformat waktu (menit dan detik)
        function formatTime(totalSeconds) {
            if (totalSeconds <= 0) return '0 m 0 d';
            const minutes = Math.floor(totalSeconds / 60);
            const seconds = totalSeconds % 60;
            return `${minutes} m ${seconds} d`;
        }

        // Fungsi utama untuk update countdown
        function updateCountdown() {
            // Ambil waktu saat ini (sisi klien)
            const currentTime = Math.floor(Date.now() / 1000);

            document.querySelectorAll('.countdown-timer').forEach(function(el) {
                // Hanya proses jika elemen memiliki data-invoice (berarti belum hangus di database)
                if (!el.getAttribute('data-invoice')) {
                    return;
                }

                const invoice = el.getAttribute('data-invoice');
                // Ambil waktu timeout (waktu finish) yang sudah dihitung stabil di PHP
                const timeoutTimestamp = parseInt(el.getAttribute('data-timeout'));

                let remainingTime = timeoutTimestamp - currentTime;

                if (remainingTime > 0) {
                    el.innerHTML = formatTime(remainingTime);

                    // Klasifikasi warna untuk sisa waktu
                    if (remainingTime <= 300) { // Kurang dari 5 menit
                        el.classList.add('text-danger', 'text-danger-pulse');
                        el.classList.remove('text-primary');
                    } else {
                        el.classList.add('text-primary');
                        el.classList.remove('text-danger', 'text-danger-pulse');
                    }

                } else {
                    // Waktu habis, kirim request ke server untuk hanguskan transaksi
                    el.innerHTML = 'Waktu Habis! Memproses...';
                    el.classList.add('text-danger');

                    // Non-aktifkan tombol bayar
                    const payButton = document.querySelector(`.pay-button[data-invoice="${invoice}"]`);
                    if (payButton) {
                        // Mengubah tombol menjadi Detail (atau Hangus)
                        payButton.innerHTML = '<i class="fas fa-info-circle"></i> Detail';
                        payButton.classList.remove('btn-success', 'pay-button');
                        payButton.classList.add('btn-outline-info');
                        payButton.removeAttribute('data-invoice');
                    }

                    // Hapus data-invoice agar tidak terproses berulang oleh JS
                    el.removeAttribute('data-invoice');

                    // Panggil file PHP untuk update status di database (Hanya panggil sekali)
                    fetch(`hangus.php?noInvoice=${invoice}`)
                        .then(response => {
                            // Setelah update di server selesai, refresh tampilan
                            location.reload();
                        })
                        .catch(error => {
                            console.error('Error updating status:', error);
                            location.reload(); // Tetap refresh meski ada error
                        });
                }
            });
        }

        // Jalankan update setiap 1 detik
        setInterval(updateCountdown, 1000);
        updateCountdown();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>