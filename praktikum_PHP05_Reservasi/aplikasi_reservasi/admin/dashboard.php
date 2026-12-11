
<?php
require "../config/auth.php";
wajib_admin();

require "../config/koneksi.php";

$total = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS n FROM reservasi"
    )
)['n'];

$wait = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS n
         FROM reservasi WHERE status='Menunggu'"
    )
)['n'];

$users = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS n
         FROM users WHERE role='client'"
    )
)['n'];

$page_title = "Dashboard Admin";

require "../includes/header.php";
require "../includes/navbar.php";
?>

<div class="layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="content">

        <h3 class="fw-bold">Dashboard Admin</h3>

        <p class="text-secondary">
            Ringkasan pengelolaan sistem reservasi.
        </p>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="card p-4">
                    <div class="text-secondary">
                        Total Reservasi
                    </div>

                    <div class="stat">
                        <?= $total ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4">
                    <div class="text-secondary">
                        Menunggu Konfirmasi
                    </div>

                    <div class="stat">
                        <?= $wait ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4">
                    <div class="text-secondary">
                        Total Client
                    </div>

                    <div class="stat">
                        <?= $users ?>
                    </div>
                </div>
            </div>

        </div>

        <div class="card p-4 mt-4">

            <h5 class="fw-bold">
                Pengelolaan Reservasi
            </h5>

            <p class="text-secondary">
                Periksa dan konfirmasi reservasi pelanggan.
            </p>

            <a href="reservasi.php"
               class="btn btn-primary align-self-start">
                Kelola Reservasi
            </a>

        </div>

    </main>
</div>

<?php require "../includes/footer.php"; ?>
