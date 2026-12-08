<?php
session_start();

// Jika ada parameter ?confirm=yes, berarti user sudah klik "Ya, Keluar"
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
  $_SESSION = [];
  session_destroy();
  header('Location: index.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Konfirmasi Logout</title>
  <!-- Panggil SweetAlert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    /* CSS untuk mengatur background gambar */
    body {
      /* Ganti 'gambar_lapangan.jpg' dengan nama file gambar lapangan Anda */
      background-image: url('image/168888208726905.image_cropper_1688882076172_middle.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      margin: 0;
      height: 100vh;
      /* Opsional: Memberikan efek gelap agar gambar tidak terlalu terang */
      background-color: rgba(0, 0, 0, 0.5);
      background-blend-mode: overlay;
    }
  </style>
</head>

<body>

  <script>
    // Munculkan popup saat halaman dimuat
    Swal.fire({
      title: 'Apakah Anda ingin keluar?',
      text: "Anda akan keluar dari sesi ini.",
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, Keluar',
      cancelButtonText: 'Batal',
      allowOutsideClick: false // User wajib klik tombol
    }).then((result) => {
      if (result.isConfirmed) {
        // Jika Ya, arahkan ke logout.php?confirm=yes
        window.location.href = 'logout.php?confirm=yes';
      } else {
        // Jika Batal, kembali ke halaman sebelumnya
        window.history.back();
      }
    });
  </script>

</body>

</html>