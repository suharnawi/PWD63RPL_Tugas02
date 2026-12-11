
<?php
require "../config/auth.php";
wajib_admin();

require "../config/koneksi.php";

if (isset($_POST['ubah_status'])) {

    $id = (int)$_POST['id'];
    $status = $_POST['status'];

    $valid = [
        'Menunggu',
        'Dikonfirmasi',
        'Ditolak',
        'Selesai'
    ];

    if (in_array($status, $valid, true)) {

        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE reservasi
             SET status=?
             WHERE id=?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $status,
            $id
        );

        mysqli_stmt_execute($stmt);
    }

    header("Location: reservasi.php");
    exit;
}

$data = mysqli_query(
    $koneksi,
    "SELECT r.*, u.nama AS pemilik
     FROM reservasi r
     JOIN users u ON r.user_id=u.id
     ORDER BY r.id DESC"
);

$page_title = "Data Reservasi";

require "../includes/header.php";
require "../includes/navbar.php";
?>

<div class="layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="content">

        <h3 class="fw-bold">Data Reservasi</h3>

        <p class="text-secondary">
            Kelola reservasi pelanggan.
        </p>

        <div class="card p-3">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Client</th>
                            <th>Nama Tamu</th>
                            <th>Jadwal</th>
                            <th>Jumlah</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while ($r = mysqli_fetch_assoc($data)) { ?>

                        <tr>

                            <td><?= e($r['kode_reservasi']) ?></td>

                            <td><?= e($r['pemilik']) ?></td>

                            <td>
                                <?= e($r['nama_tamu']) ?><br>
                                <small><?= e($r['no_hp']) ?></small>
                            </td>

                            <td>
                                <?= e($r['tanggal']) ?><br>
                                <?= e(substr($r['jam'], 0, 5)) ?>
                            </td>

                            <td><?= e($r['jumlah_orang']) ?></td>

                            <td><?= e($r['keperluan']) ?></td>

                            <td>

                                <form method="POST"
                                      class="d-flex gap-1">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= $r['id'] ?>">

                                    <select name="status"
                                            class="form-select form-select-sm">

                                        <?php
                                        foreach (
                                            [
                                                'Menunggu',
                                                'Dikonfirmasi',
                                                'Ditolak',
                                                'Selesai'
                                            ] as $st
                                        ) {
                                        ?>

                                            <option
                                                value="<?= $st ?>"
                                                <?= $r['status'] == $st ? 'selected' : '' ?>>

                                                <?= $st ?>

                                            </option>

                                        <?php } ?>

                                    </select>

                                    <button type="submit"
                                            name="ubah_status"
                                            class="btn btn-sm btn-primary">
                                        Simpan
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>
</div>

<?php require "../includes/footer.php"; ?>
