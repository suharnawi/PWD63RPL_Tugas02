
<nav class="navbar navbar-expand-lg navbar-dark topbar px-3">

    <a class="navbar-brand fw-bold" href="#">
        ReservasiKu
    </a>

    <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navMenu">

        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">

        <div class="navbar-nav ms-auto">

            <span class="nav-link text-white">
                Halo, <?= e($_SESSION['nama'] ?? 'Pengguna') ?>
            </span>

            <a href="../logout.php" class="btn text-white"
            style="background: linear-gradient(123deg, #ffff00, #ff0000);
                    border: none; border-radius: 8px; padding: 9px 18px; font-weight: 450;">
                Logout
            </a>                

        </div>
    </div>
</nav>
