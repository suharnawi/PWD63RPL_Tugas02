
<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    function wajib_login() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ../login.php");
            exit;
        }
    }

    function wajib_admin() {
        wajib_login();

        if ($_SESSION['role'] !== 'admin') {
            header("Location: ../client/reservasi.php");
            exit;
        }
    }

    function e($data) {
        return htmlspecialchars(
            (string)$data,
            ENT_QUOTES,
            'UTF-8'
        );
    }
?>
