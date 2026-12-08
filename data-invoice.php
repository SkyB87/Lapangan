<?php
session_start();
include 'cek-login.php';
include 'connection.php';

$result = $conn->query("SELECT * FROM tboking WHERE username='{$_SESSION['username']}' ORDER BY id DESC");

?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Invoice - Profesional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold"><i class="fas fa-file-invoice"></i> Data Invoice Anda</h1>
            <p class="lead">Lihat dan kelola semua invoice booking Anda di sini.</p>
        </div>
    </section>
    <div class="container my-5">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr><th>No Invoice</th><th>Lapangan</th><th>Tanggal</th><th>Total Bayar</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['noInvoice']; ?></td>
                            <td><?php echo $row['lapangan']; ?></td>
                            <td><?php echo $row['tanggal']; ?></td>
                            <td>Rp <?php echo number_format($row['totalBayar']); ?></td>
                            <td><span class="badge bg-<?php echo $row['statusBayar'] == 'Lunas' ? 'success' : 'warning'; ?>"><?php echo $row['statusBayar']; ?></span></td>
                            <td><a href="cetak-transaksi.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary"><i class="fas fa-print"></i> Cetak</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>