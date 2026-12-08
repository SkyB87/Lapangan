<?php
// detail-lapanganbulutangkis.php (KHUSUS BULUTANGKIS)

include 'connection.php';

$id_lapangan_target = intval($_GET['id'] ?? 0); 

$NAMA_KOLOM_ID = 'kdLapangan'; 

// 1. Ambil Detail Lapangan
$query_lapangan = "SELECT * FROM tlapangan WHERE $NAMA_KOLOM_ID = ?";
$stmt_lapangan = $conn->prepare($query_lapangan); 
$stmt_lapangan->bind_param("i", $id_lapangan_target); 
$stmt_lapangan->execute();
$result_lapangan = $stmt_lapangan->get_result();

if ($result_lapangan->num_rows == 0) {
    http_response_code(404);
    die("Lapangan Bulutangkis tidak ditemukan.");
}

$lapangan = $result_lapangan->fetch_assoc();
$stmt_lapangan->close();

// =================================================================
// LOGIC DETAIL SPESIFIK UNTUK BULUTANGKIS
// =================================================================

// *** PERBAIKAN DI SINI ***
// Mengganti nama yang diambil dari DB menjadi 'BULUTANGKIS' atau
// Tambahkan keterangan jika ingin nama lapangan spesifik tetap ada.

$nama_lapangan_tampil = "BULUTANGKIS";


// Detail Lapangan Bulutangkis
// *** PERBAIKAN IKON DI SINI ***
$ikon = 'fas fa-table-tennis-paddle-ball'; // Diganti ke ikon yang lebih spesifik
$warna_tema = 'success'; // Hijau khas bulutangkis
$badge_text = 'HIGH-PERFORMANCE COURT';
$deskripsi_tambahan = "Lapangan Bulutangkis kami menggunakan standar Federasi Bulutangkis Dunia (BWF). Lantai khusus yang menyerap guncangan dan pencahayaan anti-silau memastikan permainan cepat dan fokus tanpa gangguan.";

$fasilitas_list = [
    "Lantai Vinyl Anti-Shock (Standar BWF)", 
    "Net Profesional Otomatis", 
    "Pencahayaan Anti-Silau (Shadowless Lighting)", 
    "Sistem Ventilasi dan Sirkulasi Udara Terbaik",
    "Area Istirahat Pemain",
    "Kursi Wasit Standar Internasional",
];

$spesifikasi_teknis = [
    "Dimensi Lapangan" => "13.4m x 6.1m (Ganda BWF)",
    "Jenis Lantai" => "Karpet Vinyl Non-Slip",
    "Ketinggian Net" => "1.55 meter",
    "Jumlah Lapangan" => "Tersedia Multi-Court",
];

$image_url = 'https://via.placeholder.com/600x400/28a745/ffffff?text=BADMINTON+HIGH+PERFORMANCE';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Lapangan - <?php echo htmlspecialchars($lapangan['namaLapangan']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css"> 

    <style>
        .hero-section {
            background-color: #343a40; 
            color: white;
            padding: 50px 0;
            margin-bottom: 30px;
            border-radius: 0 0 15px 15px;
        }
        .card-spec {
            border-left: 5px solid var(--bs-<?php echo $warna_tema; ?>);
            transition: all 0.3s ease; 
        }
        .card-spec:hover {
            transform: translateY(-5px); 
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important; 
            cursor: pointer;
        }
    </style>
</head>
<body>
   
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bolder"><i class="<?php echo $ikon; ?> me-3"></i> <?php echo $nama_lapangan_tampil; ?></h1>
            <p class="lead"><span class="badge bg-<?php echo $warna_tema; ?> text-dark fs-6"><?php echo $badge_text; ?></span></p>
        </div>
    </section>
    
    <div class="container my-5">
        <div class="row">
            
            <div class="col-lg-5 col-md-12 mb-4">
               
                   
                
                <div class="card bg-success text-white text-center shadow">
                    <div class="card-body py-3">
                        <h4 class="mb-0 fw-bold">
                            <i class="fas fa-wallet me-2"></i> Harga Sewa: Rp <?php echo number_format(50000, 0, ',', '.'); ?> / Jam
                        </h4>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7 col-md-12">
                <h2 class="fw-bold text-<?php echo $warna_tema; ?> mb-3">Detail Lapangan</h2>
                <hr class="text-secondary">
                
                <h4 class="mt-4"><i class="fas fa-info-circle me-2"></i> Deskripsi Fasilitas</h4>
                <p class="lead">
                    <?php 
                    $deskripsi_final = empty($lapangan['deskripsi']) ? $deskripsi_tambahan : $lapangan['deskripsi'];
                    echo nl2br(htmlspecialchars($deskripsi_final)); 
                    ?>
                </p>

                <h4 class="mt-5"><i class="fas fa-check-circle me-2"></i> Fasilitas Premium</h4>
                <div class="row">
                    <?php foreach ($fasilitas_list as $fasilitas): ?>
                        <div class="col-md-6 mb-2">
                            <i class="fas fa-medal text-<?php echo $warna_tema; ?> me-2"></i> <?php echo htmlspecialchars($fasilitas); ?>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>

        <div class="row mt-5 pt-4 border-top">
            <h3 class="mb-4 fw-bold"><i class="fas fa-tools me-2"></i> Spesifikasi Teknis Lapangan</h3>
            
            <?php foreach ($spesifikasi_teknis as $key => $value): ?>
                <div class="col-lg-3 col-md-6 mb-4">
                    <a href="javascript:void(0)" onclick="alert('Spesifikasi: <?php echo htmlspecialchars($key); ?> - <?php echo htmlspecialchars($value); ?>')" class="text-decoration-none text-dark">
                        <div class="card shadow-sm h-100 card-spec">
                            <div class="card-body">
                                <p class="text-muted mb-1 small fw-bold"><?php echo htmlspecialchars($key); ?></p>
                                <h5 class="card-title fw-bolder text-dark"><?php echo htmlspecialchars($value); ?></h5>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="row mt-5">
            <div class="col-12 text-center">
                <button onclick="history.back()" class="btn btn-secondary btn-lg shadow-sm">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Lapangan
                </button>
            </div>
        </div>
        
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>