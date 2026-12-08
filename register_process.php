<?php
session_start();
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Membaca jenis pendaftaran (Biasa / Member) dari form yang diklik
    $status   = isset($_POST['status_akun']) ? mysqli_real_escape_string($conn, $_POST['status_akun']) : 'Biasa';

    // Cek duplikasi email
    $cek = mysqli_query($conn, "SELECT * FROM tmember WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
                alert('Email sudah digunakan!');
                window.location='index.php';
              </script>";
        exit;
    }

    // Simpan ke database terikat status akun masing-masing
    $save = mysqli_query($conn, "INSERT INTO tmember (nama, email, password, status)
                                 VALUES ('$nama', '$email', '$password', '$status')");

    if ($save) {
        echo "<script>
                alert('Pendaftaran berhasil sebagai Akun " . $status . "! Silakan login.');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan data!');
                window.location='index.php';
              </script>";
    }
}
?>