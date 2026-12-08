<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Lapangan - GOR TRIJAYA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .card-lapangan-keren {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            background-color: #ffffff;
        }

        .card-lapangan-keren:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .card-lapangan-keren img {
            height: 250px;
            object-fit: cover;
            transition: transform 0.6s ease-in-out;
        }

        .card-lapangan-keren:hover img {
            transform: scale(1.05);
        }

        .card-body-keren {
            padding: 30px;
        }

        .card-body-keren h3 {
            padding-bottom: 12px;
            margin-bottom: 20px;
            border-bottom: 3px solid;
            font-weight: 700;
            font-size: 1.8rem;
        }

        .facility-list {
            list-style: none;
            padding-left: 0;
            margin-top: 15px;
        }

        .facility-list li {
            margin-bottom: 10px;
            font-size: 0.95rem;
            color: #495057;
        }

        .facility-list i {
            color: #198754;
            margin-right: 10px;
            width: 20px;
            font-size: 1.1rem;
        }

        .card-body-keren strong,
        .card-body-keren label {
            margin-top: 5px;
            display: block;
        }

        .price-tag-keren {
            font-size: 1.5rem;
            font-weight: 800;
            background-color: #e9ecef;
            padding: 10px 15px;
            border-radius: 8px;
            display: inline-block;
        }

        .btn-detail-keren {
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 10px;
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn-detail-keren:hover {
            transform: translateY(-2px);
        }

        .page-header {
            background-color: #0d6efd;
            color: white;
            padding: 90px 0;
            margin-bottom: 30px;
            border-radius: 0 0 10px 10px;
        }

        .card:hover {
            transform: translateY(-7px);
            transition: .3s ease;
        }

        .facility-list i {
            color: #198754;
        }

        .btn-detail {
            font-weight: bold;
        }

        /* ---------- Peraturan lapangan ---------- */
        .rules-wrap {
            background: #fff;
            border: 1px solid #e3e8ef;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, .05);
        }

        .rule-item {
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }

        .rule-icon {
            flex: 0 0 46px;
            height: 46px;
            border-radius: 12px;
            background: #e8f5e9;
            color: #198754;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .rule-item h5 {
            font-size: 1rem;
            font-weight: 700;
            margin: 0 0 4px;
            color: #0b2545;
        }

        .rule-item p {
            margin: 0;
            font-size: .92rem;
            color: #5b6676;
            line-height: 1.55;
        }

        .rules-note {
            margin-top: 28px;
            padding: 14px 18px;
            background: #fff8e1;
            border-left: 4px solid #ffc107;
            border-radius: 8px;
            font-size: .9rem;
            color: #5c4a00;
        }

        /* ---------- Kartu lokasi venue ---------- */
        .venue-card {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 22px 26px;
            background: #f3f4f6;
            border: 1px solid #e3e8ef;
            border-radius: 14px;
            text-decoration: none;
            color: inherit;
            transition: border-color .2s, box-shadow .2s;
        }

        .venue-card::before {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 60%;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 200' preserveAspectRatio='xMidYMid slice'%3E%3Cg fill='none' stroke-linecap='round'%3E%3Cpath d='M-10 160 L420 40' stroke='white' stroke-width='10'/%3E%3Cpath d='M130 -10 L270 210' stroke='white' stroke-width='8'/%3E%3Cpath d='M-10 70 L420 190' stroke='white' stroke-width='7'/%3E%3Cpath d='M310 -10 L370 210' stroke='white' stroke-width='6'/%3E%3Cpath d='M40 -10 L90 210' stroke='white' stroke-width='5'/%3E%3Cpath d='M-10 120 L420 100' stroke='%23e2e6eb' stroke-width='3'/%3E%3Cpath d='M200 -10 L230 210' stroke='%23e2e6eb' stroke-width='3'/%3E%3Cpath d='M-10 20 L420 150' stroke='%23e2e6eb' stroke-width='2'/%3E%3C/g%3E%3C/svg%3E") right center / cover no-repeat;
            -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 75%);
            mask-image: linear-gradient(to right, transparent 0%, #000 75%);
            pointer-events: none;
        }

        .venue-card>* {
            position: relative;
            z-index: 1;
        }

        .venue-card:hover {
            border-color: #198754;
            box-shadow: 0 6px 18px rgba(25, 135, 84, .12);
            color: inherit;
        }

        .venue-card h5 {
            font-weight: 700;
            color: #0b2545;
            margin: 0 0 6px;
        }

        .venue-card p {
            margin: 0;
            color: #38465a;
            line-height: 1.5;
        }

        .venue-map {
            flex: 0 0 auto;
            text-align: center;
            color: #198754;
            font-weight: 700;
            font-size: .95rem;
        }

        .venue-map i {
            display: block;
            font-size: 1.5rem;
            margin-bottom: 4px;
        }

        /* Kode untuk Background Halaman */
        body {
            /* Ganti 'image/bg-lapangan.jpg' dengan lokasi gambar Anda */
            background-image: url('image/168888208726905.image_cropper_1688882076172_middle.jpg');
            background-size: cover;
            /* Agar gambar memenuhi seluruh layar */
            background-position: center;
            /* Agar gambar berada di tengah */
            background-attachment: fixed;
            /* Agar gambar tidak ikut bergeser saat di-scroll */
            background-repeat: no-repeat;
        }

        /* Agar kartu-kartu lapangan tetap terbaca jelas di atas background */
        .card-lapangan-keren {
            background-color: rgba(255, 255, 255, 0.95);
            /* Putih dengan sedikit transparansi */
            backdrop-filter: blur(5px);
            /* Efek blur kaca (opsional, agar lebih modern) */
        }

        /* Agar card lokasi venue tetap terbaca */
        .venue-card {
            background-color: rgba(255, 255, 255, 0.9);
            /* Putih transparan */
            backdrop-filter: blur(5px);
        }
    </style>
</head>

<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <header class="page-header text-center">
        <div class="container">
            <h1 class="display-4 fw-bold"><i class="fas fa-chart-bar"></i> Deskripsi Lapangan </h1>
            <p class="lead">Detail fasilitas dan harga lapangan terbaik kami.</p>
        </div>
    </header>

    <!-- ========================================== -->
    <!-- BAGIAN LOKASI VENUE (DIPINDAHKAN KE ATAS)  -->
    <!-- ========================================== -->
    <section id="lokasi" class="mb-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <a href="https://maps.app.goo.gl/yafsfWXCQXFWAhfK6"
                        target="_blank" rel="noopener" class="venue-card">
                        <div>
                            <h5>Lokasi Venue</h5>
                            <p>GOR Badminton Trijaya, Jl. Sudamanik, Desa Lumpang,<br>
                                Kec. Parung Panjang, Kab. Bogor, Jawa Barat 16360</p>
                        </div>
                        <div class="venue-map">
                            <i class="fas fa-compass"></i>
                            Map
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================================== -->

    <div class="container my-5">
        <div class="row g-4 justify-content-center">

            <div class="col-xl-4 col-lg-4 col-md-6">
                <div class="card card-lapangan-keren h-100">
                    <img src="lapangana.jpg" class="card-img-top" alt="Lapangan A">

                    <div class="card-body-keren d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="text-success" style="border-bottom-color: #198754;">Lapangan A</h3>
                            <strong class="d-block mb-2">Harga Biasa</strong>

                            <div class="action-container-keren">
                                <span class="price-tag-keren mb-4 text-success" style="background-color: #e8f5e9;">Rp 30.000/Jam</span>
                                <strong class="d-block mb-2">Paket Member</strong>
                                <span class="price-tag-keren text-primary" style="background-color: #e8f5e9;">Rp 25.000/Jam</span>


                                <strong class="d-block mb-2">Fasilitas Termasuk:</strong>
                                <ul class="facility-list">
                                    <li><i class="fas fa-check-circle"></i> Karpet Berbahan Vinyl</li>
                                    <li><i class="fas fa-check-circle"></i> Net Kuat dan Stabil</li>
                                    <li><i class="fas fa-check-circle"></i> Pencahayaan Merata</li>
                                    <li><i class="fas fa-check-circle"></i> Ruang Tunggu Nyaman</li>
                                </ul>
                            </div>


                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-6">
                <div class="card card-lapangan-keren h-100">
                    <img src="lapanganb.jpg" class="card-img-top" alt="Lapangan B">

                    <div class="card-body-keren d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="text-success" style="border-bottom-color: #198754;">Lapangan B</h3>
                            <strong class="d-block mb-2">Harga Biasa</strong>


                            <div class="action-container-keren">
                                <span class="price-tag-keren mb-4 text-success" style="background-color: #e8f5e9;">Rp 30.000/Jam</span>
                                <strong class="d-block mb-2">Paket Member</strong>
                                <span class="price-tag-keren text-primary" style="background-color: #e8f5e9;">Rp 25.000/Jam</span>

                                <strong class="d-block mb-2">Fasilitas Termasuk:</strong>
                                <ul class="facility-list">
                                    <li><i class="fas fa-check-circle"></i> Karpet Berbahan Vinyl</li>
                                    <li><i class="fas fa-check-circle"></i> Net Kuat dan Stabil</li>
                                    <li><i class="fas fa-check-circle"></i> Pencahayaan Merata</li>
                                    <li><i class="fas fa-check-circle"></i> Ruang Tunggu Nyaman</li>
                                </ul>
                            </div>


                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-6">
                <div class="card card-lapangan-keren h-100">
                    <img src="lapanganc.jpg" class="card-img-top" alt="Lapangan C">

                    <div class="card-body-keren d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="text-success" style="border-bottom-color: #198754;">Lapangan C </h3>
                            <strong class="d-block mb-2">Harga Biasa</strong>

                            <div class="action-container-keren">
                                <span class="price-tag-keren mb-4 text-success" style="background-color: #e8f5e9;">Rp 30.000/Jam</span>
                                <strong class="d-block mb-2">Paket Member</strong>
                                <span class="price-tag-keren text-primary" style="background-color: #e8f5e9;">Rp 25.000/Jam</span>

                                <strong class="d-block mb-2">Fasilitas Termasuk:</strong>
                                <ul class="facility-list">
                                    <li><i class="fas fa-check-circle"></i> Karpet Berbahan Vinyl</li>
                                    <li><i class="fas fa-check-circle"></i> Net Kuat dan Stabil</li>
                                    <li><i class="fas fa-check-circle"></i> Pencahayaan Merata</li>
                                    <li><i class="fas fa-check-circle"></i> Ruang Tunggu Nyaman</li>
                                </ul>
                            </div>


                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <section id="peraturan" class="pb-5">
        <div class="container">
            <div class="text-center mb-4">
                <h3 class="fw-bold mb-1" style="color:#0b2545;">Peraturan Lapangan</h3>
                <p class="text-muted mb-0">Mohon dibaca sebelum bermain agar semua pemain nyaman.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="rules-wrap">
                        <div class="row g-4">

                            <div class="col-md-6">
                                <div class="rule-item">
                                    <div class="rule-icon"><i class="fas fa-shoe-prints"></i></div>
                                    <div>
                                        <h5>Sepatu dan pakaian olahraga</h5>
                                        <p>Gunakan sepatu olahraga yang bersih dan sesuai jenis permainan (seperti sepatu bulu tangkis atau indoor) agar lantai tidak tergores atau licin. Hindari sepatu kotor dari luar.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="rule-item">
                                    <div class="rule-icon"><i class="fas fa-ban-smoking"></i></div>
                                    <div>
                                        <h5>Larangan di area lapangan</h5>
                                        <p>Dilarang merokok, meludah sembarangan, membawa makanan atau minuman manis ke area bermain, serta membawa benda berbahaya.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="rule-item">
                                    <div class="rule-icon"><i class="fas fa-broom"></i></div>
                                    <div>
                                        <h5>Kebersihan dan fasilitas</h5>
                                        <p>Buang sampah pada tempatnya, jaga net, tiang, lantai, dan fasilitas pendukung agar tidak rusak. Laporkan jika ada kerusakan atau genangan air atau keringat di lantai.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="rule-item">
                                    <div class="rule-icon"><i class="fas fa-shield-halved"></i></div>
                                    <div>
                                        <h5>Keamanan dan ketertiban</h5>
                                        <p>Utamakan keselamatan saat bermain, hindari tindakan yang memicu keributan, dan ikuti arahan petugas GOR.</p>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="rules-note">
                            <i class="fas fa-circle-info me-2"></i>
                            Dengan melakukan booking, Anda dianggap telah membaca dan menyetujui peraturan di atas.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>