<?php
session_start();
include 'connection.php';

// Pastikan user login
if (!isset($_SESSION['id_member'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='index.php';</script>";
    exit;
}

// Menggunakan prepared statement untuk keamanan (disarankan)
$id_member = $_SESSION['id_member'];

// Ambil data jadwal (HANYA YANG SUDAH LUNAS DAN DISETUJUI)
$query = "SELECT 
            tb.tanggal_boking,
            tb.kdJam,
            tb.jumlahJam,
            tb.kdLapangan,
            tl.namaLapangan
          FROM tbooking tb
          LEFT JOIN tlapangan tl ON tb.kdLapangan = tl.kdLapangan
          WHERE tb.id_member = ? 
            AND tb.statusBayar = 'Disetujui'
          ORDER BY tb.tanggal_boking DESC, tb.kdJam ASC";

// Inisialisasi prepared statement
$stmt = mysqli_prepare($conn, $query);
if ($stmt === false) {
    die("Gagal menyiapkan query: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "s", $id_member);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    die("Query database gagal: " . mysqli_error($conn));
}


?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Lapangan - Sport Arena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Gaya Profesional dan Bersih */
        body {
            background-color: #f0f2f5;
        }

        .hero-section {
            background-color: #ffffff;
            border-bottom: 3px solid #e9ecef;
            padding: 80px 0;
        }

        .card {
            border-radius: 30px;
        }

        .card-header {
            border-top-left-radius: 30px !important;
            border-top-right-radius: 15px !important;
            background-color: #007bff !important;
            /* Biru Primer */
        }

        .table thead th {
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.05rem;
        }
    </style>
</head>

<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <section class="hero-section">
        <div class="container text-center py-5">
            <h1 class="display-4 fw-bold text-dark"><i class=""></i> Jadwal Sewa Terkonfirmasi</h1>
            <p class="lead text-muted">Daftar lengkap waktu dan lapangan yang pembayarannya telah Lunas dan Disetujui.</p>
        </div>
    </section>
    <div class="container my-5">
        <div class="card shadow border-0">
            <div class="card-header text-white p-3">
                <h5 class="mb-0">
                    <i class="fas fa-clock me-1"></i> Data Jadwal Sewa
                </h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Tanggal Sewa</th>
                                <th>Jam Mulai</th>
                                <th>Durasi</th>
                                <th>Lapangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?= date('d M Y', strtotime($row['tanggal_boking'])); ?></td>
                                        <td><span class="badge bg-dark"><?= substr(htmlspecialchars($row['kdJam']), 0, 5); ?></span></td>
                                        <td><span class="badge bg-primary"><?= htmlspecialchars($row['jumlahJam']); ?> Jam</span></td>
                                        <td class="text-start">
                                            <i class="fas fa-feather me-2 text-success"></i>
                                            <?= htmlspecialchars($row['namaLapangan'] ?? $row['kdLapangan']); ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center p-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p class="mb-0">Tidak ada jadwal booking yang telah Lunas dan Disetujui saat ini.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>