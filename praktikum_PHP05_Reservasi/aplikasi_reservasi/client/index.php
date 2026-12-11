
<?php
session_start();

// Periksa apakah sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Pastikan role adalah client
if ($_SESSION['role'] != 'client') {
    header("Location: ../admin/index.php");
    exit;
}

// Arahkan ke dashboard client
header("Location: dashboard.php");
exit;
?>
