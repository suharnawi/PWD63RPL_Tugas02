
<?php
require "../config/auth.php";
wajib_login();

if ($_SESSION['role'] != 'client') {
    header("Location: ../admin/dashboard.php");
    exit;
}

require "../config/koneksi.php";

$uid = $_SESSION['user_id'];

$q = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
     FROM reservasi WHERE user_id=$uid"
);
$total = mysqli_fetch_assoc($q)['total'];

$q = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
     FROM reservasi
     WHERE user_id=$uid AND status='Menunggu'"
);
$menunggu = mysqli_fetch_assoc($q)['total'];

$q = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
     FROM reservasi
     WHERE user_id=$uid AND status='Dikonfirmasi'"
);
$ok = mysqli_fetch_assoc($q)['total'];

$page_title = "Dashboard Client";

require "../includes/header.php";
require "../includes/navbar.php";
?>

<div class="layout">

    <?php include "../includes/sidebar_client.php"; ?>

    <main class="content">

        <div class="d-flex justify-content-between
                    flex-wrap gap-2 mb-4">

            <div>
                <h3 class="fw-bold">Dashboard Client</h3>
                <p class="text-secondary">
                    Selamat datang di ReservasiKu.
                </p>
            </div>

            <a href="tambah.php"
               class="btn btn-primary align-self-start">
                + Buat Reservasi
            </a>

        </div>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="card p-4">
                    <div class="text-secondary">
                        Total Reservasi
                    </div>
                    <div class="stat"><?= $total ?></div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4">
                    <div class="text-secondary">
                        Menunggu
                    </div>
                    <div class="stat"><?= $menunggu ?></div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4">
                    <div class="text-secondary">
                        Dikonfirmasi
                    </div>
                    <div class="stat"><?= $ok ?></div>
                </div>
            </div>

        </div>

        <div class="card p-4 mt-4">

            <h5 class="fw-bold">
                Buat Reservasi Baru
            </h5>

            <p class="text-secondary">
                Silakan buat reservasi sesuai kebutuhan Anda.
            </p>

            <a href="tambah.php"
               class="btn btn-outline-primary align-self-start">
                Buat Reservasi
            </a>

        </div>

    </main>
</div>

<?php require "../includes/footer.php"; ?>
