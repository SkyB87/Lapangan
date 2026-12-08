<?php
session_start();
include 'connection.php';

// Pastikan user login
if (!isset($_SESSION['id_member'])) {
    die("Anda harus login");
}

$id_member = $_SESSION['id_member'];

/* =============================
    1. Ambil noInvoice dari GET
    ============================= */
if (isset($_GET['noInvoice']) && $_GET['noInvoice'] != '') {
    $noInvoice = $_GET['noInvoice'];
} else {
    // fallback: invoice terakhir user
    $q = mysqli_query($conn, "SELECT noInvoice FROM tbooking 
                              WHERE id_member='$id_member'
                              ORDER BY id_booking DESC LIMIT 1");
    $d = mysqli_fetch_assoc($q);
    if ($d) {
        $noInvoice = $d['noInvoice'];
    } else {
        echo "<script>alert('Anda belum memiliki transaksi.'); window.location='home.php';</script>";
        exit;
    }
}

/* =========================================================================
    2. Ambil data booking
    ========================================================================= */
$query = mysqli_query($conn, "
    SELECT b.*, m.nama AS namaMember, l.namaLapangan
    FROM tbooking b
    LEFT JOIN tmember m ON b.id_member = m.id_member
    LEFT JOIN tlapangan l ON b.kdLapangan = l.kdLapangan
    WHERE b.noInvoice = '$noInvoice' AND b.id_member = '$id_member'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data booking tidak ditemukan atau bukan milik Anda.");
}

// --------------------------------------------------------------------------------------------------
// LOGIKA TOTAL BAYAR DAN UPDATE DATABASE JIKA DITOLAK/HANGUS
// --------------------------------------------------------------------------------------------------
$status_transaksi = $data['statusBayar'];
$total_bayar_asli = $data['totalBayar'];

if ($status_transaksi == 'Ditolak' || $status_transaksi == 'Hangus') {
    $total_bayar_tampil = 0;
    if ($total_bayar_asli > 0) {
        $update_query = "UPDATE tbooking SET totalBayar = 0 WHERE noInvoice = '$noInvoice'";
        if (mysqli_query($conn, $update_query)) {
            $data['totalBayar'] = 0;
        }
    }
} else {
    $total_bayar_tampil = $total_bayar_asli;
}

// Hitung Harga Per Jam
if ($data['jumlahJam'] > 0) {
    $data['hargaPerJam'] = $data['totalBayar'] / $data['jumlahJam'];
} else {
    $data['hargaPerJam'] = 0;
}

/* =============================
    3. Logika Konfirmasi Pembayaran QRIS (POST dari Modal) + UPLOAD BUKTI
    ============================= */
$error = '';
if (isset($_POST['confirm_qris'])) {

    // Hanya izinkan konfirmasi jika status masih 'Belum Bayar'
    if ($data['statusBayar'] != 'Belum Bayar') {
        $error = "Pembayaran sudah diproses. Status saat ini: " . $data['statusBayar'];
    } else {
        // Cek apakah file diupload
        if (isset($_FILES['bukti_bayar']) && $_FILES['bukti_bayar']['error'] == 0) {

            $file_name = $_FILES['bukti_bayar']['name'];
            $file_tmp  = $_FILES['bukti_bayar']['tmp_name'];
            $file_size = $_FILES['bukti_bayar']['size'];
            $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            // Validasi ekstensi
            $allowed_ext = ['jpg', 'jpeg', 'png'];
            // Validasi ukuran (max 2MB)
            $max_size = 10 * 1024 * 1024;

            if (!in_array($file_ext, $allowed_ext)) {
                $error = "Format file tidak didukung. Harap unggah gambar JPG, JPEG, atau PNG.";
            } elseif ($file_size > $max_size) {
                $error = "Ukuran file terlalu besar. Maksimal 2MB.";
            } else {
                // Buat nama file unik
                $new_file_name = "BUKTI_" . $noInvoice . "_" . time() . "." . $file_ext;
                $upload_dir = "uploads/"; // Pastikan folder ini sudah dibuat
                $upload_path = $upload_dir . $new_file_name;

                // Pindahkan file
                if (move_uploaded_file($file_tmp, $upload_path)) {

                    // Update status ke Menunggu Konfirmasi dan simpan nama file
                    $update_q = "UPDATE tbooking SET 
                                    statusBayar='Menunggu Konfirmasi',
                                    bukti_bayar='$new_file_name'
                                 WHERE noInvoice='$noInvoice'";

                    if (mysqli_query($conn, $update_q)) {
                        echo "<script>alert('Bukti pembayaran berhasil diunggah! Silakan tunggu verifikasi admin.');window.location='transaksi.php';</script>";
                        exit;
                    } else {
                        $error = "Gagal update database: " . mysqli_error($conn);
                    }
                } else {
                    // Pesan error lebih detail jika folder belum ada
                    if (!is_dir($upload_dir)) {
                        $error = "Gagal mengunggah file. Folder 'uploads' belum dibuat di direktori project Anda!";
                    } else {
                        $error = "Gagal mengunggah file gambar ke server. Periksa izin folder.";
                    }
                }
            }
        } else {
            $error = "Anda wajib mengunggah gambar bukti transfer!";
        }
    }
}

// Fungsi untuk menentukan badge status
function getStatusBadge($status)
{
    switch ($status) {
        case 'Belum Bayar':
            return "<span class='badge bg-danger'><i class='fas fa-exclamation-circle me-1'></i>Belum Bayar</span>";
        case 'Menunggu Konfirmasi':
            return "<span class='badge bg-warning text-dark'><i class='fas fa-clock me-1'></i>Menunggu Konfirmasi</span>";
        case 'Lunas':
            return "<span class='badge bg-success'><i class='fas fa-check-circle me-1'></i>Lunas</span>";
        case 'Ditolak':
            return "<span class='badge bg-secondary'><i class='fas fa-times-circle me-1'></i>Dibatalkan / Ditolak</span>";
        case 'Hangus':
            return "<span class='badge bg-dark'><i class='fas fa-ban me-1'></i>Hangus</span>";
        default:
            return "<span class='badge bg-info text-dark'>$status</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <title>Pembayaran QRIS #<?= $data['noInvoice']; ?></title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .invoice-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 40px;
            margin-top: 50px;
        }

        .invoice-header {
            border-bottom: 3px solid #007bff;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        .invoice-header h2 {
            color: #007bff;
            font-weight: 700;
        }

        .detail-row {
            padding: 10px 0;
            border-bottom: 1px dashed #eee;
        }

        .detail-label {
            font-weight: 600;
            color: #555;
        }

        .total-summary {
            margin-top: 30px;
            padding: 15px;
            background-color: #e9ecef;
            border-radius: 8px;
            font-size: 1.25rem;
        }

        .total-amount {
            font-weight: 700;
            color: #dc3545;
            font-size: 1.5rem;
            <?php if ($status_transaksi == 'Ditolak' || $status_transaksi == 'Hangus'): ?>color: #6c757d;
            <?php endif; ?>
        }

        .qris-section {
            margin-top: 30px;
            padding: 20px;
            border: 1px solid #28a745;
            border-radius: 10px;
            background-color: #e6f7eb;
            text-align: center;
        }

        .status-badge {
            font-size: 1rem;
            padding: 0.5em 0.8em;
        }

        .qris-image {
            max-width: 250px;
            height: auto;
            border: 4px solid #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            margin: 15px auto;
            border-radius: 8px;
            display: block;
        }

        /* Style untuk preview gambar upload */
        #imagePreview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 8px;
            display: none;
            border: 2px solid #ddd;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="invoice-card">

                    <div class="invoice-header text-center">
                        <h2>Detail Transaksi</h2>
                        <h4 class="text-secondary">#<?= $data['noInvoice']; ?></h4>
                    </div>

                    <div class="mb-4 text-center">
                        <p class="h5 detail-label">Status Pembayaran</p>
                        <div class="status-badge"><?= getStatusBadge($data['statusBayar']); ?></div>
                    </div>

                    <div class="detail-row row">
                        <div class="col-4 detail-label"><i class="fas fa-user-circle me-2"></i>Nama Member</div>
                        <div class="col-8"><?= $data['namaMember']; ?></div>
                    </div>
                    <div class="detail-row row">
                        <div class="col-4 detail-label"><i class="fas fa-futbol me-2"></i>Lapangan</div>
                        <div class="col-8"><?= $data['namaLapangan']; ?> (<?= $data['kdLapangan']; ?>)</div>
                    </div>
                    <div class="detail-row row">
                        <div class="col-4 detail-label"><i class="fas fa-calendar-alt me-2"></i>Tanggal Sewa</div>
                        <div class="col-8"><?= date('d F Y', strtotime($data['tanggal_boking'])); ?></div>
                    </div>
                    <div class="detail-row row">
                        <div class="col-4 detail-label"><i class="fas fa-clock me-2"></i>Waktu Mulai</div>
                        <div class="col-8"><?= $data['kdJam']; ?> WIB</div>
                    </div>
                    <div class="detail-row row bg-light rounded-3 p-2 my-2">
                        <div class="col-4 detail-label"><i class="fas fa-hourglass-half me-2"></i>Jumlah Jam Booking</div>
                        <div class="col-8 text-primary fw-bold"><?= $data['jumlahJam']; ?> Jam</div>
                    </div>
                    <div class="detail-row row">
                        <div class="col-4 detail-label"><i class="fas fa-money-bill-wave me-2"></i>Harga/Jam</div>
                        <div class="col-8">Rp <?= number_format($data['hargaPerJam']); ?></div>
                    </div>

                    <div class="total-summary d-flex justify-content-between">
                        <span class="detail-label">TOTAL BAYAR</span>
                        <span class="total-amount">Rp <?= number_format($total_bayar_tampil); ?></span>
                    </div>

                    <?php if ($error): ?>
                        <div class='alert alert-danger mt-3'><i class="fas fa-exclamation-triangle me-2"></i><?= $error; ?></div>
                    <?php endif; ?>

                    <?php if ($data['statusBayar'] == 'Belum Bayar'): ?>
                        <div class="qris-section">
                            <h4 class="text-success"><i class="fas fa-qrcode me-2"></i>Pembayaran Mudah Via QRIS</h4>
                            <p class="text-muted">Scan QR Code di bawah ini menggunakan aplikasi e-wallet atau mobile banking apapun (QRIS All Payment).</p>

                            <button type="button" class="btn btn-lg btn-success mt-3" data-bs-toggle="modal" data-bs-target="#qrisModal">
                                <i class="fas fa-camera me-2"></i>BAYAR SEKARANG
                            </button>

                            <p class="small text-danger mt-3">Pastikan jumlah transfer yang dibayarkan sudah sesuai dengan Total Bayar.</p>
                        </div>
                    <?php elseif ($data['statusBayar'] == 'Menunggu Konfirmasi'): ?>
                        <div class="text-center mt-4 p-3 border rounded border-warning bg-light">
                            <p class="detail-label mb-2 text-warning"><i class="fas fa-clock me-2"></i>Konfirmasi Terkirim</p>
                            <p class="text-muted">Bukti pembayaran Anda telah diunggah dan sedang menunggu verifikasi oleh Admin.</p>
                        </div>
                    <?php else: ?>
                        <div class="text-center mt-4 p-3 border rounded border-info bg-light">
                            <p class="detail-label mb-2"><i class="fas fa-info-circle me-2"></i>Status Transaksi</p>
                            <p class="text-muted">Status transaksi Anda saat ini: <?= $data['statusBayar']; ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="text-center mt-4">
                        <a href="transaksi.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Transaksi</a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- MODAL QRIS & UPLOAD BUKTI -->
    <div class="modal fade" id="qrisModal" tabindex="-1" aria-labelledby="qrisModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="qrisModalLabel"><i class="fas fa-qrcode"></i> Scan & Upload Bukti</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Form multipart untuk upload file -->
                <form method="post" enctype="multipart/form-data">
                    <div class="modal-body text-center">
                        <h5 class="mb-3">TOTAL TAGIHAN: <span class="text-danger">Rp <?= number_format($total_bayar_tampil); ?></span></h5>
                        <p class="text-muted">Gunakan Mobile Banking/E-Wallet Anda untuk scan QRIS di bawah ini:</p>

                        <img src="image/Tipe-QRIS-statis-small-large.jpg" alt="QRIS All Payment" class="img-fluid qris-image">

                        <hr class="my-4">

                        <div class="text-start">
                            <label for="bukti_bayar" class="form-label fw-bold text-primary"><i class="fas fa-upload me-1"></i> Upload Bukti Transfer <span class="text-danger">*</span></label>
                            <input class="form-control" type="file" id="bukti_bayar" name="bukti_bayar" accept="image/jpeg, image/png, image/jpg" required onchange="previewImage(this);">
                            <small class="text-muted d-block mt-1">Format: JPG, JPEG, PNG. Maksimal 2MB.</small>

                            <!-- Tempat Preview Gambar -->
                            <div class="text-center">
                                <img id="imagePreview" src="#" alt="Preview Bukti">
                            </div>
                        </div>
                        <p class="mt-3 fw-bold text-danger small">Pastikan nominal transfer sesuai dan gambar terlihat jelas.</p>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="fas fa-times-circle me-1"></i> Kembali</button>

                        <button type="submit" name="confirm_qris" class="btn btn-success"><i class="fas fa-check-circle me-1"></i> KONFIRMASI BAYAR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script untuk menampilkan Preview Gambar sebelum di-upload
        function previewImage(input) {
            var file = input.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var preview = document.getElementById('imagePreview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>

</html>