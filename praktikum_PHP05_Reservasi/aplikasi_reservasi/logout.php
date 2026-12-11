
<?php
session_start();

$_SESSION = [];

session_destroy();

setcookie(
    "username_ingat",
    "",
    time() - 3600,
    "/"
);

header("Location: login.php");
exit;
?>
