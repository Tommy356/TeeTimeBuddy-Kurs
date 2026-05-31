<!-- 
    Dummy-Seite für TeeTimeBuddy
    Zeigt an, dass die Seite noch nicht implementiert ist.
    Verwendet Bootstrap 5 für das Styling.
    Der Seitenname und das Verfügbarkeitsdatum können über die Variablen $seite und $ab angepasst werden.
-->
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy — <?= $seite ?? 'Seite nicht gefunden' ?></title>

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>

    <?php
    require_once 'functions.php';

    $ankuendigungen = [
        [
            'platz'   => 'Frankfurter GC',
            'datum'   => '2026-06-15',
            'lochs'   => 18,
            'spieler' => 'Max Mustermann',
            'plaetze' => 3,
        ],
        [
            'platz'   => 'Taunus GC',
            'datum' => '2026-06-16',
            'lochs'   => 9,
            'spieler' => 'Anna Berger',
            'plaetze' => 0,
        ],
    ];

    ?>


    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="index.php">TeeTimeBuddy</a>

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
                        <a class="nav-link" href="angebote.php">Spielangebote</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Registrieren</a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <!-- Hauptinhalt -->
    <div class="container mt-4">

        <h1><?= $seite ?? 'Unbekannte Seite' ?></h1>

        <div class="alert alert-warning mt-3" role="alert">
            <strong>Noch nicht implementiert.</strong>
            Diese Seite wird ab <?= $ab ?? 'einem späteren Tag' ?> ausgebaut.
        </div>

        <a href="index.php" class="btn btn-dark mt-2">← Zurück zur Startseite</a>

    </div>

    <!-- Bootstrap 5 JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>