<?php
session_start();
include 'connection.php';

// Pastikan user login
if (!isset($_SESSION['id_member'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='index.php';</script>";
    exit;
}

$id_member = $_SESSION['id_member'];

// Query untuk menampilkan semua status transaksi
$query = "SELECT b.*, l.namaLapangan
          FROM tbooking b
          LEFT JOIN tlapangan l ON b.kdLapangan = l.kdLapangan
          WHERE b.id_member = ?
          ORDER BY b.tanggal_boking DESC, b.kdJam ASC";
          
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $id_member);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History Transaksi - Sport Arena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
    <style>
        body { background-color: #f8f9fa; }
        .history-card { border-left: 5px solid #0d6efd; border-radius: .5rem; }
        .table-primary-header { background-color: #0d6efd; color: white; border-bottom: 2px solid #0a58ca; }
        .table-hover > tbody > tr:hover { --bs-table-accent-bg: var(--bs-primary-bg-subtle); color: #0d6efd; }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-12"> 
            <div class="card shadow-lg history-card">
                <div class="card-header bg-primary text-white p-4">
                    <h4 class="mb-0"><i class="fas fa-history me-2"></i> History Transaksi Booking</h4>
                </div>
                
                <div class="card-body">
                    <p class="lead text-muted">Berikut adalah riwayat transaksi booking lapangan Anda.</p>
                    
                    <div class="table-responsive mt-4">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-primary-header">
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>No Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Lapangan</th>
                                    <th class="text-center">Jam</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if(mysqli_num_rows($result) > 0): ?>
                                <?php $no = 1; ?>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td class="text-center fw-bold"><?= $no++; ?></td>
                                        <td><strong class="text-secondary font-monospace"><?= htmlspecialchars($row['noInvoice']); ?></strong></td>
                                        <td><?= date('d-m-Y', strtotime($row['tanggal_boking'])); ?></td>
                                        <td>
                                            <?= htmlspecialchars($row['namaLapangan'] ?? $row['kdLapangan']); ?> 
                                        </td>
                                        <td class="text-center fw-bold"><?= substr(htmlspecialchars($row['kdJam']), 0, 5); ?></td>
                                    
                                        <td class="text-center">
                                            <?php if ($row['statusBayar'] == 'Disetujui' || $row['statusBayar'] == 'Lunas'): ?>
                                                <span class="badge bg-success py-2 px-3"><i class="fas fa-check-circle me-1"></i> Lunas</span>
                                            <?php elseif ($row['statusBayar'] == 'Ditolak'): ?>
                                                <span class="badge bg-danger py-2 px-3"><i class="fas fa-times-circle me-1"></i> Ditolak</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark py-2 px-3"><i class="fas fa-clock me-1"></i> Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        
                                        <td class="d-flex justify-content-center gap-2">
                                            <a href="cetak_invoice.php?noInvoice=<?= urlencode($row['noInvoice']); ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Cetak Invoice">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            <a href="cetak_word.php?noInvoice=<?= urlencode($row['noInvoice']); ?>" class="btn btn-sm btn-outline-success" title="Download Word">
                                                <i class="fas fa-file-word"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center p-5 text-muted">Belum ada data transaksi.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="card-footer text-end bg-light p-3">
                    <a href="home.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>