<?php
require_once 'config.php';

session_unset();
session_destroy();

header("Location: index.php");

echo "<script>
    document.addEventListener('DOMContentLoaded', function() {
        showLoader();
        showNotification('Berhasil logout!', 'success');
        setTimeout(() => window.location.href = 'index.php', 1500);
    });
</script>";
exit();
?>