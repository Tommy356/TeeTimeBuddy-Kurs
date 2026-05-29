<!--
    Diese Datei ist die Startseite der TeeTimeBuddy-Webanwendung. 
    Sie enthält eine einfache Navigation und einen Willkommensgruß.
    Der Name in der Begrüßung ist derzeit fest codiert, aber in einer 
    echten Anwendung würde er dynamisch basierend auf dem angemeldeten 
    Benutzer angezeigt werden.
-->
<?php
require_once 'functions.php';
?>


<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy</title>

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>
    <?php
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

            <!-- Hier werden die Navigationslinks angezeigt, wenn der Bildschirm groß genug ist. 
                 Auf kleinen Bildschirmen werden sie in einem Dropdown-Menü angezeigt. 
                 Die Links funktionieren noch nicht und führen nur zu Platzhalterseiten.
            -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="teetimes.php">Spielangebote</a>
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

        <h1>Willkommen bei TeeTimeBuddy</h1>

        <p class="lead">
            <?php
            $name = "Anna Berger"; // hier steht normalerweise dein eigener Name
            echo "Hallo, " . $name . "!";
            ?>
        </p>

        <p>Finde Mitspieler für deine nächste Golfrunde.</p>

    </div>

    <!-- Bootstrap 5 JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Karten für Ankündigungen -->
    <div class="row">
        <?php foreach ($ankuendigungen as $a): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <strong><?= formatPlatz($a['platz']) ?></strong>
                    </div>
                    <div class="card-body">
                        <p><strong>Datum:</strong> <?= formatDatum($a['datum']) ?></p>
                        <p><strong>Löcher:</strong> <?= (int)$a['lochs'] ?></p>
                        <p><strong>Ankündiger:</strong> <?= htmlspecialchars($a['spieler']) ?></p>
                    </div>
                    <div class="card-footer">
                        <?= badgePlaetze($a['plaetze']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

</body>

</html>