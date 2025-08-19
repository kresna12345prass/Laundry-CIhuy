<?php
$title = "Register";
require 'header.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);
    if ($stmt->execute()) {
        echo "<script>showLoader(); showNotification('Pendaftaran berhasil! Silakan login.', 'success'); setTimeout(() => location.href='login.php', 1000);</script>";
        exit();
    } else {
        echo "<script>showNotification('Pendaftaran gagal, email atau username mungkin sudah terdaftar!', 'error');</script>";
    }
}
?>

<head>
<link href="css/register.css" rel="stylesheet">
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <h2><i class="fas fa-user-plus"></i> Register</h2>
            <form method="POST" onsubmit="showLoader()">
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username" required>
                    <i class="fas fa-user icon"></i>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required>
                    <i class="fas fa-envelope icon"></i>
                </div>
                <div class="form-group">
                    <input type="password" name="password" id="password" placeholder="Password" required>
                    <i class="fas fa-lock icon"></i>
                    <button type="button" class="toggle-password" onclick="togglePassword()"><i class="fas fa-eye"></i></button>
                </div>
                <button type="submit" class="btn-register"><i class="fas fa-user-plus me-2"></i> Register</button>
                <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const icon = document.querySelector('.toggle-password i');
            pwd.type = pwd.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        }
    </script>
</body>
</html>