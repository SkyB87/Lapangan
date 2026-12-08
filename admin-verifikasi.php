<?php
session_start();
include 'connection.php';

// Pastikan variabel $conn sudah terdefinisi dan koneksi berhasil
if (!isset($conn) || $conn === false) {
    die("FATAL ERROR: Variabel koneksi (\$conn) tidak ditemukan atau koneksi gagal.");
}

// Cek apakah admin sudah login
if (!isset($_SESSION['admin'])) {
    // header("Location: login-admin.php");
    // exit;
}

// =================================================================================
// 1. LOGIKA PROSES VERIFIKASI (ACC / TOLAK) DARI FORM POST
// =================================================================================
if (isset($_POST['proses_verifikasi'])) {
    $id_booking = $_POST['id_booking'];

    // Menangkap nilai dari tombol (acc atau tolak)
    $aksi = $_POST['proses_verifikasi'];

    if ($aksi == 'acc') {
        $status_baru = 'Disetujui';
        $msg_code = 'success_acc';
    } elseif ($aksi == 'tolak') {
        $status_baru = 'Ditolak';
        $msg_code = 'success_reject';
    } else {
        $status_baru = '';
    }

    if ($status_baru != '') {
        // Update status di database
        $update_q = "UPDATE tbooking SET statusBayar = '$status_baru' WHERE id_booking = '$id_booking'";
        if (mysqli_query($conn, $update_q)) {
            // Redirect agar jika user me-refresh halaman, data tidak terkirim ulang
            header("Location: " . $_SERVER['PHP_SELF'] . "?filter=" . ($_GET['filter'] ?? 'Pending') . "&msg=" . $msg_code);
            exit;
        }
    }
}

// =================================================================================
// 2. FUNGSI PEMBANTU UNTUK BADGE STATUS
// =================================================================================
function getStatusBadge($status)
{
    switch ($status) {
        case 'Disetujui':
            return '<span class="badge text-bg-success"><i class="fas fa-check-circle"></i> Disetujui (Lunas)</span>';
        case 'Pending':
        case 'Menunggu Konfirmasi':
            return '<span class="badge text-bg-warning text-dark"><i class="fas fa-clock"></i> Pending</span>';
        case 'Ditolak':
            return '<span class="badge text-bg-danger"><i class="fas fa-times-circle"></i> Ditolak</span>';
        case 'Belum Bayar':
            return '<span class="badge text-bg-secondary"><i class="fas fa-info-circle"></i> Belum Bayar</span>';
        default:
            return '<span class="badge text-bg-secondary">' . htmlspecialchars($status) . '</span>';
    }
}

// =================================================================================
// 3. AMBIL DATA UNTUK DITAMPILKAN
// =================================================================================
$filter = $_GET['filter'] ?? 'Pending';

// Sesuaikan whereClause
if ($filter == 'all') {
    $whereClause = "b.statusBayar IS NOT NULL";
} elseif ($filter == 'Pending') {
    $whereClause = "b.statusBayar IN ('Pending', 'Menunggu Konfirmasi')";
} else {
    $whereClause = "b.statusBayar = '$filter'";
}

// Ambil pesan notifikasi
$message = $_GET['msg'] ?? '';
$alertType = '';
$alertMessage = '';

if ($message == 'success_acc') {
    $alertType = 'success';
    $alertMessage = 'Verifikasi berhasil! Pembayaran telah disetujui dan status diubah menjadi Lunas.';
} elseif ($message == 'success_reject') {
    $alertType = 'danger';
    $alertMessage = 'Verifikasi berhasil! Pembayaran telah DITOLAK.';
}

