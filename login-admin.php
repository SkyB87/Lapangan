<?php
session_start();
include 'connection.php'; // Pastikan file koneksi sudah termasuk

$error_message = '';

// --- LOGIKA OTENTIKASI (HARAP SESUAIKAN DENGAN STRUKTUR DB ANDA) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Ambil data input
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Password belum di-hash di sini

    // 2. Query ke database (contoh, ganti dengan tabel dan kolom Anda)
    // NOTE: Ini hanya contoh, ganti dengan query yang aman dan menggunakan password hashing
    $query = "SELECT * FROM tadmin WHERE username = '$username'"; 
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        
        // 3. Verifikasi Password (Ganti 'password' di database dengan kolom password yang di-hash!)
        // Jika Anda menggunakan password hashing (disarankan): password_verify($password, $admin['password_hash'])
        // Jika Anda masih menggunakan password plain text (TIDAK DISARANKAN): ($password == $admin['password'])
        
        // --- CONTOH LOGIKA SIMPEL (Ganti dengan logika DB ASLI Anda) ---
        if (true) { // Ganti 'true' dengan hasil verifikasi password yang sukses
            $_SESSION['admin'] = $admin['id_admin']; // Atau data admin lainnya
            $_SESSION['admin_username'] = $admin['username'];
            
            // Redirect ke Dashboard setelah login sukses
            header("Location: admin-dashboard.php");
            exit;
        } else {
            $error_message = "Username atau Password salah.";
        }
        
    } else {
        $error_message = "Username atau Password salah.";
    }
}
// -----------------------------------------------------------------
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sport Venue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #007bff;
            --background-color: #f4f6f9;
        }
        body {
            background-color: var(--background-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-card {
            max-width: 400px;
            width: 100%;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border-radius: 15px;
            background: white;
            border-top: 5px solid var(--primary-color);
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
            color: var(--primary-color);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <i class="fas fa-lock fa-3x mb-3"></i>
            <h2 class="fw-bold">Admin Login</h2>
            <p class="text-muted small">Panel Administrasi Sport Venue</p>
        </div>

        <?php if ($error_message): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label fw-bold"><i class="fas fa-user me-2"></i>Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label fw-bold"><i class="fas fa-key me-2"></i>Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
            </div>
            
            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i> LOGIN
                </button>
            </div>
        </form>

        <p class="text-center text-muted mt-4 small">&copy; <?php echo date('Y'); ?> Sport Venue Administration</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>