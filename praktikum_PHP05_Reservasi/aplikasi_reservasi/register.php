
<?php
session_start();
require "config/koneksi.php";

$pesan = "";

if (isset($_POST['daftar'])) {

    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        empty($nama) ||
        empty($username) ||
        empty($email) ||
        empty($password)
    ) {
        $pesan = "Semua data wajib diisi.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Email tidak valid.";

    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter.";

    } else {

        $cek = mysqli_prepare(
            $koneksi,
            "SELECT id FROM users
             WHERE username=? OR email=?"
        );

        mysqli_stmt_bind_param(
            $cek, "ss", $username, $email
        );

        mysqli_stmt_execute($cek);
        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) > 0) {

            $pesan = "Username atau email sudah digunakan.";

        } else {

            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = mysqli_prepare(
                $koneksi,
                "INSERT INTO users
                (nama, username, email, password)
                VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $nama,
                $username,
                $email,
                $hash
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php?daftar=1");
                exit;
            }

            $pesan = "Pendaftaran gagal.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Registrasi Client</title>

    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="auth-wrap">

    <div class="card auth-card p-4 p-md-5">

        <h3 class="fw-bold">Buat Akun</h3>

        <p class="text-secondary">
            Registrasi pelanggan ReservasiKu
        </p>

        <?php if ($pesan != "") { ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Username</label>
                <input type="text"
                       name="username"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       minlength="6"
                       required>
            </div>

            <button type="submit"
                    name="daftar"
                    class="btn btn-primary w-100">
                Daftar
            </button>

        </form>

        <p class="text-center mt-3">
            Sudah punya akun?
            <a href="login.php">Login</a>
        </p>

    </div>
</div>

</body>
</html>
