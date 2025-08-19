<?php
$title = "Pengembalian Barang";
require 'header.php';
$user_id = $_SESSION['user'];
$role = $_SESSION['role'];

// Proses pengembalian hanya untuk non-admin
if ($role != 'admin' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $peminjaman_id = (int)$_POST['peminjaman_id'];
    $tanggal_pengembalian = $_POST['tanggal_pengembalian'];
    $gambar_bukti = uploadImage($_FILES['gambar_bukti']);
    if ($gambar_bukti) {
        $stmt = $conn->prepare("INSERT INTO pengembalian (peminjaman_id, tanggal_pengembalian, gambar_bukti) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $peminjaman_id, $tanggal_pengembalian, $gambar_bukti);
        $stmt->execute();
        
        $stmt = $conn->prepare("UPDATE peminjaman SET status = 'dikembalikan' WHERE id = ?");
        $stmt->bind_param("i", $peminjaman_id);
        $stmt->execute();
        
        $peminjaman = mysqli_fetch_assoc(mysqli_query($conn, "SELECT kode_barang, jumlah_barang FROM peminjaman WHERE id = $peminjaman_id"));
        $stmt = $conn->prepare("UPDATE barang SET jumlah = jumlah + ? WHERE kode_barang = ?");
        $stmt->bind_param("is", $peminjaman['jumlah_barang'], $peminjaman['kode_barang']);
        $stmt->execute();
        echo "<script>
            showNotification('Pengembalian berhasil!', 'success');
            setTimeout(() => window.location.href = window.location.pathname, 1500);
        </script>";
    } else {
        echo "<script>showNotification('Gagal mengunggah gambar bukti!', 'error');</script>";
    }
}

$query = $role == 'admin' ? "SELECT p.*, u.email, pg.tanggal_pengembalian, pg.gambar_bukti FROM peminjaman p JOIN users u ON p.user_id = u.id LEFT JOIN pengembalian pg ON p.id = pg.peminjaman_id" : "SELECT p.*, pg.tanggal_pengembalian, pg.gambar_bukti FROM peminjaman p LEFT JOIN pengembalian pg ON p.id = pg.peminjaman_id WHERE p.user_id = $user_id";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<link href="css/pengembalian.css" rel="stylesheet">
</head>
<body>
    <h2 class="page-title"><i class="fas fa-undo"></i> Pengembalian Barang</h2>
    <?php if ($role != 'admin') { // Tombol hanya untuk non-admin ?>
        <button class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#tambahModal"><i class="fas fa-plus me-2"></i> Tambah Pengembalian</button>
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
                            <th>Tanggal Pengembalian</th>
                            <th>Gambar Bukti</th>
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
                                <td><?php echo $row['tanggal_pengembalian'] ?? '-'; ?></td>
                                <td><?php echo $row['gambar_bukti'] ? "<a href='{$row['gambar_bukti']}' target='_blank'><img src='{$row['gambar_bukti']}'></a>" : '-'; ?></td>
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
                        <h5 class="modal-title"><i class="fas fa-plus me-2"></i> Tambah Pengembalian</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                            <select name="peminjaman_id" class="form-control" required>
                                <?php
                                $peminjaman_query = $role == 'admin' ? "SELECT p.id, p.kode_barang, u.email FROM peminjaman p JOIN users u ON p.user_id = u.id WHERE p.status = 'dipinjam'" : "SELECT id, kode_barang FROM peminjaman WHERE user_id = $user_id AND status = 'dipinjam'";
                                $peminjaman = mysqli_query($conn, $peminjaman_query);
                                while ($p = mysqli_fetch_assoc($peminjaman)) {
                                    $label = $role == 'admin' ? "{$p['kode_barang']} ({$p['email']})" : $p['kode_barang'];
                                    echo "<option value='{$p['id']}'>{$label}</option>";
                                }
                                ?>
                            </select>
                            <input type="date" name="tanggal_pengembalian" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            <input type="file" name="gambar_bukti" class="form-control" accept="image/*" required>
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
            alert(message); 
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>