<?php
session_start();
include 'connection.php';

// Pastikan user login
if (!isset($_SESSION['id_member'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='index.php';</script>";
    exit;
}

$id_member = $_SESSION['id_member'];

// Ambil data booking user
$query = mysqli_query($conn, "
    SELECT * FROM tbooking 
    WHERE id_member = '$id_member'
    ORDER BY tanggal_boking DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <h3 class="mb-4 text-center">💳 Daftar Pembayaran Anda</h3>

        <div class="card bg-secondary text-white shadow">
            <div class="card-body">

                <table class="table table-dark table-hover table-bordered text-center align-middle">
                    <thead>
                        <tr>
                            <th>No Invoice</th>
                            <th>Tanggal Booking</th>
                            <th>Total Bayar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {

                                $status = $row['status'] ?? 'Belum Bayar';

                                echo "<tr>";
                                echo "<td>{$row['noInvoice']}</td>";
                                echo "<td>{$row['tanggal_boking']}</td>";
                                echo "<td>Rp " . number_format($row['totalBayar'], 0, ',', '.') . "</td>";

                                // STATUS
                                if ($status == "Lunas") {
                                    echo "<td><span class='badge bg-success'>Lunas</span></td>";
                                } else if ($status == "Menunggu Konfirmasi") {
                                    echo "<td><span class='badge bg-warning text-dark'>Menunggu Konfirmasi</span></td>";
                                } else {
                                    echo "<td><span class='badge bg-danger'>Belum Bayar</span></td>";
                                }

                                // Tombol aksi
                                echo "<td>";

                                if ($status == "Belum Bayar") {
                                    echo "<a href='pembayaran.php?inv={$row['noInvoice']}' class='btn btn-primary btn-sm'>
                                            Bayar Sekarang
                                          </a>";
                                } 
                                else {
                                    echo "<a href='invoice.php?inv={$row['noInvoice']}' class='btn btn-success btn-sm'>
                                            Lihat Invoice
                                          </a>";
                                }

                                echo "</td>";
                                echo "</tr>";
                            }

                        } else {
                            echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada data booking.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>

</body>
</html>
