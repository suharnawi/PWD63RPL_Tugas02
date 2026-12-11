
<?php
require "../config/auth.php";
wajib_admin();

require "../config/koneksi.php";

if (isset($_POST['ubah_role'])) {

    $id = (int)$_POST['id'];
    $role = $_POST['role'];

    if (
        in_array($role, ['admin', 'client'], true) &&
        $id != $_SESSION['user_id']
    ) {

        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE users SET role=? WHERE id=?"
        );

        mysqli_stmt_bind_param(
            $stmt, "si", $role, $id
        );

        mysqli_stmt_execute($stmt);
    }

    header("Location: pengguna.php");
    exit;
}

$data = mysqli_query(
    $koneksi,
    "SELECT id, nama, username, email, role
     FROM users ORDER BY id DESC"
);

$page_title = "Data Pengguna";

require "../includes/header.php";
require "../includes/navbar.php";
?>

<div class="layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="content">

        <h3 class="fw-bold">Data Pengguna</h3>

        <p class="text-secondary">
            Pengelolaan akun Client dan Admin.
        </p>

        <div class="card p-3">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Ubah Role</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while ($r = mysqli_fetch_assoc($data)) { ?>

                        <tr>

                            <td><?= e($r['nama']) ?></td>

                            <td><?= e($r['username']) ?></td>

                            <td><?= e($r['email']) ?></td>

                            <td>
                                <?php
                                $warna = ($r['role'] == 'admin')
                                    ? 'danger'
                                    : 'primary';
                                ?>

                                <span class="badge text-bg-<?= $warna ?>">
                                    <?= e($r['role']) ?>
                                </span>
                            </td>                            

                            <td>

                                <?php if ($r['id'] != $_SESSION['user_id']) { ?>

                                    <form method="POST"
                                          class="d-flex gap-2">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= $r['id'] ?>">

                                        <select name="role"
                                                class="form-select form-select-sm">

                                            <option value="client"
                                                <?= $r['role'] == 'client' ? 'selected' : '' ?>>
                                                Client
                                            </option>

                                            <option value="admin"
                                                <?= $r['role'] == 'admin' ? 'selected' : '' ?>>
                                                Admin
                                            </option>

                                        </select>

                                        <button name="ubah_role"
                                                class="btn btn-sm btn-primary">
                                            Ubah
                                        </button>

                                    </form>

                                <?php } else { ?>

                                    <span class="text-secondary">
                                        Akun Anda
                                    </span>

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
