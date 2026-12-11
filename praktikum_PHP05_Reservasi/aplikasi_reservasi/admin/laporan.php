
<?php
require "../config/auth.php";
wajib_admin();

require "../config/koneksi.php";

$data = mysqli_query(
    $koneksi,
    "SELECT status, COUNT(*) AS jumlah
     FROM reservasi
     GROUP BY status"
);

$page_title = "Laporan Reservasi";

require "../includes/header.php";
require "../includes/navbar.php";
?>

<div class="layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="content">

        <h3 class="fw-bold">Laporan Reservasi</h3>

        <p class="text-secondary">
            Rekapitulasi reservasi berdasarkan status.
        </p>

        <div class="card p-4">

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>Status Reservasi</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $grand = 0;

                    while ($r = mysqli_fetch_assoc($data)) {

                        $grand += $r['jumlah'];
                    ?>

                        <tr>
                            <td><?= e($r['status']) ?></td>
                            <td><?= e($r['jumlah']) ?></td>
                        </tr>

                    <?php } ?>

                    </tbody>

                    <tfoot>
                        <tr class="fw-bold">
                            <td>Total Reservasi</td>
                            <td><?= $grand ?></td>
                        </tr>
                    </tfoot>

                </table>

            </div>

            <button onclick="window.print()"
                    class="btn btn-outline-primary align-self-start">
                Cetak Laporan
            </button>

        </div>

    </main>
</div>

<?php require "../includes/footer.php"; ?>
