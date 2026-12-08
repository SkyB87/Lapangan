<?php
session_start();
include 'connection.php';

// Pastikan user login
if (!isset($_SESSION['id_member'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='index.php';</script>";
    exit;
}

$session_user = $_SESSION['id_member'];

// QUERY UTAMA: Mencari berdasarkan ID angka ATAU Username member yang sedang login
// Menggunakan LOWER dan TRIM agar pencarian status 'lunas' & 'disetujui' lebih aman dari typo spasi/kapitalisasi
$query = "SELECT 
            tb.tanggal_boking,
            tb.kdJam,
            tb.jumlahJam,
            tb.kdLapangan,
            tl.namaLapangan
          FROM tbooking tb
          LEFT JOIN tlapangan tl ON LOWER(TRIM(tb.kdLapangan)) = LOWER(TRIM(tl.kdLapangan))
          LEFT JOIN tmember tm ON tb.id_member = tm.id_member
          WHERE (tb.id_member = ? OR tm.username = ?) 
            AND LOWER(TRIM(tb.statusBayar)) = 'lunas' 
            AND LOWER(TRIM(tb.statusVerifikasi)) = 'disetujui'
          ORDER BY tb.tanggal_boking DESC, tb.kdJam ASC";

// Inisialisasi prepared statement
$stmt = mysqli_prepare($conn, $query);
if ($stmt === false) {
    die("Gagal menyiapkan query: " . mysqli_error($conn));
}

// Mengikat parameter dua kali (untuk klausa OR: id_member atau username)
mysqli_stmt_bind_param($stmt, "ss", $session_user, $session_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    die("Query database gagal: " . mysqli_error($conn));
}

// Fungsi Helper untuk Ikon Lapangan Berdasarkan Jenis
function getLapanganIcon($jenis_lapangan) {
    $jenis_lapangan = strtolower($jenis_lapangan ?? '');
    if (strpos($jenis_lapangan, 'bulu') !== false || strpos($jenis_lapangan, 'badminton') !== false) {
        return '<i class="fas fa-table-tennis-tennis me-2 text-success"></i>';
    } elseif (strpos($jenis_lapangan, 'futsal') !== false) {
        return '<i class="fas fa-futsal me-2 text-primary"></i>';
    } elseif (strpos($jenis_lapangan, 'basket') !== false) {
        return '<i class="fas fa-basketball-ball me-2 text-warning"></i>';
    }
    return '<i class="fas fa-star me-2 text-secondary"></i>'; // Default ikon jika jenis tidak diketahui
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
        body { background-color: #f0f2f5; }
        .hero-section { background-color: #ffffff; border-bottom: 1px solid #e9ecef; }
        .card { border-radius: 15px; }
        .card-header { 
            border-top-left-radius: 15px !important;
            border-top-right-radius: 15px !important;
            background-color: #198754 !important; /* Hijau sukses menandakan jadwal approved */
        }
        .table thead th {
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.05rem;
        }
    </style>
</head>

<body class="bg-light">

<?php 
// Memastikan navbar.php ikut termuat, sesuaikan nama filenya jika berbeda
if(file_exists('navbar.php')) {
    include 'navbar.php'; 
}
?>

<section class="hero-section">
    <div class="container text-center py-5">
        <h1 class="display-4 fw-bold text-dark"><i class="fas fa-calendar-check text-success me-2"></i> Jadwal Sewa Terkonfirmasi</h1>
        <p class="lead text-muted">Daftar lengkap waktu dan lapangan Anda yang telah berstatus Lunas dan Disetujui Admin.</p>
    </div>
</section>

<div class="container my-5">
    <div class="card shadow border-0">
        <div class="card-header text-white p-3">
            <h5 class="mb-0">
                <i class="fas fa-clock me-1"></i> Jadwal Bermain Anda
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
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($row['tanggal_boking'])); ?></td>
                                <td><span class="badge bg-dark"><?= substr(htmlspecialchars($row['kdJam']), 0, 5); ?> WIB</span></td>
                                <td><span class="badge bg-primary"><?= htmlspecialchars($row['jumlahJam']); ?> Jam</span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center p-5 text-muted">
                                <i class="fas fa-calendar-times fa-3x mb-3 text-secondary"></i>
                                <p class="mb-0 fw-bold">Tidak ada jadwal booking yang aktif.</p>
                                <small>Pastikan transaksi Anda sudah berstatus 'Lunas' dan telah diverifikasi 'Disetujui' oleh Admin.</small>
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