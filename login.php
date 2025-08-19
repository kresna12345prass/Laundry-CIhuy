<?php
$title = "Login";
require 'header.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username']; 
            echo "<script>showLoader(); showNotification('Login berhasil!', 'success'); setTimeout(() => location.href='dashboard.php', 1000);</script>";
            exit();
        } else {
            echo "<script>showNotification('Password salah!', 'error');</script>";
        }
    } else {
        echo "<script>showNotification('Email tidak ditemukan!', 'error');</script>";
    }
}
?>

<head>
<link href="css/login.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <h2><i class="fas fa-sign-in-alt"></i> Login</h2>
            <form method="POST" onsubmit="showLoader()">
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required>
                    <i class="fas fa-envelope icon"></i>
                </div>
                <div class="form-group">
                    <input type="password" name="password" id="password" placeholder="Password" required>
                    <i class="fas fa-lock icon"></i>
                    <button type="button" class="toggle-password" onclick="togglePassword()"><i class="fas fa-eye"></i></button>
                </div>
                <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt me-2"></i> Login</button>
                <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
            </form>
            <div class="register-link">
                Belum punya akun? <a href="register.php">Daftar di sini</a>
            </div>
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