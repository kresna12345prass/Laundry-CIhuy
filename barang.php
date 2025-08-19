<?php
$title = "Daftar Barang";
require 'header.php';
$user_id = $_SESSION['user'];
$role = $_SESSION['role'];

// Tambah Barang
if ($role == 'admin' && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah'])) {
    $kode_barang = sanitize($_POST['kode_barang']);
    $nama_barang = sanitize($_POST['nama_barang']);
    $kategori = sanitize($_POST['kategori']);
    $merk = sanitize($_POST['merk']);
    $jumlah = (int)$_POST['jumlah'];
    $gambar = uploadImage($_FILES['gambar']);
    if ($gambar) {
        $stmt = $conn->prepare("INSERT INTO barang (kode_barang, nama_barang, kategori, merk, jumlah, gambar) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssis", $kode_barang, $nama_barang, $kategori, $merk, $jumlah, $gambar);
        if ($stmt->execute()) {
            echo "<script>
                showNotification('Barang berhasil ditambahkan!', 'success');
                setTimeout(() => window.location.href = window.location.pathname, 1500);
            </script>";
        }
    } else {
        echo "<script>showNotification('Gagal mengunggah gambar!', 'error');</script>";
    }
}

// Edit Barang
if ($role == 'admin' && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $kode_barang = sanitize($_POST['kode_barang']);
    $nama_barang = sanitize($_POST['nama_barang']);
    $kategori = sanitize($_POST['kategori']);
    $merk = sanitize($_POST['merk']);
    $jumlah = (int)$_POST['jumlah'];
    $gambar = $_FILES['gambar']['size'] > 0 ? uploadImage($_FILES['gambar']) : $_POST['gambar_lama'];
    if ($gambar) {
        $stmt = $conn->prepare("UPDATE barang SET kode_barang=?, nama_barang=?, kategori=?, merk=?, jumlah=?, gambar=? WHERE id=?");
        $stmt->bind_param("ssssisi", $kode_barang, $nama_barang, $kategori, $merk, $jumlah, $gambar, $id);
        if ($stmt->execute()) {
            echo "<script>
                showNotification('Barang berhasil diubah!', 'success');
                setTimeout(() => window.location.href = window.location.pathname, 1500);
            </script>";
        }
    } else {
        echo "<script>showNotification('Gagal mengunggah gambar!', 'error');</script>";
    }
}

// Hapus Barang
if ($role == 'admin' && isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM barang WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "<script>
            showNotification('Barang berhasil dihapus!', 'success');
            setTimeout(() => window.location.href = window.location.pathname, 1500);
        </script>";
    }
}

$result = mysqli_query($conn, "SELECT * FROM barang");
?>

<!DOCTYPE html>
<html>
<head>
<link href="css/barang.css" rel="stylesheet">
</head>
<body>
    <h2 class="page-title"><i class="fas fa-boxes"></i> Daftar Barang</h2>
    <?php if ($role == 'admin') { ?>
        <button class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#tambahModal"><i class="fas fa-plus me-2"></i> Tambah Barang</button>
    <?php } ?>
    <div class="card">
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Merk</th>
                            <th>Jumlah</th>
                            <?php if ($role == 'admin') echo "<th>Aksi</th>"; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><img src="<?php echo $row['gambar']; ?>" alt="Gambar"></td>
                                <td><?php echo $row['kode_barang']; ?></td>
                                <td><?php echo $row['nama_barang']; ?></td>
                                <td><?php echo $row['kategori']; ?></td>
                                <td><?php echo $row['merk']; ?></td>
                                <td><?php echo $row['jumlah']; ?></td>
                                <?php if ($role == 'admin') { ?>
                                    <td>
                                        <button class="btn-action btn-edit" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>"><i class="fas fa-edit"></i></button>
                                        <a href="?hapus=<?php echo $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus?')"><i class="fas fa-trash"></i></a>
                                    </td>
                                <?php } ?>
                            </tr>
                            <?php if ($role == 'admin') { ?>
                                <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"><i class="fas fa-edit me-2"></i> Edit Barang</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="POST" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <input type="hidden" name="gambar_lama" value="<?php echo $row['gambar']; ?>">
                                                    <input type="text" name="kode_barang" value="<?php echo $row['kode_barang']; ?>" class="form-control" placeholder="Kode Barang" required>
                                                    <input type="text" name="nama_barang" value="<?php echo $row['nama_barang']; ?>" class="form-control" placeholder="Nama Barang" required>
                                                    <input type="text" name="kategori" value="<?php echo $row['kategori']; ?>" class="form-control" placeholder="Kategori" required>
                                                    <input type="text" name="merk" value="<?php echo $row['merk']; ?>" class="form-control" placeholder="Merk" required>
                                                    <input type="number" name="jumlah" value="<?php echo $row['jumlah']; ?>" class="form-control" placeholder="Jumlah" min="0" required>
                                                    <input type="file" name="gambar" class="form-control" accept="image/*">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-2"></i> Batal</button>
                                                    <button type="submit" name="edit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php if ($role == 'admin') { ?>
        <div class="modal fade" id="tambahModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-plus me-2"></i> Tambah Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                            <input type="text" name="kode_barang" class="form-control" placeholder="Kode Barang" required>
                            <input type="text" name="nama_barang" class="form-control" placeholder="Nama Barang" required>
                            <input type="text" name="kategori" class="form-control" placeholder="Kategori" required>
                            <input type="text" name="merk" class="form-control" placeholder="Merk" required>
                            <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" min="0" required>
                            <input type="file" name="gambar" class="form-control" accept="image/*" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-2"></i> Batal</button>
                            <button type="submit" name="tambah" class="btn btn-primary"><i class="fas fa-save me-2"></i> Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php } ?>

    <!-- JavaScript untuk Notifikasi -->
    <script>
        // Contoh sederhana showNotification, ganti dengan implementasi Anda jika ada
        function showNotification(message, type) {
            alert(message); // Ganti dengan logika notifikasi Anda
        }
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>