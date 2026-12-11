
<?php
require "../config/auth.php";
wajib_login();

if ($_SESSION['role'] != 'client') {
    header("Location: ../admin/dashboard.php");
    exit;
}

require "../config/koneksi.php";

$pesan = "";

if (isset($_POST['simpan'])) {

    $nama = trim($_POST['nama_tamu'] ?? '');
    $hp = trim($_POST['no_hp'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $jam = $_POST['jam'] ?? '';
    $jumlah = (int)($_POST['jumlah_orang'] ?? 0);
    $keperluan = trim($_POST['keperluan'] ?? '');
    $catatan = trim($_POST['catatan'] ?? '');

    if (
        empty($nama) ||
        empty($hp) ||
        empty($tanggal) ||
        empty($jam) ||
        empty($keperluan) ||
        $jumlah < 1
    ) {
        $pesan = "Lengkapi semua data dengan benar.";

    } elseif ($tanggal < date('Y-m-d')) {

        $pesan = "Tanggal tidak boleh di masa lalu.";

    } else {

        $kode = "RSV" . date("ymd") .
                strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

        $uid = $_SESSION['user_id'];

        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO reservasi
            (user_id, kode_reservasi, nama_tamu,
             no_hp, tanggal, jam, jumlah_orang,
             keperluan, catatan)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "isssssiss",
            $uid,
            $kode,
            $nama,
            $hp,
            $tanggal,
            $jam,
            $jumlah,
            $keperluan,
            $catatan
        );

        if (mysqli_stmt_execute($stmt)) {

            header("Location: reservasi.php?sukses=1");
            exit;

        } else {

            $pesan = "Reservasi gagal disimpan.";
        }
    }
}

$page_title = "Tambah Reservasi";

require "../includes/header.php";
require "../includes/navbar.php";
?>

<div class="layout">

    <?php include "../includes/sidebar_client.php"; ?>

    <main class="content">

        <h3 class="fw-bold">Buat Reservasi</h3>

        <p class="text-secondary">
            Silakan masukkan data reservasi.
        </p>

        <div class="card p-4">

            <?php if (!empty($pesan)) { ?>
                <div class="alert alert-danger">
                    <?= e($pesan) ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            Nama Tamu
                        </label>

                        <input type="text"
                               name="nama_tamu"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Nomor HP
                        </label>

                        <input type="text"
                               name="no_hp"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Tanggal Reservasi
                        </label>

                        <input type="date"
                               name="tanggal"
                               min="<?= date('Y-m-d') ?>"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Jam Reservasi
                        </label>

                        <input type="time"
                               name="jam"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Jumlah Orang
                        </label>

                        <input type="number"
                               name="jumlah_orang"
                               min="1"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Keperluan
                        </label>

                        <input type="text"
                               name="keperluan"
                               class="form-control"
                               placeholder="Contoh: Pertemuan keluarga"
                               required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">
                            Catatan Tambahan
                        </label>

                        <textarea name="catatan"
                                  class="form-control"
                                  rows="3"></textarea>
                    </div>

                </div>

                <div class="mt-4">

                    <button type="submit"
                            name="simpan"
                            class="btn btn-primary">
                        Simpan Reservasi
                    </button>

                    <a href="dashboard.php"
                       class="btn btn-light">
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </main>
</div>

<?php require "../includes/footer.php"; ?>
