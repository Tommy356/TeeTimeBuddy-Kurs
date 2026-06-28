<?php $admin_page = basename($_SERVER['PHP_SELF']); ?>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color:var(--ttb-color-primary-dark)">
    <div class="container-fluid">

        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= BASE_URL ?>/admin/index.php">
            <img src="<?= BASE_URL ?>/assets/img/logo-icon-transparent.svg"
                 alt="TeeTimeBuddy"
                 style="height:28px;width:auto;">
            Admin
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#adminNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $admin_page === 'index.php' ? 'active' : '' ?>"
                       href="<?= BASE_URL ?>/admin/index.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $admin_page === 'mitglieder.php' ? 'active' : '' ?>"
                       href="<?= BASE_URL ?>/admin/mitglieder.php">Mitglieder</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $admin_page === 'ankuendigungen.php' ? 'active' : '' ?>"
                       href="<?= BASE_URL ?>/admin/ankuendigungen.php">Ankündigungen</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $admin_page === 'clubs.php' ? 'active' : '' ?>"
                       href="<?= BASE_URL ?>/admin/clubs.php">Clubs</a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item d-flex align-items-center me-3">
                    <a class="nav-link text-white" href="<?= BASE_URL ?>/index.php">← Zur App</a>
                </li>
                <li class="nav-item d-flex align-items-center">
                    <a class="btn btn-outline-light btn-sm"
                       href="<?= BASE_URL ?>/logout.php">Logout</a>
                </li>
            </ul>
        </div>

    </div>
</nav>