$query = mysqli_query($conn, "
    SELECT b.*, m.nama AS namaMember, l.namaLapangan
    FROM tbooking b
    LEFT JOIN tmember m ON b.id_member = m.id_member
    LEFT JOIN tlapangan l ON b.kdLapangan = l.kdLapangan
    WHERE $whereClause
    ORDER BY b.tanggal_boking DESC, b.kdJam ASC
");

$pageTitle = match ($filter) {
    'Pending' => 'Verifikasi Booking Pending',
    'Disetujui' => 'Booking Disetujui (Lunas)',
    'Ditolak' => 'Booking Ditolak',
    default => 'Semua Transaksi'
};
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .status-badge {
            min-width: 100px;
            display: inline-block;
        }

        .nav-link.active {
            font-weight: bold;
            border-bottom: 3px solid #0d6efd;
        }

        .text-danger-nol {
            color: #dc3545 !important;
            font-weight: bold;
        }

        .btn-aksi {
            width: 100px;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container-fluid my-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white p-3">
                <h4 class="mb-0"><i class="fas fa-clipboard-check me-2"></i> <?php echo $pageTitle; ?></h4>
            </div>
            <div class="card-body">

                <ul class="nav nav-tabs mb-4">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $filter == 'Pending' ? 'active' : ''; ?>" href="?filter=Pending"><i class="fas fa-clock me-1"></i> Pending</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $filter == 'Disetujui' ? 'active' : ''; ?>" href="?filter=Disetujui"><i class="fas fa-check-circle me-1"></i> Disetujui</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $filter == 'Ditolak' ? 'active' : ''; ?>" href="?filter=Ditolak"><i class="fas fa-times-circle me-1"></i> Ditolak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $filter == 'all' ? 'active' : ''; ?>" href="?filter=all"><i class="fas fa-list me-1"></i> Semua</a>
                    </li>
                </ul>

                <?php if ($message && $alertType && $alertMessage): ?>
                    <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show" role="alert">
                        <?php echo $alertMessage; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Invoice</th>
                                <th>Pemain</th>
                                <th>Lapangan</th>
                                <th>Tgl/Jam Booking</th>
                                <th>Bukti</th>
                                <th>Total Bayar</th>
                                <th>Aksi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($d = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td><?php echo $d['noInvoice']; ?></td>
                                    <td class="text-start">
                                        <strong><?php echo htmlspecialchars($d['namaMember'] ?? 'N/A'); ?></strong><br>
                                        <small class="text-muted"><?php echo $d['id_member']; ?></small>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($d['namaLapangan'] ?? $d['kdLapangan']); ?><br>
                                        <small class="text-muted"><?php echo $d['kdLapangan']; ?></small>
                                    </td>
                                    <td>
                                        <?php echo date('d M Y', strtotime($d['tanggal_boking'])); ?><br>
                                        <small class="text-muted"><?php echo substr($d['kdJam'], 0, 5) . " (" . $d['jumlahJam'] . " jam)"; ?></small>
                                    </td>

                                    <!-- KOLOM BUKTI -->
                                    <td>
                                        <?php if (!empty($d['bukti_bayar'])): ?>
                                            <a href="uploads/<?php echo $d['bukti_bayar']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-image"></i> Lihat
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">Tidak ada</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php
                                        $displayTotal = $d['totalBayar'];
                                        $textColor = 'text-success';
                                        if ($d['statusBayar'] == 'Ditolak') {
                                            $displayTotal = 0;
                                            $textColor = 'text-danger-nol';
                                        }
                                        ?>
                                        <h6 class="mb-0 fw-bold <?php echo $textColor; ?>">
                                            Rp <?php echo number_format($displayTotal, 0, ',', '.'); ?>
                                        </h6>
                                    </td>

                                    <!-- KOLOM AKSI -->
                                    <td>
                                        <?php if ($d['statusBayar'] == 'Pending' || $d['statusBayar'] == 'Menunggu Konfirmasi'): ?>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="id_booking" value="<?php echo $d['id_booking']; ?>">

                                                <!-- Tombol ACC dengan name="proses_verifikasi" value="acc" -->
                                                <button type="submit" name="proses_verifikasi" value="acc"
                                                    onclick="return confirm('Yakin ingin menyetujui transaksi <?php echo $d['noInvoice']; ?>?')"
                                                    class="btn btn-sm btn-success mb-1 btn-aksi">
                                                    <i class="fas fa-check-square"></i> ACC
                                                </button>

                                                <!-- Tombol Tolak dengan name="proses_verifikasi" value="tolak" -->
                                                <button type="submit" name="proses_verifikasi" value="tolak"
                                                    onclick="return confirm('Yakin ingin MENOLAK transaksi <?php echo $d['noInvoice']; ?>?')"
                                                    class="btn btn-sm btn-danger btn-aksi">
                                                    <i class="fas fa-times-circle"></i> Tolak
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-secondary btn-aksi" disabled><i class="fas fa-ban"></i> Selesai</button>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="status-badge">
                                            <?php echo getStatusBadge($d['statusBayar']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if (mysqli_num_rows($query) == 0): ?>
                                <tr>
                                    <td colspan="8" class="text-center p-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p class="mb-0">Tidak ada data verifikasi untuk status ini.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer text-end p-3 bg-light">
                    <a href="admin-dashboard.php?filter=all" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left ms-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>