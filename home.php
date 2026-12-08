<?php
session_start();
// Tidak ada proses khusus di sini, hanya halaman home
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Booking Lapangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- TAMBAHAN: Library AOS CSS untuk Animasi -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">

    <style>
        /* Latar belakang foto lapangan hijau dengan overlay gelap untuk kontras */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('image/168888208726905.image_cropper_1688882076172_middle.jpg') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            /* Efek parallax untuk kesan profesional */
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }

        .hero-section p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
        }

        .btn-booking {
            background: linear-gradient(45deg, #007bff, #0056b3);
            border: none;
            padding: 15px 30px;
            font-size: 1.5rem;
            font-weight: bold;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
            transition: all 0.3s ease;
        }

        .btn-booking:hover {
            background: linear-gradient(45deg, #0056b3, #004085);
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
        }

        /* Body gelap untuk kesan konsisten */
        body {
            background-color: #121212;
            color: white;
        }

        /* Responsivitas untuk mobile */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.5rem;
            }

            .hero-section p {
                font-size: 1.1rem;
            }

            .btn-booking {
                padding: 12px 25px;
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <section class="hero-section">
        <div class="container">
            <!-- TAMBAHAN: Atribut data-aos pada H1 -->
            <h1 class="display-4 fw-bold" data-aos="fade-up" data-aos-duration="1000">
                <i class=""></i> Segera Daftarkan Tim Anda
            </h1>

            <!-- TAMBAHAN: Atribut data-aos pada P dengan delay (jeda) 300ms -->
            <p class="lead" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                Temukan lapangan impian Anda dengan harga terjangkau. Klik tombol di bawah untuk mulai booking!
            </p>

            <!-- TAMBAHAN: Atribut data-aos="zoom-in" pada tombol dengan delay 600ms -->
            <a href="booking.php" class="btn btn-booking text-white" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="600">
                <i class="fas fa-calendar-check"></i> Booking Sekarang
            </a>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="jav.js"></script>

    <!-- TAMBAHAN: Library AOS JS & Inisialisasi -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inisialisasi AOS
        AOS.init({
            once: true, // Animasi hanya berjalan 1x saat halaman dimuat/di-scroll
            offset: 50, // Jarak mulai animasi
        });
    </script>
</body>

</html>