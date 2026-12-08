<?php
session_start();
include 'cek-login.php';

// Simulasi keranjang menggunakan session (array)
$keranjang = $_SESSION['keranjang'] ?? [];

// Tambah item ke keranjang (dari form atau link)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    $item = [
        'lapangan' => htmlspecialchars($_POST['lapangan']),
        'tanggal' => $_POST['tanggal'],
        'waktu' => $_POST['waktu'],
        'durasi' => intval($_POST['durasi']),
        'harga' => floatval($_POST['harga']),
        'total' => floatval($_POST['harga']) * intval($_POST['durasi'])
    ];
    $keranjang[] = $item;
    $_SESSION['keranjang'] = $keranjang;
    header("Location: keranjang-booking.php");
    exit();
}

// Hapus item
if (isset($_GET['remove'])) {
    $index = intval($_GET['remove']);
    unset($keranjang[$index]);
    $_SESSION['keranjang'] = array_values($keranjang);
    header("Location: keranjang-booking.php");
    exit();
}

// Hitung total
$totalKeseluruhan = array_sum(array_column($keranjang, 'total'));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Booking - Profesional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold"><i class="fas fa-shopping-cart"></i> Keranjang Booking</h1>
            <p class="lead">Kelola item booking Anda sebelum checkout.</p>
        </div>
    </section>
    <div class="container my-5">
        <?php if (empty($keranjang)): ?>
            <div class="alert alert-warning text-center">
                <i class="fas fa-shopping-cart"></i> Keranjang kosong. <a href="booking.php">Tambah booking!</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr><th>Lapangan</th><th>Tanggal</th><th>Waktu</th><th>Durasi</th><th>Harga/Jam</th><th>Total</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($keranjang as $index => $item): ?>
                            <tr>
                                <td><?php echo $item['lapangan']; ?></td>
                                <td><?php echo $item['tanggal']; ?></td>
                                <td><?php echo $item['waktu']; ?></td>
                                <td><?php echo $item['durasi']; ?> jam</td>
                                <td>Rp <?php echo number_format($item['harga']); ?></td>
                                <td>Rp <?php echo number_format($item['total']); ?></td>
                                <td><a href="?remove=<?php echo $index; ?>" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-end">
                <h4>Total Keseluruhan: Rp <?php echo number_format($totalKeseluruhan); ?></h4>
                <a href="prosesBooking.php?checkout=1" class="btn btn-success btn-lg"><i class="fas fa-credit-card"></i> Checkout & Bayar</a>
            </div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>