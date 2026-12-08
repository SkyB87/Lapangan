<?php
session_start();
if (isset($_SESSION['id_member'])) {
    header("Location: booking.php"); // langsung ke halaman booking jika sudah login
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Member</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header text-center bg-success text-white">
                    <h4>Login Member</h4>
                </div>
                <div class="card-body">
                    <form action="login_process.php" method="POST">
                        <div class="mb-3">
                            <label for="usermember" class="form-label">Username</label>
                            <input type="text" name="usermember" id="usermember" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="passmember" class="form-label">Password</label>
                            <input type="password" name="passmember" id="passmember" class="form-control" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" name="login" class="btn btn-success">Login</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center">
                    Belum punya akun? <a href="register.php">Daftar</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
