
<?php
require_once "../config/auth.php";
require_once "../config/koneksi.php";

wajib_admin();

// =====================================
// FILTER LAPORAN
// =====================================
$tanggal_awal  = $_GET['tanggal_awal'] ?? '';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '';
$status        = $_GET['status'] ?? '';
$cari          = $_GET['cari'] ?? '';

// Query dengan prepared statement
$sql = "SELECT r.*, u.nama AS nama_user
        FROM reservasi r
        LEFT JOIN users u ON r.user_id = u.id
        WHERE (? = '' OR r.tanggal >= ?)
        AND (? = '' OR r.tanggal <= ?)
        AND (? = '' OR r.status = ?)
        AND (
            ? = '' OR
            r.kode_reservasi LIKE ? OR
            r.nama_tamu LIKE ? OR
            r.no_hp LIKE ?
        )
        ORDER BY r.tanggal DESC, r.jam DESC";

$stmt = $koneksi->prepare($sql);

$keyword = "%$cari%";

$stmt->bind_param(
    "ssssssssss",
    $tanggal_awal, $tanggal_awal,
    $tanggal_akhir, $tanggal_akhir,
    $status, $status,
    $cari, $keyword, $keyword, $keyword
);

$stmt->execute();
$result = $stmt->get_result();

// =====================================
// REKAPITULASI
// =====================================
$total_reservasi = 0;
$total_tamu = 0;

$menunggu = 0;
$dikonfirmasi = 0;
$ditolak = 0;
$selesai = 0;

$data = [];

while ($row = $result->fetch_assoc()) {

    $data[] = $row;

    $total_reservasi++;
    $total_tamu += $row['jumlah_orang'];

    if ($row['status'] == 'Menunggu') {
        $menunggu++;
    } elseif ($row['status'] == 'Dikonfirmasi') {
        $dikonfirmasi++;
    } elseif ($row['status'] == 'Ditolak') {
        $ditolak++;
    } elseif ($row['status'] == 'Selesai') {
        $selesai++;
    }
}

$stmt->close();

