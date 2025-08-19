<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db = "inventory_management";

$conn = mysqli_connect($host, $user, $pass, $db, 3307);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function uploadImage($file, $target_dir = "uploads/") {
    if (!file_exists($target_dir)) mkdir($target_dir, 0755, true);
    $filename = time() . "_" . basename($file["name"]);
    $target_file = $target_dir . $filename;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_types = ["jpg", "jpeg", "png", "gif"];
    
    $check = getimagesize($file["tmp_name"]);
    if ($check === false || !in_array($imageFileType, $allowed_types) || !move_uploaded_file($file["tmp_name"], $target_file)) {
        return false;
    }
    return $target_file;
}

function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}
?>