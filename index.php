<?php
$title = "Selamat Datang";
require 'header.php';
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link href="css/index.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="#" class="brand"><i class="fas fa-warehouse"></i> Pinjamku</a>
            <div style="display: flex; gap: 25px;">
                <a href="login.php"><i class="fas fa-sign-in-alt me-2"></i> Login</a>
                <a href="register.php"><i class="fas fa-user-plus me-2"></i> Register</a>
            </div>
        </div>
    </nav>
    <div class="hero">
        <div class="hero-content">
            <h1><i class="fas fa-home me-3"></i> Selamat Datang</h1>
            <p>Sistem Manajemen Peminjaman Barang Modern dan Efisien</p>
            <a href="login.php" class="btn btn-primary"><i class="fas fa-arrow-right me-2"></i> Mulai Sekarang</a>
        </div>
        <div class="texture"></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>