// =====================================
// EXPORT CSV
// =====================================
if (isset($_GET['export'])) {

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=laporan_reservasi.csv');

    $output = fopen('php://output', 'w');

    // BOM agar Excel membaca UTF-8
    fwrite($output, "\xEF\xBB\xBF");

    fputcsv($output, [
        'Kode Reservasi',
        'Nama Tamu',
        'No HP',
        'Tanggal',
        'Jam',
        'Jumlah Orang',
        'Keperluan',
        'Catatan',
        'Status',
        'Tanggal Pendaftaran'
    ]);

    foreach ($data as $d) {
        fputcsv($output, [
            $d['kode_reservasi'],
            $d['nama_tamu'],
            $d['no_hp'],
            $d['tanggal'],
            $d['jam'],
            $d['jumlah_orang'],
            $d['keperluan'],
            $d['catatan'],
            $d['status'],
            $d['created_at']
        ]);
    }

    fclose($output);
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Laporan Reservasi</title>

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

<style>
body {
    background: #f1f5f9;
}

.content {
    padding: 25px;
}

.card {
    border: none;
    border-radius: 12px;
}

.stat {
    font-size: 27px;
    font-weight: bold;
}

.table th {
    white-space: nowrap;
}

@media print {
    .no-print {
        display: none !important;
    }

    body {
        background: white;
    }

    .content {
        padding: 0;
    }

    .card {
        box-shadow: none !important;
    }

    table {
        font-size: 10px;
    }

    @page {
        size: landscape;
        margin: 10mm;
    }
}
</style>
</head>

<body>

<div class="container-fluid content">

    <!-- JUDUL -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold">Laporan Reservasi</h3>
            <p class="text-muted">
                Rekapitulasi dan detail seluruh data reservasi
            </p>
        </div>

        <div class="no-print">
            <button onclick="window.print()"
                    class="btn btn-primary">
                Cetak Laporan
            </button>

            <a href="?<?= e(http_build_query($_GET)) ?>&export=1"
               class="btn btn-success">
                Export Excel
            </a>

            <a href="index.php" class="btn text-white"
            style="background: linear-gradient(135deg, #ff0000, #764ba2);
                    border: none; border-radius: 8px; padding: 9px 18px; font-weight: 600;">
                &larr; Kembali
            </a>           
        </div>

    </div>

    <!-- FILTER -->
    <div class="card shadow-sm mb-4 no-print">
        <div class="card-body">

            <form method="GET">

                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">
                            Tanggal Awal
                        </label>

                        <input type="date"
                               name="tanggal_awal"
                               class="form-control"
                               value="<?= e($tanggal_awal) ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                               name="tanggal_akhir"
                               class="form-control"
                               value="<?= e($tanggal_akhir) ?>">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">
                            Status
                        </label>

                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>

                            <?php
                            $daftar_status = [
                                'Menunggu',
                                'Dikonfirmasi',
                                'Ditolak',
                                'Selesai'
                            ];

                            foreach ($daftar_status as $s):
                            ?>

                            <option value="<?= e($s) ?>"
                                <?= $status == $s ? 'selected' : '' ?>>
                                <?= e($s) ?>
                            </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            Pencarian
                        </label>

                        <input type="text"
                               name="cari"
                               class="form-control"
                               placeholder="Kode, nama tamu, nomor HP"
                               value="<?= e($cari) ?>">
                    </div>

                    <div class="col-12">

                        <button type="submit"
                                class="btn btn-primary">
                            Tampilkan Laporan
                        </button>

                        <a href="laporan.php"
                           class="btn btn-secondary">
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>
    </div>

    <!-- RINGKASAN -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Total Reservasi</div>
                    <div class="stat text-primary">
                        <?= $total_reservasi ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Total Tamu</div>
                    <div class="stat text-success">
                        <?= $total_tamu ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Menunggu</div>
                    <div class="stat text-warning">
                        <?= $menunggu ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Dikonfirmasi</div>
                    <div class="stat text-info">
                        <?= $dikonfirmasi ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- REKAP STATUS -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">
                Rekapitulasi Status Reservasi
            </h5>

            <div class="row text-center">

                <div class="col-md-3">
                    <h4 class="text-warning"><?= $menunggu ?></h4>
                    Menunggu
                </div>

                <div class="col-md-3">
                    <h4 class="text-info"><?= $dikonfirmasi ?></h4>
                    Dikonfirmasi
                </div>

                <div class="col-md-3">
                    <h4 class="text-danger"><?= $ditolak ?></h4>
                    Ditolak
                </div>

                <div class="col-md-3">
                    <h4 class="text-success"><?= $selesai ?></h4>
                    Selesai
                </div>

            </div>

        </div>
    </div>

    <!-- DETAIL LAPORAN -->
    <div class="card shadow-sm">

        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-bold">Detail Data Reservasi</h5>

                <span class="text-muted">
                    Jumlah data: <?= $total_reservasi ?>
                </span>
            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Tamu</th>
                            <th>No HP</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Orang</th>
                            <th>Keperluan</th>
                            <th>Catatan</th>
                            <th>Status</th>
                            <th>Pendaftaran</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($total_reservasi > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($data as $d): ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td>
                                <strong>
                                    <?= e($d['kode_reservasi']) ?>
                                </strong>
                            </td>

                            <td><?= e($d['nama_tamu']) ?></td>

                            <td><?= e($d['no_hp']) ?></td>

                            <td>
                                <?= date('d-m-Y', strtotime($d['tanggal'])) ?>
                            </td>

                            <td>
                                <?= date('H:i', strtotime($d['jam'])) ?>
                            </td>

                            <td class="text-center">
                                <?= e($d['jumlah_orang']) ?>
                            </td>

                            <td><?= e($d['keperluan']) ?></td>

                            <td><?= e($d['catatan']) ?></td>

                            <td>

                                <?php
                                $warna = [
                                    'Menunggu' => 'warning',
                                    'Dikonfirmasi' => 'info',
                                    'Ditolak' => 'danger',
                                    'Selesai' => 'success'
                                ];

                                $badge = $warna[$d['status']] ?? 'secondary';
                                ?>

                                <span class="badge bg-<?= $badge ?>">
                                    <?= e($d['status']) ?>
                                </span>

                            </td>

                            <td>
                                <?= date(
                                    'd-m-Y H:i',
                                    strtotime($d['created_at'])
                                ) ?>
                            </td>

                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="11"
                                class="text-center text-muted">
                                Data reservasi tidak ditemukan.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="6" class="text-end">
                                Total Jumlah Tamu
                            </td>
                            <td class="text-center">
                                <?= $total_tamu ?>
                            </td>
                            <td colspan="4"></td>
                        </tr>
                    </tfoot>

                </table>

            </div>

        </div>
    </div>

    <!-- FOOTER LAPORAN -->
    <div class="text-end mt-4">
        <small class="text-muted">
            Dicetak pada:
            <?= date('d-m-Y H:i:s') ?>
        </small>
    </div>

</div>

<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
