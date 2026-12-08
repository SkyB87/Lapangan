<?php
// Pastikan file koneksi sudah benar
include 'connection.php';

$register_success = false;
$error_message = '';

if (isset($_POST['register_biasa'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // 1. Cek apakah email sudah pernah terdaftar di tabel tmember
    $cek_email = mysqli_query($conn, "SELECT * FROM tmember WHERE email = '$email'");
    
    if (mysqli_num_rows($cek_email) > 0) {
        $error_message = 'Email ini sudah terdaftar! Silakan gunakan email lain.';
    } else {
        // Enkripsi password demi keamanan akun
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        // 2. Query INSERT dengan memaksa kolom status berisi 'Biasa'
        // Langkah ini menjamin sistem booking otomatis mendeteksinya sebagai Akun Biasa (Rp 30.000)
        $query = "INSERT INTO tmember (nama, email, password, status) VALUES ('$nama', '$email', '$password_hashed', 'Biasa')";
        
        if (mysqli_query($conn, $query)) {
            $register_success = true;
        } else {
            $error_message = 'Pendaftaran gagal: ' . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Biasa</title>
    <!-- Menggunakan Bootstrap 5 yang sama dengan modal Anda -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* Styling menyerupai komponen popup pada Cuplikan layar 2026-06-30 175952.png */
        .custom-modal-card {
            width: 100%;
            max-width: 500px;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            border: none;
        }
        .custom-modal-header {
            background-color: #198754; /* Warna hijau sukses Bootstrap */
            color: #ffffff;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .custom-modal-header h5 {
            margin: 0;
            font-weight: 500;
            font-size: 1.25rem;
        }
        .custom-modal-body {
            padding: 25px 20px;
        }
        .custom-modal-footer {
            padding: 15px 20px;
            background-color: #f8f9fa;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            border-top: 1px solid #dee2e6;
        }
        .form-control {
            border: 1px solid #ced4da;
            border-radius: 6px;
            padding: 10px 12px;
            margin-top: 5px;
        }
        .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
        }
        .btn-success-custom {
            background-color: #198754;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 500;
        }
        .btn-success-custom:hover {
            background-color: #157347;
            color: white;
        }
        .btn-secondary-custom {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
        }
        .btn-secondary-custom:hover {
            background-color: #5c636a;
            color: white;
        }
        label {
            font-weight: 500;
            color: #333333;
        }
    </style>
</head>
<body>

<div class="custom-modal-card">
    <!-- Bagian Header Hijau -->
    <div class="custom-modal-header">
        <h5><i class="fas fa-user-plus me-2"></i>Daftar Akun Biasa</h5>
        <a href="index.php" style="color: white; text-decoration: none; font-size: 1.2rem;"><i class="fas fa-times"></i></a>
    </div>

    <div class="custom-modal-body">
        <!-- Notifikasi Berhasil -->
        <?php if ($register_success): ?>
            <div class="alert alert-success text-center py-3" role="alert">
                <i class="fas fa-check-circle me-2 fs-5"></i> Pendaftaran Akun Biasa Berhasil! <br>
                <p class="text-muted small mb-2">Akun Anda otomatis terdaftar dengan tarif Reguler.</p>
                <a href="login.php" class="btn btn-sm btn-success px-4 mt-1">Silakan Login</a>
            </div>
        <?php endif; ?>

        <!-- Notifikasi Gagal/Error -->
        <?php if ($error_message): ?>
            <div class="alert alert-danger p-2" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <!-- Form Input -->
        <?php if (!$register_success): ?>
        <form method="POST" action="" autocomplete="off">
            <div class="mb-3">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
            </div>
            
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Masukkan alamat email" required>
            </div>
            
            <div class="mb-4">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
            </div>
        <?php endif; ?>
    </div>

    <!-- Bagian Footer Tombol -->
    <?php if (!$register_success): ?>
    <div class="custom-modal-footer">
        <a href="index.php" class="btn btn-secondary-custom">Tutup</a>
        <button type="submit" name="register_biasa" class="btn btn-success-custom">Daftar Sekarang</button>
    </div>
    </form>
    <?php endif; ?>
</div>

</body>
</html>