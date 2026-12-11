
<?php
session_start();
require "config/koneksi.php";

$pesan = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {

        $pesan = "Username dan password wajib diisi.";

    } else {

        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT * FROM users
             WHERE username=? LIMIT 1"
        );

        mysqli_stmt_bind_param(
            $stmt, "s", $username
        );

        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($hasil);

        if (
            $user &&
            password_verify($password, $user['password'])
        ) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if (isset($_POST['ingat'])) {

                setcookie(
                    "username_ingat",
                    $username,
                    time() + (86400 * 30),
                    "/"
                );

            } else {

                setcookie(
                    "username_ingat",
                    "",
                    time() - 3600,
                    "/"
                );
            }

            if ($user['role'] == 'admin') {

                header("Location: admin/dashboard.php");

            } else {

                header("Location: client/dashboard.php");
            }

            exit;

        } else {

            $pesan = "Username atau password salah.";
        }
    }
}

$ingat = $_COOKIE['username_ingat'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Login ReservasiKu</title>

    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="auth-wrap">

    <div class="card auth-card p-4 p-md-5">

        <h3 class="fw-bold">Selamat Datang</h3>

        <p class="text-secondary">
            Login ke sistem ReservasiKu
        </p>

        <?php if (isset($_GET['daftar'])) { ?>
            <div class="alert alert-success">
                Registrasi berhasil. Silakan login.
            </div>
        <?php } ?>

        <?php if ($pesan != "") { ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label>Username</label>

                <input type="text"
                       name="username"
                       class="form-control"
                       value="<?= htmlspecialchars($ingat) ?>"
                       required>
            </div>

            <div class="mb-3">
                <label>Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       required>
            </div>

            <div class="form-check mb-3">

                <input type="checkbox"
                       name="ingat"
                       id="ingat"
                       class="form-check-input">

                <label for="ingat"
                       class="form-check-label">
                    Ingat username
                </label>

            </div>

            <button type="submit"
                    name="login"
                    class="btn btn-primary w-100">
                Login
            </button>

        </form>

        <p class="text-center mt-3">
            Belum punya akun?
            <a href="register.php">Daftar</a>
        </p>

    </div>
</div>

</body>
</html>
