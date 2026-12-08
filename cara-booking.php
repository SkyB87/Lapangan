<?php
session_start();
// include 'connection.php'; // Opsional
// Cek status login
$is_logged_in = isset($_SESSION['id_member']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cara Booking - GOR TRIJAYA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* Variabel Warna */
        :root {
            --primary-color: #0d6efd;
            /* Biru Bootstrap */
            --secondary-color: #1a202c;
            /* Biru tua / Abu gelap */
            --success-color: #198754;
        }

        /* Styling Navbar */
        .navbar {
            background-color: var(--secondary-color) !important;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--primary-color) !important;
        }

        /* Hero Section Styling */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), #0b5ed7);
            color: white;
            padding: 80px 0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Styling for Steps (The "Keren Bagus" part) */
        .steps-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .step-card {
            display: flex;
            align-items: flex-start;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 5px solid var(--primary-color);
            border-radius: 8px;
            background-color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .step-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-right: 20px;
            min-width: 40px;
            text-align: center;
        }

        .step-content h5 {
            margin-bottom: 5px;
            font-size: 1.3rem;
            color: var(--secondary-color);
        }

        .step-content p {
            color: #6c757d;
            /* text-secondary */
        }
    </style>
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class=""></i> GOR TRIJAYA
            </a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="cara-booking.php">Cara Booking</a>
                    </li>
                    <?php if ($is_logged_in): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="list_pembayaran.php">Pembayaran</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <?php if (!isset($_SESSION['nama'])): ?>
                    <?php else: ?>
                        <li class="nav-item mx-2 d-flex align-items-center text-white">
                            <i class="fas fa-user me-1"></i> Halo, <b class="ms-1"><?= $_SESSION['nama'] ?></b>
                        </li>
                        <li class="nav-item">
                            <a href="logout.php" class="btn btn-danger">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-3 fw-bolder"><i class="fas fa-question-circle me-2"></i> Panduan Booking</h1>
            <p class="lead mt-3">Ikuti alur berikut dari pendaftaran akun sampai lapangan siap digunakan.</p>
        </div>
    </section>

    <div class="container my-5">
        <div class="steps-container">

            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h5 class="fw-bold text-primary">Buka Halaman Home</h5>
                    <p class="mb-0 text-secondary">Buka halaman Home GOR TRIJAYA. Dari halaman ini Anda dapat melihat informasi dan memilih menu Daftar untuk membuat akun baru.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h5 class="fw-bold text-primary">Registrasi Akun</h5>
                    <p class="mb-0 text-secondary">Isi formulir pendaftaran dengan data yang diminta, seperti nama, email, dan kata sandi. Periksa kembali data Anda, lalu kirim formulir hingga pendaftaran berhasil.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h5 class="fw-bold text-primary">Login ke Akun</h5>
                    <p class="mb-0 text-secondary">Kembali ke Home, masukkan email dan kata sandi akun yang sudah didaftarkan, lalu login. Setelah berhasil masuk, nama akun Anda akan tampil pada halaman.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">4</div>
                <div class="step-content">
                    <h5 class="fw-bold text-primary">Pilih Lapangan dan Jadwal</h5>
                    <p class="mb-0 text-secondary">Buka menu Booking, pilih jenis lapangan, tanggal, waktu mulai, dan durasi sewa. Periksa ketersediaan serta rincian pesanan sebelum mengonfirmasi booking.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">5</div>
                <div class="step-content">
                    <h5 class="fw-bold text-primary">Bayar dan Kirim Bukti</h5>
                    <p class="mb-0 text-secondary">Setelah booking dibuat, catat nomor invoice dan total tagihan. Bayar menggunakan metode yang tersedia (termasuk QRIS bila ditampilkan), lalu unggah atau kirim bukti pembayaran melalui menu Pembayaran sesuai petunjuk.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">6</div>
                <div class="step-content">
                    <h5 class="fw-bold text-primary">Tunggu Verifikasi, lalu Main</h5>
                    <p class="mb-0 text-secondary">Pantau status pesanan pada menu Pembayaran. Setelah pembayaran diverifikasi dan status booking dinyatakan Lunas, datang sesuai jadwal dan gunakan lapangan yang telah dipesan.</p>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-10 mx-auto">
                <div class="alert alert-warning border-0 shadow-sm" role="alert">
                    <h5 class="alert-heading text-dark"><i class="fas fa-exclamation-triangle me-2"></i> Perhatian Penting</h5>
                    <p class="mb-0 small text-dark">
                        Pastikan Anda menyelesaikan pembayaran dalam waktu 30 menit setelah booking dibuat, atau pesanan Anda akan otomatis Hangus dan lapangan akan tersedia kembali.
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="index.php" class="btn btn-outline-secondary btn-lg me-3"><i class="fas fa-arrow-left me-2"></i> Kembali ke Home</a>

            <?php if ($is_logged_in): ?>
                <a href="booking.php" class="btn btn-success btn-lg"><i class="fas fa-calendar-plus me-2"></i> Booking Lapangan Sekarang</a>
            <?php else: ?>
                <a href="#" class="btn btn-success btn-lg"
                    data-bs-toggle="modal" data-bs-target="#loginRequiredModal">
                    <i class="fas fa-calendar-plus me-2"></i> Booking Lapangan Sekarang
                </a>
            <?php endif; ?>

        </div>

    </div>

    <div class="modal fade" id="loginRequiredModal" tabindex="-1" aria-labelledby="loginRequiredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">

                <div class="modal-header bg-danger text-white border-0">
                    <h5 class="modal-title" id="loginRequiredModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i> Akses Dibatasi
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body text-center p-4">
                    <i class="fas fa-user-lock fa-4x mb-3 text-danger"></i>
                    <h4 class="mb-3 fw-bold text-dark">Silakan Login Terlebih Dahulu!</h4>
                    <p class="text-muted">
                        Anda harus masuk ke akun Anda untuk dapat melakukan proses pemesanan lapangan.
                    </p>
                </div>

                <div class="modal-footer justify-content-center border-0 bg-light">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                        Tutup
                    </button>

                    <a href="index.php" class="btn btn-primary px-4 shadow-sm">
                        <i class="fas fa-sign-in-alt me-1"></i> Pergi ke Halaman Login
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>