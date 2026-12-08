<?php
session_start();
include 'connection.php';

const JAM_BUKA = 8;
const JAM_TUTUP = 23;

const HARGA_BADMINTON_MEMBER_PER_JAM = 25000;
const HARGA_BADMINTON_PER_JAM = 30000;

if (!isset($_SESSION['id_member'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='index.php';</script>";
    exit;
}

$id_member = $_SESSION['id_member'];
$userQuery = mysqli_query($conn, "SELECT status FROM tmember WHERE id_member = '$id_member'");
$userData = mysqli_fetch_assoc($userQuery);
$isMember = (isset($userData['status']) && strtolower($userData['status']) == 'member') ? true : false;

$lapanganOptions = [
    'BAS-001' => 'Bulu Tangkis A',
    'BAS-002' => 'Bulu Tangkis B',
    'BAS-003' => 'Bulu Tangkis C'
];

$lapanganQuery = mysqli_query($conn, "SELECT * FROM tlapangan");
$lapanganList = [];
while ($row = mysqli_fetch_assoc($lapanganQuery)) {
    $lapanganList[$row['kdLapangan']] = $row;
}

function getHargaPerJam($kdLapangan, $isMember)
{
    if (strpos($kdLapangan, 'BAS') === 0) {
        return $isMember ? HARGA_BADMINTON_MEMBER_PER_JAM : HARGA_BADMINTON_PER_JAM;
    }
    return 0;
}

function validateJam($kdJam, $jumlahJam)
{
    if (strpos($kdJam, ':') === false || $jumlahJam < 1) {
        return "Format jam atau durasi tidak valid.";
    }

    $parts = explode(':', $kdJam);
    $inputJam = (int)$parts[0];
    $inputMenit = (int)$parts[1];

    if ($inputMenit > 0) {
        return "Maaf, booking hanya diperbolehkan dimulai tepat pada jam (menit harus 00).";
    }

    if ($inputJam < JAM_BUKA || $inputJam > JAM_TUTUP) {
        return "Maaf, kami hanya buka dari jam " . JAM_BUKA . ":00 sampai " . JAM_TUTUP . ":00.";
    }

    $jamSelesai = $inputJam + $jumlahJam;
    if ($jamSelesai > JAM_TUTUP) {
        if ($inputJam === JAM_TUTUP && $jumlahJam === 1) {
            return true;
        }
        return "Maaf, durasi sewa yang Anda pilih melebihi jam tutup kami (" . JAM_TUTUP . ":00).";
    }
    return true;
}

function getLapanganStatus($tanggal, $jam, $jumlahJam = 1)
{
    global $conn, $lapanganOptions;
    $statuses = [];

    $check_start = strtotime("$tanggal $jam");
    $check_end = $check_start + ($jumlahJam * 3600);

    foreach ($lapanganOptions as $kd => $nama) {
        $isAvailable = true;
        $cek = mysqli_query($conn, "
            SELECT kdJam, jumlahJam FROM tbooking 
            WHERE kdLapangan = '$kd' 
            AND tanggal_boking = '$tanggal' 
            AND statusBayar != 'Ditolak'
        ");

        while ($row = mysqli_fetch_assoc($cek)) {
            $existing_start = strtotime("$tanggal {$row['kdJam']}");
            $existing_end = $existing_start + ($row['jumlahJam'] * 3600);

            if ($existing_start < $check_end && $existing_end > $check_start) {
                $isAvailable = false;
                break;
            }
        }
        $statuses[$kd] = $isAvailable ? 'Tersedia' : 'Terisi';
    }
    return $statuses;
}

if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    $tanggal = $_GET['tanggal'] ?? '';
    $jam = $_GET['jam'] ?? '';
    $jumlahJam = (int)($_GET['jumlahJam'] ?? 1);

    $jamValidation = validateJam($jam, $jumlahJam);
    if ($jamValidation !== true) {
        echo json_encode(['error' => $jamValidation]);
        exit;
    }

    if ($tanggal && $jam) {
        echo json_encode(getLapanganStatus($tanggal, $jam, $jumlahJam));
    } else {
        echo json_encode(['error' => 'Input tanggal atau jam tidak lengkap.']);
    }
    exit;
}

if (isset($_POST['confirm_booking'])) {
    $kdLapangan = $_POST['kdLapangan_confirm'] ?? '';
    $tanggal_boking = $_POST['tanggal_confirm'] ?? '';
    $kdJam = $_POST['kdJam_confirm'] ?? '';
    $jumlahJam = (int)($_POST['jumlahJam_confirm'] ?? 1);
    $id_member = $_SESSION['id_member'];

    $jamError = validateJam($kdJam, $jumlahJam);
    if ($jamError !== true) {
        $_SESSION['booking_error'] = $jamError;
        header("Location: booking.php");
        exit;
    }

    if (!$kdLapangan || !$tanggal_boking || !$kdJam || $jumlahJam < 1) {
        $_SESSION['booking_error'] = 'Mohon lengkapi detail sewa lapangan sebelum konfirmasi.';
        header("Location: booking.php");
        exit;
    }

    $statuses = getLapanganStatus($tanggal_boking, $kdJam, $jumlahJam);
    $overlap = ($statuses[$kdLapangan] ?? 'Terisi') === 'Terisi';

    if ($overlap) {
        $_SESSION['booking_error'] = 'LAPANGAN SUDAH DIBOOKING. Lapangan yang Anda pilih sudah terisi pada waktu tersebut. Mohon ulangi proses!';
    } else {
        $hargaPerJam = getHargaPerJam($kdLapangan, $isMember);
        $totalBayar = $hargaPerJam * $jumlahJam;
        $noInvoice = "INV" . time();

        $noInvoice_safe = mysqli_real_escape_string($conn, $noInvoice);
        $id_member_safe = mysqli_real_escape_string($conn, $id_member);
        $kdLapangan_safe = mysqli_real_escape_string($conn, $kdLapangan);
        $tanggal_boking_safe = mysqli_real_escape_string($conn, $tanggal_boking);
        $kdJam_safe = mysqli_real_escape_string($conn, $kdJam);

        $query = "INSERT INTO tbooking 
                  (noInvoice, id_member, kdLapangan, tanggal_boking, kdJam, jumlahJam, totalBayar, statusBayar)
                  VALUES ('$noInvoice_safe','$id_member_safe','$kdLapangan_safe','$tanggal_boking_safe','$kdJam_safe','$jumlahJam','$totalBayar','Belum Bayar')";

        if (mysqli_query($conn, $query)) {
            $_SESSION['booking_success'] = true;
        } else {
            $_SESSION['booking_error'] = 'Booking gagal: ' . mysqli_error($conn);
        }
    }

    header("Location: booking.php");
    exit;
}

$defaultTanggal = date('Y-m-d');
$defaultJam = "08:00";
$jumlahJam = 1;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Booking Lapangan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- TAMBAHAN: Library Flatpickr untuk Tampilan Tanggal & Jam Modern -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">

    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .booking-container {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(28, 28, 28, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 800px;
        }

        .form-label {
            font-weight: 600;
            color: #000;
            margin-bottom: 8px;
            display: block;
        }

        .form-label i {
            margin-right: 8px;
        }

        /* Modifikasi input form agar selaras dengan Flatpickr */
        .form-control {
            border-radius: 10px;
            padding: 12px;
            background-color: #fff !important;
            /* Memaksa background putih */
            cursor: pointer;
            /* Menunjukkan bahwa ini bisa diklik */
        }

        .btn-primary {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
        }

        .btn-secondary {
            background: #6c757d;
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
        }

        .total-display {
            font-size: 1.5em;
            font-weight: bold;
            color: #dc3545;
            text-align: center;
            margin-top: 20px;
            padding: 15px;
            background: #ededed;
            border-radius: 10px;
            border: 2px solid #dc3545;
            display: none;
        }

        h3 {
            text-align: center;
            color: #2baf2b;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .lapangan-list {
            margin-top: 20px;
        }

        .lapangan-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 10px;
            background: #f9f9f9;
            cursor: pointer;
            transition: all 0.2s;
        }

        .lapangan-item.selected {
            background: #d4edda;
            border: 2px solid #28a745;
        }

        .lapangan-item.disabled-item {
            background: #f0f0f0;
            color: #888;
            cursor: not-allowed;
            opacity: 0.6;
            border-left: 5px solid #dc3545;
        }

        .alert-custom {
            margin-top: 5px;
            padding: 10px;
            display: none;
        }

        /* Styling Kustom untuk Flatpickr */
        .flatpickr-input {
            background: #fff !important;
        }
    </style>
</head>

<body>

    <div class="booking-container">
        <h3>Form Booking Lapangan</h3>

        <div class="text-center mb-4">
            Status Akun Anda:
            <?php if ($isMember): ?>
                <span class="badge bg-success fs-6 p-2"><i class="fas fa-crown me-1"></i> Member (Rp 25.000/Jam)</span>
            <?php else: ?>
                <span class="badge bg-secondary fs-6 p-2"><i class="fas fa-user me-1"></i> Biasa / Non-Member (Rp 30.000/Jam)</span>
            <?php endif; ?>
        </div>

        <div class="alert alert-info text-center fw-bold" role="alert">
            <i class="fas fa-business-time me-2"></i> Jam Operasional: <?php echo JAM_BUKA; ?>:00 - <?php echo JAM_TUTUP; ?>:00 WIB
        </div>

        <?php
        if (isset($_SESSION['booking_error'])) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <i class="fas fa-exclamation-triangle me-2"></i><strong>Gagal Booking!</strong> ' . htmlspecialchars($_SESSION['booking_error']) . '
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
            unset($_SESSION['booking_error']);
        }
        ?>

        <form method="POST" id="bookingForm" onsubmit="return false;" autocomplete="off">
            <div class="mb-4">
                <label for="tanggal" class="form-label"><i class="fas fa-calendar-alt text-primary"></i>Tanggal Booking</label>
                <input type="text" name="tanggal" id="tanggal" class="form-control flatpickr-date" value="<?php echo $defaultTanggal; ?>" placeholder="Pilih Tanggal..." required readonly>
            </div>

            <div class="mb-4">
                <label for="kdJam" class="form-label"><i class="fas fa-clock text-primary"></i>Jam Mulai</label>
                <input type="text" name="kdJam" id="kdJam" class="form-control flatpickr-time" value="<?php echo $defaultJam; ?>" placeholder="Pilih Jam..." required readonly>
                <div id="jamErrorNotif" class="alert alert-danger alert-custom" role="alert"></div>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="fas fa-list text-primary"></i>Pilih Lapangan</label>
                <div id="lapanganList" class="lapangan-list">
                </div>
            </div>

            <div class="mb-4">
                <label for="jumlahJam" class="form-label"><i class="fas fa-hourglass-half text-primary"></i>Jumlah Jam</label>
                <input type="number" name="jumlahJam" id="jumlahJam" class="form-control" value="<?php echo $jumlahJam; ?>" min="1" required onchange="validateJamInput(); updateLapanganStatus(); checkAndCalculate()">
            </div>

            <div class="total-display" id="totalBayar">Total Bayar: Rp 0</div>
            <input type="hidden" name="totalBayar" id="hiddenTotal" value="0">
            <input type="hidden" name="kdLapangan" id="selectedLapangan" value="">

            <div class="d-flex justify-content-between mt-4">
                <a href="home.php" class="btn btn-secondary">Kembali</a>
                <button type="button" class="btn btn-primary" onclick="showConfirmationModal()">Booking Sekarang</button>
            </div>
        </form>

        <form method="POST" id="confirmForm" style="display: none;">
            <input type="hidden" name="confirm_booking" value="1">
            <input type="hidden" name="tanggal_confirm" id="tanggal_confirm">
            <input type="hidden" name="kdJam_confirm" id="kdJam_confirm">
            <input type="hidden" name="jumlahJam_confirm" id="jumlahJam_confirm">
            <input type="hidden" name="kdLapangan_confirm" id="kdLapangan_confirm">
        </form>
    </div>

    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg" style="border-radius:15px;">
                <div class="modal-header bg-primary text-white border-0 py-2">
                    <h5 class="modal-title fw-bold fs-6"><i class="fas fa-question-circle me-2"></i> Konfirmasi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-3">
                    <p class="mb-3 fw-bold fs-6 text-dark">Yakin ingin booking?</p>
                    <div class="alert alert-light border p-2 text-start">
                        <small>Lapangan: <strong id="modal-conf-lapangan"></strong></small><br>
                        <small>Tanggal: <strong id="modal-conf-tanggal"></strong></small><br>
                        <small>Waktu: <strong id="modal-conf-jam"></strong></small><br>
                        <small>Total: <strong class="text-success fw-bold" id="modal-conf-total"></strong></small>
                    </div>
                </div>
                <div class="modal-footer justify-content-between border-0">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success btn-sm fw-bold" onclick="submitConfirmedBooking()">Ya, Konfirmasi</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:350px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                <div class="modal-header bg-success text-white border-0 p-3 justify-content-center">
                    <h5 class="modal-title fs-5"><i class="fas fa-check-circle me-2"></i> Sukses</h5>
                </div>
                <div class="modal-body text-center">
                    <h4 class="text-success fw-bold mb-3">Booking Berhasil!</h4>
                    <p class="text-muted mb-0">Silahkan mengalihkan ke halaman pembayaran dalam <span id="countdown" class="fw-bold">3</span> detik...</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- TAMBAHAN: Script Flatpickr -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>

    <script>
        const JAM_BUKA = <?php echo JAM_BUKA; ?>;
        const JAM_TUTUP = <?php echo JAM_TUTUP; ?>;

        const USER_IS_MEMBER = <?php echo $isMember ? 'true' : 'false'; ?>;
        const HARGA_MEMBER = <?php echo HARGA_BADMINTON_MEMBER_PER_JAM; ?>;
        const HARGA_REGULER = <?php echo HARGA_BADMINTON_PER_JAM; ?>;

        var lapanganOptions = <?php echo json_encode($lapanganOptions); ?>;

        // ==========================================
        // INISIALISASI FLATPICKR (TANGGAL & JAM MODERN)
        // ==========================================
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Setup Kalender Tanggal
            flatpickr(".flatpickr-date", {
                locale: "id", // Bahasa Indonesia
                dateFormat: "Y-m-d", // Format data untuk database
                altInput: true, // Menampilkan format yang lebih cantik ke user
                altFormat: "j F Y", // Contoh tampil di layar: 7 Desember 2026
                minDate: "today", // Tidak bisa booking masa lalu
                disableMobile: true, // Agar desain tetap sama di HP
                onChange: function(selectedDates, dateStr, instance) {
                    updateLapanganStatus();
                    checkAndCalculate();
                }
            });

            // 2. Setup Pilihan Jam
            // Inisialisasi Flatpickr untuk Jam
            flatpickr(".flatpickr-time", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true, // Format 24 Jam
                minuteIncrement: 60, // Hanya bisa pilih menit 00 (per 1 jam)
                minTime: "<?php echo JAM_BUKA; ?>:00", // Mulai jam buka
                maxTime: "<?php echo JAM_TUTUP; ?>:00", // Sampai jam tutup
                disableMobile: true,
                onChange: function(selectedDates, dateStr, instance) {
                    // Jalankan fungsi validasi dan perhitungan saat jam diubah
                    validateJamInput();
                    updateLapanganStatus();
                    checkAndCalculate();
                }
            });

            // Jalankan fungsi saat pertama kali dimuat
            updateLapanganStatus();
        });
        // ==========================================

        function showSuccessModalAndRedirect() {
            var successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();
            let seconds = 3;
            let timer = setInterval(function() {
                seconds--;
                document.getElementById('countdown').textContent = seconds;
                if (seconds <= 0) {
                    clearInterval(timer);
                    window.location.href = 'transaksi.php';
                }
            }, 1000);
        }

        <?php if (isset($_SESSION['booking_success'])): unset($_SESSION['booking_success']); ?>
            showSuccessModalAndRedirect();
        <?php endif; ?>

        function showConfirmationModal() {
            if (!validateForm(true)) return;

            var tanggalRaw = document.getElementById('tanggal').value;

            // PERBAIKAN: Mengambil nilai tanggal dari altInput (format cantik)
            var tanggalInput = document.getElementById('tanggal');
            var tanggalCantik = tanggalInput._flatpickr ? tanggalInput._flatpickr.altInput.value : tanggalRaw;

            var jam = document.getElementById('kdJam').value;
            var jumlahJam = document.getElementById('jumlahJam').value;
            var kdLapangan = document.getElementById('selectedLapangan').value;
            var totalBayar = document.getElementById('hiddenTotal').value;

            document.getElementById('tanggal_confirm').value = tanggalRaw; // Kirim format Y-m-d ke database
            document.getElementById('kdJam_confirm').value = jam;
            document.getElementById('jumlahJam_confirm').value = jumlahJam;
            document.getElementById('kdLapangan_confirm').value = kdLapangan;

            document.getElementById('modal-conf-tanggal').innerText = tanggalCantik;
            document.getElementById('modal-conf-jam').innerText = jam + ' (' + jumlahJam + ' jam)';

            document.getElementById('modal-conf-lapangan').innerText = lapanganOptions[kdLapangan] || 'N/A';
            document.getElementById('modal-conf-total').innerText = 'Rp ' + parseInt(totalBayar).toLocaleString('id-ID');

            var confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));
            confirmationModal.show();
        }

        function submitConfirmedBooking() {
            var modalEl = document.getElementById('confirmationModal');
            var modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();
            document.getElementById('confirmForm').submit();
        }

        function validateJamInput() {
            var jamInput = document.getElementById('kdJam').value;
            var jumlahJam = parseInt(document.getElementById('jumlahJam').value) || 0;
            var notifElement = document.getElementById('jamErrorNotif');
            var msg = '';

            notifElement.style.display = 'none';
            if (!jamInput || jamInput.indexOf(':') === -1 || jumlahJam < 1) return true;

            var parts = jamInput.split(':');
            var jamAwal = parseInt(parts[0]);
            var menitAwal = parseInt(parts[1]);

            if (menitAwal > 0) msg = "Maaf, booking hanya diperbolehkan dimulai tepat pada jam (menit harus 00).";
            if (!msg && (jamAwal < JAM_BUKA || jamAwal > JAM_TUTUP)) msg = "Maaf, operasional jam " + JAM_BUKA + ":00 - " + JAM_TUTUP + ":00.";
            if (!msg && (jamAwal + jumlahJam) > JAM_TUTUP) msg = "Durasi melebihi jam operasional tutup.";

            if (msg) {
                notifElement.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>' + msg;
                notifElement.style.display = 'block';
                document.getElementById('lapanganList').innerHTML = '<p class="text-danger">Waktu tidak valid.</p>';
                return false;
            }
            return true;
        }

        function updateLapanganStatus() {
            if (!validateJamInput()) return;
            var tanggal = document.getElementById('tanggal').value;
            var jam = document.getElementById('kdJam').value;
            var jumlahJam = parseInt(document.getElementById('jumlahJam').value) || 1;
            var container = document.getElementById('lapanganList');

            if (!tanggal || !jam) {
                container.innerHTML = '<p>Silahkan tentukan tanggal & jam terlebih dahulu.</p>';
                return;
            }

            fetch('?ajax=1&tanggal=' + encodeURIComponent(tanggal) + '&jam=' + encodeURIComponent(jam) + '&jumlahJam=' + jumlahJam)
                .then(res => res.json())
                .then(statuses => {
                    if (statuses.error) {
                        container.innerHTML = '<p class="text-danger">' + statuses.error + '</p>';
                        return;
                    }
                    container.innerHTML = '';
                    for (var kd in lapanganOptions) {
                        let currentKd = kd;
                        let status = statuses[currentKd] || 'Tersedia';
                        let isFilled = status === 'Terisi';
                        let div = document.createElement('div');
                        div.className = 'lapangan-item ' + (isFilled ? 'disabled-item' : '');
                        div.innerHTML = `<div><strong>${lapanganOptions[currentKd]}</strong></div><span style="color:${isFilled?'#dc3545':'#28a745'}">(${isFilled?'Dibooking':'Tersedia'})</span>`;
                        if (!isFilled) {
                            div.onclick = function() {
                                selectLapangan(currentKd);
                            };
                        }
                        container.appendChild(div);
                    }
                });
        }

        function selectLapangan(kd) {
            document.getElementById('selectedLapangan').value = kd;

            document.querySelectorAll('.lapangan-item').forEach(el => {
                el.classList.remove('selected');
            });
            event.currentTarget.classList.add('selected');
            checkAndCalculate();
        }

        function checkAndCalculate() {
            var jumlahJam = parseInt(document.getElementById('jumlahJam').value) || 0;
            var kdLapangan = document.getElementById('selectedLapangan').value;
            var display = document.getElementById('totalBayar');

            if (kdLapangan && jumlahJam > 0) {
                var hargaPerJam = USER_IS_MEMBER ? HARGA_MEMBER : HARGA_REGULER;
                var total = hargaPerJam * jumlahJam;

                document.getElementById('hiddenTotal').value = total;
                display.innerText = 'Total Bayar: Rp ' + total.toLocaleString('id-ID');
                display.style.display = 'block';
            } else {
                display.style.display = 'none';
            }
        }

        function validateForm(showAlert = true) {
            var tanggal = document.getElementById('tanggal').value;
            var jam = document.getElementById('kdJam').value;
            var lap = document.getElementById('selectedLapangan').value;
            if (!tanggal || !jam || !lap) {
                if (showAlert) alert('Mohon pilih tanggal, jam, dan lapangan terlebih dahulu!');
                return false;
            }
            return true;
        }
    </script>
</body>

</html>