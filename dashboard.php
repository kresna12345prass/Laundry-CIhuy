<?php
$title = "Dashboard";
require 'header.php';
$user_id = $_SESSION['user'];
$role = $_SESSION['role'];
$username = $_SESSION['username']; // Get username from session
?>
<head>
<link href="css/dashboard.css" rel="stylesheet">
</head>
<body>
    <h2 class="page-title"><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
    <?php if ($role == 'admin') { ?>
        <div class="stats-row">
            <div class="stat-card">
                <i class="fas fa-boxes"></i>
                <h5>Total Barang</h5>
                <p><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM barang"))['total'] ?? 0; ?></p>
            </div>
            <div class="stat-card">
                <i class="fas fa-box"></i>
                <h5>Jumlah Stok Barang</h5>
                <p><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah) as total FROM barang"))['total'] ?? 0; ?></p>
            </div>
            <div class="stat-card">
                <i class="fas fa-cart-arrow-down"></i>
                <h5>Barang Dipinjam</h5>
                <p><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status='dipinjam'"))['total'] ?? 0; ?></p>
            </div>
            <div class="stat-card">
                <i class="fas fa-undo"></i>
                <h5>Barang Dikembalikan</h5>
                <p><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status='dikembalikan'"))['total'] ?? 0; ?></p>
            </div>
        </div>
    <?php } else { ?>
        <div class="welcome-card">
            <h4><i class="fas fa-user me-2"></i> Selamat Datang, <?php echo htmlspecialchars($username); ?>!</h4>
            <p>Selamat menggunakan sistem manajemen peminjaman barang. Silakan gunakan menu di sebelah kiri untuk mengelola peminjaman dan pengembalian barang Anda dengan mudah.</p>
        </div>
    <?php } ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>