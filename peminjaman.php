<?php
$title = "Peminjaman Barang";
require 'header.php';
$user_id = $_SESSION['user'];
$role = $_SESSION['role'];

// Proses peminjaman hanya untuk non-admin
if ($role != 'admin' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_barang = sanitize($_POST['kode_barang']);
    $jumlah_barang = (int)$_POST['jumlah_barang'];
    $keperluan = sanitize($_POST['keperluan']);
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    
    $barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT jumlah FROM barang WHERE kode_barang = '$kode_barang'"));
    if ($barang && $jumlah_barang <= $barang['jumlah']) {
        $stmt = $conn->prepare("INSERT INTO peminjaman (user_id, kode_barang, jumlah_barang, keperluan, tanggal_pinjam, tanggal_kembali) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isisss", $user_id, $kode_barang, $jumlah_barang, $keperluan, $tanggal_pinjam, $tanggal_kembali);
        $stmt->execute();
        
        $stmt = $conn->prepare("UPDATE barang SET jumlah = jumlah - ? WHERE kode_barang = ?");
        $stmt->bind_param("is", $jumlah_barang, $kode_barang);
        $stmt->execute();
        echo "<script>
            showNotification('Peminjaman berhasil!', 'success');
            setTimeout(() => window.location.href = window.location.pathname, 1500);
        </script>";
    } else {
        echo "<script>showNotification('Jumlah barang tidak mencukupi!', 'error');</script>";
    }
}

$query = $role == 'admin' ? "SELECT p.*, u.email FROM peminjaman p JOIN users u ON p.user_id = u.id" : "SELECT * FROM peminjaman WHERE user_id = $user_id";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<link href="css/peminjaman.css" rel="stylesheet">
</head>
<body>
    <h2 class="page-title"><i class="fas fa-cart-arrow-down"></i> Peminjaman Barang</h2>
    <?php if ($role != 'admin') { // Tombol hanya untuk non-admin ?>
        <button class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#tambahModal"><i class="fas fa-plus me-2"></i> Tambah Peminjaman</button>
    <?php } ?>
    <div class="card">
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <?php if ($role == 'admin') echo "<th>Email Peminjam</th>"; ?>
                            <th>Kode Barang</th>
                            <th>Jumlah</th>
                            <th>Keperluan</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <?php if ($role == 'admin') echo "<td>{$row['email']}</td>"; ?>
                                <td><?php echo $row['kode_barang']; ?></td>
                                <td><?php echo $row['jumlah_barang']; ?></td>
                                <td><?php echo $row['keperluan']; ?></td>
                                <td><?php echo $row['tanggal_pinjam']; ?></td>
                                <td><?php echo $row['tanggal_kembali']; ?></td>
                                <td><span class="status-badge status-<?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php if ($role != 'admin') { // Modal hanya untuk non-admin ?>
        <div class="modal fade" id="tambahModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-plus me-2"></i> Tambah Peminjaman</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST">
                        <div class="modal-body">
                            <select name="kode_barang" class="form-control" required>
                                <?php
                                $barang = mysqli_query($conn, "SELECT kode_barang, nama_barang, jumlah FROM barang WHERE jumlah > 0");
                                while ($b = mysqli_fetch_assoc($barang)) {
                                    echo "<option value='{$b['kode_barang']}'>{$b['kode_barang']} - {$b['nama_barang']} (Stok: {$b['jumlah']})</option>";
                                }
                                ?>
                            </select>
                            <input type="number" name="jumlah_barang" class="form-control" placeholder="Jumlah" min="1" required>
                            <textarea name="keperluan" class="form-control" placeholder="Keperluan" rows="3" required></textarea>
                            <input type="date" name="tanggal_pinjam" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            <input type="date" name="tanggal_kembali" class="form-control" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-2"></i> Batal</button>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php } ?>
    <script>
        // Fungsi notifikasi sederhana
        function showNotification(message, type) {
            alert(message); // Ganti dengan logika notifikasi Anda jika ada
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>