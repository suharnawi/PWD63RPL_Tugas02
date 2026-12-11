
<?php
    session_start();

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit;
    }

    if ($_SESSION['role'] != 'admin') {
        header("Location: ../client/index.php");
        exit;
    }

    header("Location: dashboard.php");
    exit;
?>
