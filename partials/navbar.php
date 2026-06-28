<?php $current_page = basename($_SERVER['PHP_SELF']); ?>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color:var(--ttb-color-primary)">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <img src="<?= BASE_URL ?>/assets/img/logo-horizontal.svg"
                 alt="TeeTimeBuddy"
                 class="logo-horizontal">
            <img src="<?= BASE_URL ?>/assets/img/logo-icon.svg"
                 alt="TeeTimeBuddy"
                 class="logo-icon">
        </a>

        <?php if ($current_page !== 'welcome.php'): ?>
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'angebote.php' ? 'active' : '' ?>"
                       href="angebote.php">Spielangebote</a>
                </li>

                <?php
                if (isset($_SESSION['mitglied_id'])):
                ?>

                    <!-- Admin-Link (nur mit admin-Berechtigung) -->
                    <?php
                    $ber_arr = explode(',', $_SESSION['berechtigungen'] ?? '');
                    if (in_array('admin', $ber_arr)):
                    ?>
                    <li class="nav-item">
                        <a class="nav-link text-warning"
                           href="<?= BASE_URL ?>/admin/index.php">⚙ Admin</a>
                    </li>
                    <?php endif; ?>

                    <!-- Eingeloggt: Profilbild oder Icon + Vorname (Link zu Profil) + Logout-Button -->
                    <li class="nav-item d-flex align-items-center">
                        <a class="nav-link <?= $current_page === 'profil.php' ? 'active' : '' ?> text-white me-2 d-flex align-items-center gap-2"
                           href="profil.php">
                            <?php if (!empty($_SESSION['profilbild_pfad'])): ?>
                                <img src="<?= BASE_URL . '/' . h($_SESSION['profilbild_pfad']) ?>?t=<?= time() ?>"
                                     alt=""
                                     class="rounded-circle"
                                     style="width:28px;height:28px;object-fit:cover">
                            <?php else: ?>
                                👤
                            <?php endif; ?>
                            <?= h($_SESSION['vorname']) ?>
                        </a>
                    </li>
                    <li class="nav-item d-flex align-items-center">
                        <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
                    </li>

                <?php else: ?>

                    <!-- Nicht eingeloggt: Login + Registrieren -->
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'login.php' ? 'active' : '' ?>"
                           href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'register.php' ? 'active' : '' ?>"
                           href="register.php">Registrieren</a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
        <?php endif; ?>

    </div>
</nav>
