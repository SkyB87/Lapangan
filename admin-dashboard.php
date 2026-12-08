<?php
session_start();
include 'connection.php';

$queryOmset = mysqli_query($conn, "
    SELECT SUM(totalBayar) as total_omset 
    FROM tbooking 
    WHERE statusBayar = 'Disetujui' 
    AND DATE(tanggal_boking) = CURDATE()
");

$dataOmset = mysqli_fetch_assoc($queryOmset);
$omsetHariIni = $dataOmset['total_omset'] ?? 0;

// Pastikan variabel $conn sudah terdefinisi dan koneksi berhasil
if (!isset($conn) || $conn === false) {
    die("FATAL ERROR: Variabel koneksi (\$conn) tidak ditemukan atau koneksi gagal.");
}

// Cek apakah admin sudah login (opsional, sesuaikan dengan sistem login Anda)
if (!isset($_SESSION['admin'])) {
    // header("Location: login-admin.php");
    // exit;
}

// Hitung statistik
$totalTransaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tbooking"))['total'];
$lunas = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tbooking WHERE statusBayar = 'Disetujui'"))['total'];

// PERBAIKAN 1: Hitung pending yang mencakup 'Pending' DAN 'Menunggu Konfirmasi'
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tbooking WHERE statusBayar IN ('Pending', 'Menunggu Konfirmasi')"))['total'];
$ditolak = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tbooking WHERE statusBayar = 'Ditolak'"))['total'];

// Ambil transaksi terbaru (limit 10)
$query = mysqli_query($conn, "
    SELECT b.*, m.nama AS namaMember, l.namaLapangan
    FROM tbooking b
    LEFT JOIN tmember m ON b.id_member = m.id_member
    LEFT JOIN tlapangan l ON b.kdLapangan = l.kdLapangan
    ORDER BY b.id_booking DESC
    LIMIT 10
");

// Simpan jumlah baris yang didapat untuk ditampilkan di judul
$jumlahTransaksiTampil = mysqli_num_rows($query);

// Fungsi pembantu untuk badge status
function getStatusBadge($status)
{
    switch ($status) {
        case 'Disetujui':
            return '<span class="badge text-bg-success"><i class="fas fa-check-circle"></i> Lunas</span>';
        case 'Pending':
        case 'Menunggu Konfirmasi': // PERBAIKAN 2: Menggabungkan Pending & Menunggu Konfirmasi
            return '<span class="badge text-bg-warning text-dark"><i class="fas fa-clock"></i> Pending</span>';
        case 'Ditolak':
            return '<span class="badge text-bg-danger"><i class="fas fa-times-circle"></i> Ditolak</span>';
        case 'Belum Bayar':
            return '<span class="badge text-bg-secondary"><i class="fas fa-info-circle"></i> Belum Bayar</span>';
        default:
            return '<span class="badge text-bg-secondary">' . htmlspecialchars($status) . '</span>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Panel Kontrol</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Desain Modern */
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --background-color: #f4f6f9;
        }

        body {
            background-color: var(--background-color);
        }

        .navbar-custom {
            background-color: var(--primary-color);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .stat-card .card-body {
            display: flex;
            align-items: center;
            padding: 1.5rem;
        }

        .stat-card .icon-box {
            font-size: 2.5rem;
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            margin-right: 1rem;
        }

        .stat-card .text-content {
            flex-grow: 1;
        }

        .stat-card .display-6 {
            font-size: 2.2rem;
            font-weight: 700;
            line-height: 1;
        }

        .card-header-table {
            background-color: #e9ecef;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
        }

        .table thead th {
            font-weight: 600;
            color: var(--secondary-color);
            border-bottom: 2px solid var(--primary-color);
        }

        /* HAPUS: Coret/line-through pada Total Bayar Ditolak/Nol */
        .total-bayar-nol {
            color: #dc3545 !important;
            /* Warna merah */
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container-fluid container">
            <a class="navbar-brand" href="#"><i class="fas fa-dice me-2"></i> BOOKING CENTER PANEL </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="admin-verifikasi.php">
                            <i class="fas fa-bell"></i>
                            <?php if ($pending > 0): ?>
                                <span class="badge text-bg-warning ms-1"><?php echo $pending; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="mb-4 text-dark"><i class="fas fa-tachometer-alt me-2"></i> Dashboard Administrasi</h1>

        <div class="row mb-5">

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card stat-card border-start border-info border-5">
                    <div class="card-body">
                        <div class="icon-box bg-info text-white">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="text-content">
                            <div class="text-muted text-uppercase small">Omset Hari Ini</div>
                            <div class="display-6 text-info">
                                <small style="font-size: 1rem;">Rp</small>
                                <?php echo number_format($omsetHariIni, 0, ',', '.'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card stat-card border-start border-primary border-5">
                    <div class="card-body">
                        <div class="icon-box bg-primary text-white">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="text-content">
                            <div class="text-muted text-uppercase small">Total Transaksi</div>
                            <div class="display-6 text-primary"><?php echo $totalTransaksi; ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card stat-card border-start border-success border-5">
                    <div class="card-body">
                        <a href="admin-verifikasi.php?filter=Disetujui" class="text-decoration-none text-dark d-flex w-100">
                            <div class="icon-box bg-success text-white">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="text-content">
                                <div class="text-muted text-uppercase small">Transaksi Lunas</div>
                                <div class="display-6 text-success"><?php echo $lunas; ?></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card stat-card border-start border-danger border-5">
                    <div class="card-body">
                        <a href="admin-verifikasi.php?filter=Ditolak" class="text-decoration-none text-dark d-flex w-100">
                            <div class="icon-box bg-danger text-white">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div class="text-content">
                                <div class="text-muted text-uppercase small">Transaksi Ditolak</div>
                                <div class="display-6 text-danger"><?php echo $ditolak; ?></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-lg">
            <div class="card-header card-header-table p-3">
                <!-- PERBAIKAN 3: Judul otomatis menyesuaikan jumlah data yang ditarik -->
                <h5 class="mb-0 text-dark">
                    <i class="fas fa-history me-2"></i>
                    <?php echo $jumlahTransaksiTampil; ?> Transaksi Terbaru
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="py-3">Invoice</th>
                                <th class="py-3">Pemain</th>
                                <th class="py-3">Lapangan</th>
                                <th class="py-3">Total Bayar</th>
                                <th class="py-3">Status Verifikasi</th>
                                <th class="py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($query) > 0): ?>
                                <?php while ($d = mysqli_fetch_assoc($query)) : ?>
                                    <tr>
                                        <td><span class="fw-bold text-primary">#<?php echo $d['noInvoice']; ?></span></td>
                                        <td><?php echo $d['namaMember']; ?></td>
                                        <td><?php echo $d['namaLapangan']; ?></td>

                                        <td>
                                            <?php
                                            $displayTotal = $d['totalBayar'];
                                            $classTotal = 'text-success';

                                            if ($d['statusBayar'] == 'Ditolak') {
                                                // Jika ditolak, tampilkan Rp 0 dan gunakan class total-bayar-nol (tanpa coret)
                                                $displayTotal = 0;
                                                $classTotal = 'total-bayar-nol';
                                            }
                                            ?>
                                            <span class="fw-bold <?php echo $classTotal; ?>">
                                                Rp <?php echo number_format($displayTotal, 0, ',', '.'); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?php echo getStatusBadge($d['statusBayar']); ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($d['statusBayar'] == 'Pending' || $d['statusBayar'] == 'Menunggu Konfirmasi'): ?>
                                                <a href="admin-verifikasi.php?filter=Pending" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-eye me-1"></i> Proses Verifikasi
                                                </a>
                                            <?php else: ?>
                                                <a href="admin-verifikasi.php?filter=<?php echo $d['statusBayar']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-search me-1"></i> Detail
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted p-4">
                                        <i class="fas fa-box-open fa-2x mb-2"></i>
                                        <p class="mb-0">Belum ada data transaksi yang tercatat.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-end p-3 bg-light">
                <a href="admin-verifikasi.php?filter=all" class="btn btn-outline-secondary btn-sm">
                    Lihat Semua Transaksi <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>