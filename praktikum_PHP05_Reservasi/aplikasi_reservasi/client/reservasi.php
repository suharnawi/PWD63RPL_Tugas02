
<?php
require "../config/auth.php";
wajib_login();

if ($_SESSION['role'] != 'client') {
    header("Location: ../admin/dashboard.php");
    exit;
}

require "../config/koneksi.php";

$uid = $_SESSION['user_id'];

if (isset($_POST['hapus'])) {

    $id = (int)$_POST['id'];

    $stmt = mysqli_prepare(
        $koneksi,
        "DELETE FROM reservasi
         WHERE id=? AND user_id=?
         AND status='Menunggu'"
    );

    mysqli_stmt_bind_param($stmt, "ii", $id, $uid);
    mysqli_stmt_execute($stmt);

    header("Location: reservasi.php");
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM reservasi
     WHERE user_id=?
     ORDER BY id DESC"
);

mysqli_stmt_bind_param($stmt, "i", $uid);
mysqli_stmt_execute($stmt);

$data = mysqli_stmt_get_result($stmt);

$page_title = "Reservasi Saya";

require "../includes/header.php";
require "../includes/navbar.php";
?>

<div class="layout">

    <?php include "../includes/sidebar_client.php"; ?>

    <main class="content">

        <div class="d-flex justify-content-between mb-3">

            <div>
                <h3 class="fw-bold">Reservasi Saya</h3>
                <p class="text-secondary">
                    Daftar reservasi Anda.
                </p>
            </div>

            <a href="tambah.php"
               class="btn btn-primary align-self-start">
                + Tambah
            </a>

        </div>

        <?php if (isset($_GET['sukses'])) { ?>
            <div class="alert alert-success">
                Reservasi berhasil disimpan.
            </div>
        <?php } ?>

        <div class="card p-3">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Jumlah</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while ($r = mysqli_fetch_assoc($data)) { ?>

                        <tr>

                            <td><?= e($r['kode_reservasi']) ?></td>

                            <td><?= e($r['tanggal']) ?></td>

                            <td><?= e(substr($r['jam'], 0, 5)) ?></td>

                            <td><?= e($r['jumlah_orang']) ?></td>

                            <td><?= e($r['keperluan']) ?></td>

                            <td>
                                <?php
                                $warna = 'warning';

                                if ($r['status'] == 'Dikonfirmasi') {
                                    $warna = 'success';
                                } elseif ($r['status'] == 'Ditolak') {
                                    $warna = 'danger';
                                } elseif ($r['status'] == 'Selesai') {
                                    $warna = 'primary';
                                }
                                ?>

                                <span class="badge text-bg-<?= $warna ?>">
                                    <?= e($r['status']) ?>
                                </span>
                            </td>

                            <td>

                                <?php if ($r['status'] == 'Menunggu') { ?>

                                    <form method="POST"
                                          onsubmit="return confirm('Hapus reservasi?')">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= $r['id'] ?>">

                                        <button type="submit"
                                                name="hapus"
                                                class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>

                                    </form>

                                <?php } else { ?>

                                    <span class="text-secondary">-</span>

                                <?php } ?>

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
