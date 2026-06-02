<?php $current_page = basename($_SERVER['PHP_SELF']); ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <span class="brand-teetime">TeeTime</span><span class="brand-buddy">Buddy</span>
        </a>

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
                    <a class="nav-link <?= $current_page === 'angebote.php' ? 'active' : '' ?>" href="angebote.php">Spielangebote</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'login.php' ? 'active' : '' ?>" href="login.php">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'register.php' ? 'active' : '' ?>" href="register.php">Registrieren</a>
                </li>
            </ul>
        </div>

    </div>
</nav>
