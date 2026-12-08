<?php
session_start();
include 'connection.php';

if (!isset($conn) || $conn === false) {
    die("FATAL ERROR: Koneksi ke database gagal.");
}

$currentPage = basename($_SERVER['PHP_SELF']);
if (empty($currentPage)) {
    $currentPage = 'index.php';
}

// Jika sudah login sebagai member, langsung lempar ke home.php
if (isset($_SESSION['id_member'])) {
    header("Location: home.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Foto - Booking Jasa Fotografer Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #198754;
            /* Hijau Fotografi */
            --secondary-color: #1a202c;
        }

        body {
            background-color: #f8f9fa;
        }

        /* HERO SECTION (Background Kamera) */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.85)), url('https://images.unsplash.com/photo-1516035069371-29a1b244cc32?q=80&w=2500&auto=format&fit=crop') no-repeat center center;
            background-size: cover;
            min-height: 90vh;
            background-attachment: fixed;
            color: white;
            display: flex;
            align-items: center;
            text-align: center;
            padding-top: 80px;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
        }

        /* FEATURE CARDS */
        .feature-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .card-feature:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        /* FOOTER */
        .footer {
            background-color: var(--secondary-color);
            color: #ccc;
        }
    </style>
</head>

<body class="bg-light">

    <!-- NAVBAR (Menggunakan include agar rapi dan sinkron dengan halaman lain) -->
    <?php include 'navbar.php'; ?>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h1 class="hero-title">
                        Abadikan Momen <span class="text-success">Spesial</span> Anda.
                    </h1>
                    <p class="lead text-white-50 mt-4 mb-5">
                        Layanan fotografer profesional untuk Wedding, Pranikah, Wisuda, dan berbagai acara lainnya. Dapatkan hasil foto terbaik bersama kami.
                    </p>

                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <button class="btn btn-success btn-lg px-4 py-3 fw-bold shadow-lg rounded-pill" data-bs-toggle="modal" data-bs-target="#registerBiasaModal">
                            <i class="fas fa-user-plus me-2"></i> Daftar Akun Biasa
                        </button>
                        <button class="btn btn-warning btn-lg px-4 py-3 fw-bold shadow-lg rounded-pill text-dark" data-bs-toggle="modal" data-bs-target="#registerModal">
                            <i class="fas fa-crown me-2"></i> Daftar Member (Diskon)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION KEUNGGULAN -->
    <section class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold text-secondary">Kenapa Memilih Studio Foto Kami?</h2>
            <div class="row text-center">

                <div class="col-md-4 mb-4">
                    <div class="card card-feature p-4 border-0 shadow-sm h-100">
                        <i class="fas fa-user-tie feature-icon"></i>
                        <h5 class="fw-bold">Fotografer Berpengalaman</h5>
                        <p class="text-muted">Tim fotografer profesional yang siap mengabadikan momen berharga Anda dengan hasil terbaik.</p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card card-feature p-4 border-0 shadow-sm h-100">
                        <i class="fas fa-medal feature-icon"></i>
                        <h5 class="fw-bold">Hasil Berkualitas</h5>
                        <p class="text-muted">Editing warna premium, tajam, dan siap dipajang di rumah atau media sosial Anda.</p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card card-feature p-4 border-0 shadow-sm h-100">
                        <i class="fas fa-calendar-check feature-icon"></i>
                        <h5 class="fw-bold">Jadwal Terjamin</h5>
                        <p class="text-muted">Sistem booking online memastikan jadwal fotografer tidak bentrok. Cepat dan transparan.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- MODAL-MODAL (LOGIN & DAFTAR) -->
    <!-- ========================================== -->

    <!-- 1. MODAL LOGIN -->
    <div class="modal fade" id="loginModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title"><i class="fas fa-sign-in-alt me-2"></i> Login Pengguna</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="login_process.php" method="POST">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password_login" class="form-control" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password_login"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>
                        <small class="text-muted">Login admin? <a href="login-admin.php">Klik di sini</a></small>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button class="btn btn-primary" type="submit">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 2. MODAL DAFTAR MEMBER -->
    <div class="modal fade" id="registerModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-crown me-2"></i> Daftar Member Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="register_process.php" method="POST">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password_member" class="form-control" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password_member"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>
                        <input type="hidden" name="status_akun" value="Member">
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button class="btn btn-warning fw-bold" type="submit">Daftar Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 3. MODAL DAFTAR BIASA -->
    <div class="modal fade" id="registerBiasaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i> Daftar Akun Biasa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="register_process.php" autocomplete="off">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan alamat email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password_biasa" class="form-control" placeholder="Masukkan password" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password_biasa"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>
                        <input type="hidden" name="status_akun" value="Biasa">
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-success fw-bold">Daftar Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> Studio Foto. All rights reserved.</p>
            <p class="small">Layanan booking fotografer profesional untuk momen tak terlupakan.</p>
        </div>
    </footer>

    <!-- SCRIPT BOOTSTRAP & FITUR LIHAT PASSWORD -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.toggle-password').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.target);
                const showPassword = input.type === 'password';
                input.type = showPassword ? 'text' : 'password';
                button.innerHTML = showPassword ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
            });
        });
    </script>
</body>

</html>