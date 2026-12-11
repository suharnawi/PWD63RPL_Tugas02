
<?php
    require_once __DIR__ . '/../config/config.php';
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $page_title = $page_title ?? "ReservasiKu";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($page_title) ?></title>

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    
</head>
<body>
