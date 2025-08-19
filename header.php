<?php
require_once 'config.php';
if (!isset($_SESSION['user']) && !in_array(basename($_SERVER['PHP_SELF']), ['index.php', 'login.php', 'register.php'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Inventory Management'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e3c72;
            --secondary: #2a5298;
            --accent: #00ddeb;
            --text-light: #ffffff;
            --bg-light: rgba(255, 255, 255, 0.1);
            --bg-dark: #0f1c3a;
            --shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            --danger: #dc3545;
            --success: #28a745;
            --warning: #ffc107;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--text-light);
            transition: all 0.5s ease;
            overflow-x: hidden;
        }

        body.dark-mode {
            background: linear-gradient(135deg, var(--bg-dark), var(--secondary));
        }

        /* Enhanced Sidebar Styles */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--secondary);
            padding: 30px 20px;
            box-shadow: var(--shadow);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            overflow-y: auto;
            will-change: transform, width;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        /* Logo and Toggle Button */
        .logo {
            font-size: 32px;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 50px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: fadeInDown 1s ease-out;
            position: relative;
            padding-right: 40px;
        }

        .logo-text {
            flex-grow: 1;
            text-align: center;
            transition: all 0.3s ease;
        }

        .sidebar-toggle {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: var(--text-light);
            cursor: pointer;
            transition: all 0.3s ease;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            z-index: 2;
        }

        .sidebar-toggle:hover {
            background: var(--accent);
            color: var(--primary);
            transform: translateY(-50%) scale(1.1);
        }

        /* Collapsed State */
        .sidebar.collapsed {
            overflow-x: hidden;
        }

        .sidebar.collapsed .logo {
            padding-right: 0;
            justify-content: center;
        }

        .sidebar.collapsed .logo-text,
        .sidebar.collapsed .nav-link span {
            opacity: 0;
            width: 0;
            height: 0;
            overflow: hidden;
            display: inline-block;
            transition: opacity 0.2s ease, width 0.3s ease 0.1s;
        }

        .sidebar.collapsed .sidebar-toggle {
            right: 50%;
            transform: translate(50%, -50%);
        }

        .sidebar.collapsed .sidebar-toggle i {
            transform: rotate(180deg);
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 14px 0;
        }

        .sidebar.collapsed .nav-link i {
            margin-right: 0;
            font-size: 24px;
        }

        /* Navigation Links */
        .nav-link {
            color: var(--text-light);
            padding: 14px 20px;
            border-radius: 12px;
            margin: 10px 0;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transition: all 0.4s ease;
        }

        .nav-link:hover::before, 
        .nav-link.active::before {
            left: 0;
        }

        .nav-link:hover, 
        .nav-link.active {
            background: var(--accent);
            color: var(--primary);
            transform: translateX(8px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .nav-link i {
            margin-right: 12px;
            font-size: 22px;
            transition: transform 0.3s ease;
        }

        .nav-link:hover i {
            transform: scale(1.2);
        }

        /* Content Area */
        .content {
            margin-left: 280px;
            padding: 40px;
            min-height: 100vh;
            background: rgba(255, 255, 255, 0.03);
            transition: margin-left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar.collapsed + .content {
            margin-left: 80px;
        }

        /* Improved Hamburger Button */
        .hamburger {
            display: none;
            font-size: 28px;
            background: rgba(0, 0, 0, 0.2);
            border: none;
            color: var(--text-light);
            cursor: pointer;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1100;
            transition: all 0.3s ease;
            padding: 8px;
            border-radius: 50%;
        }

        .hamburger:hover {
            color: var(--accent);
            background: rgba(0, 0, 0, 0.3);
            transform: rotate(90deg) scale(1.1);
        }

        /* Theme Toggle */
        .theme-toggle {
            position: absolute;
            bottom: 20px;
            left: 20px;
            background: var(--accent);
            color: var(--primary);
            border: none;
            padding: 12px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .theme-toggle:hover {
            transform: scale(1.15) rotate(15deg);
            box-shadow: var(--shadow);
        }

        /* Mobile responsive improvements */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                opacity: 0;
                width: 280px;
                transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
            }

            .sidebar.active {
                transform: translateX(0);
                opacity: 1;
            }

            .sidebar.collapsed {
                transform: translateX(-100%);
            }

            .sidebar.collapsed.active {
                transform: translateX(0);
                width: 280px;
            }

            .hamburger {
                display: block;
            }

            .sidebar-toggle {
                display: none;
            }

            .content {
                margin-left: 0;
            }

            /* Overlay for mobile */
            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s ease;
            }

            .sidebar-overlay.active {
                opacity: 1;
                pointer-events: all;
            }
        }

        /* Animation for sidebar items */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .nav-item {
            animation: slideIn 0.3s ease-out forwards;
            opacity: 0;
        }

        .nav-item:nth-child(1) { animation-delay: 0.1s; }
        .nav-item:nth-child(2) { animation-delay: 0.2s; }
        .nav-item:nth-child(3) { animation-delay: 0.3s; }
        .nav-item:nth-child(4) { animation-delay: 0.4s; }
        .nav-item:nth-child(5) { animation-delay: 0.5s; }

        /* Loader */
        .loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 3000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.4s ease;
        }

        .loader.active {
            opacity: 1;
            pointer-events: all;
        }

        .loader .spinner {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 10px solid var(--bg-light);
            border-top: 10px solid var(--accent);
            animation: spin 1s ease-in-out infinite, pulse 1.5s ease-in-out infinite;
            position: relative;
        }

        .loader .spinner::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 40px;
            height: 40px;
            background: var(--accent);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            animation: pulseInner 1.5s ease-in-out infinite;
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            max-width: 400px;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: var(--shadow);
            z-index: 2000;
            display: none;
            font-weight: 500;
            backdrop-filter: blur(5px);
            animation: slideInRight 0.5s ease-out, fadeOut 0.5s ease-out 3s forwards;
        }

        .notification.success {
            background: rgba(40, 167, 69, 0.9);
            color: #fff;
        }

        .notification.error {
            background: rgba(220, 53, 69, 0.9);
            color: #fff;
        }

        .notification i {
            margin-right: 12px;
            font-size: 24px;
            vertical-align: middle;
        }

        /* Animations */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        @keyframes pulseInner {
            0% { transform: translate(-50%, -50%) scale(0.5); opacity: 0.5; }
            50% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
            100% { transform: translate(-50%, -50%) scale(0.5); opacity: 0.5; }
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <?php if (!in_array(basename($_SERVER['PHP_SELF']), ['index.php', 'login.php', 'register.php'])) { ?>
        <button class="hamburger" onclick="toggleSidebar()" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
        <div class="sidebar" id="sidebar">
            <div class="logo">
                <i class="fas fa-warehouse"></i>
                <span class="logo-text">Pinjamku</span>
                <button class="sidebar-toggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
                    <i class="fas fa-chevron-left"></i>
                </button>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
                <li class="nav-item"><a href="barang.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'barang.php' ? 'active' : ''; ?>"><i class="fas fa-boxes"></i> <span>Barang</span></a></li>
                <li class="nav-item"><a href="peminjaman.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'peminjaman.php' ? 'active' : ''; ?>"><i class="fas fa-cart-arrow-down"></i> <span>Peminjaman</span></a></li>
                <li class="nav-item"><a href="pengembalian.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pengembalian.php' ? 'active' : ''; ?>"><i class="fas fa-undo"></i> <span>Pengembalian</span></a></li>
                <li class="nav-item"><a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
            <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Theme"><i class="fas fa-moon"></i></button>
        </div>
        <div class="content">
    <?php } ?>
    <div id="notification" class="notification"></div>
    <div id="loader" class="loader"><div class="spinner"></div></div>
    
    <script>
        // Enhanced sidebar toggle functionality
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const isMobile = window.innerWidth <= 992;
            
            if (isMobile) {
                // Mobile behavior
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
                
                // Lock body scroll when sidebar is open
                document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
            } else {
                // Desktop behavior
                sidebar.classList.toggle('collapsed');
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            }
        }

        // Close sidebar when clicking on overlay
        document.getElementById('sidebarOverlay')?.addEventListener('click', toggleSidebar);

        // Auto-close sidebar when clicking a nav link on mobile
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 992) {
                    toggleSidebar();
                }
            });
        });

        // Handle window resize
        function handleResize() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const isMobile = window.innerWidth <= 992;
            
            if (isMobile) {
                // Mobile view - ensure sidebar is hidden by default
                sidebar.classList.remove('collapsed');
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            } else {
                // Desktop view - restore collapsed state
                const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                if (isCollapsed) {
                    sidebar.classList.add('collapsed');
                } else {
                    sidebar.classList.remove('collapsed');
                }
                overlay.classList.remove('active');
            }
        }

        // Theme toggle function
        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
            const icon = document.querySelector('.theme-toggle i');
            icon.classList.toggle('fa-moon');
            icon.classList.toggle('fa-sun');
        }

        // Notification function
        function showNotification(message, type = 'success') {
            const notif = document.getElementById('notification');
            notif.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${message}`;
            notif.className = `notification ${type}`;
            notif.style.display = 'flex';
            notif.style.alignItems = 'center';
            setTimeout(() => notif.style.display = 'none', 3500);
        }

        // Loader functions
        function showLoader() {
            const loader = document.getElementById('loader');
            loader.classList.add('active');
        }

        function hideLoader() {
            const loader = document.getElementById('loader');
            loader.classList.remove('active');
        }

        // Initialize on load
        window.addEventListener('DOMContentLoaded', () => {
            handleResize();
            
            // Theme initialization
            if (localStorage.getItem('theme') === 'dark') {
                document.body.classList.add('dark-mode');
                document.querySelector('.theme-toggle i').classList.replace('fa-moon', 'fa-sun');
            }
            
            // Sidebar initialization for desktop
            if (window.innerWidth > 992) {
                const sidebar = document.getElementById('sidebar');
                if (sidebar) {
                    const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                    sidebar.classList.toggle('collapsed', isCollapsed);
                }
            }
        });

        // Add resize event listener
        window.addEventListener('resize', handleResize);
    </script>
</body>
</html>