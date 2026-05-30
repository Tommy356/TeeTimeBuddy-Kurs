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
    <link href="css/styles.css" rel="stylesheet">
</head>

<body>
    <?php
    $ankuendigungen = [
        [
            'platz'   => 'Golfclub Hösel e.V. – Nordplatz',
            'datum'   => '2026-06-18',
            'zeit'    => '08:00',
            'lochs'   => 18,
            'spieler' => 'Maria Hoffmann',
            'plaetze' => 5,
        ],
        [
            'platz'   => 'Golf Club Hubbelrath e.V. – Ostplatz',
            'datum'   => '2026-06-19',
            'zeit'    => '10:30',
            'lochs'   => 18,
            'spieler' => 'Thomas Bauer',
            'plaetze' => 0,
        ],
        [
            'platz'   => 'Golf Club St. Leon-Rot – Kurzplatz',
            'datum'   => '2026-06-20',
            'zeit'    => '09:15',
            'lochs'   => 9,
            'spieler' => 'Klaus Richter',
            'plaetze' => 2,
        ],
        [
            'platz'   => 'Hamburger Golf-Club Falkenstein',
            'datum'   => '2026-06-21',
            'zeit'    => '07:30',
            'lochs'   => 18,
            'spieler' => 'Andreas Müller',
            'plaetze' => 4,
        ],
        [
            'platz'   => 'Golf- und Land-Club Berlin-Wannsee – 9-Loch-Platz',
            'datum'   => '2026-06-22',
            'zeit'    => '14:00',
            'lochs'   => 9,
            'spieler' => 'Sabine Koch',
            'plaetze' => 1,
        ],
        [
            'platz'   => 'Berliner GC Stolper Heide – Westplatz',
            'datum'   => '2026-06-24',
            'zeit'    => '11:00',
            'lochs'   => 18,
            'spieler' => 'Stefan Weber',
            'plaetze' => 0,
        ],
        [
            'platz'   => 'GC München Eichenried – Schleife A',
            'datum'   => '2026-06-26',
            'zeit'    => '08:45',
            'lochs'   => 9,
            'spieler' => 'Julia Wagner',
            'plaetze' => 3,
        ],
        [
            'platz'   => 'Golf Club St. Leon-Rot – Platz Rot',
            'datum'   => '2026-06-28',
            'zeit'    => '13:30',
            'lochs'   => 18,
            'spieler' => 'Michael Fischer',
            'plaetze' => 6,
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
    <div class="container mt-4">
        <h2 class="mb-3">Aktuelle Spielangebote</h2>
        <div class="row">
            <?php foreach ($ankuendigungen as $a): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-success text-white">
                            <strong><?= formatPlatz($a['platz']) ?></strong>
                        </div>
                        <div class="card-body">
                            <p class="mb-1"><strong>Datum:</strong> <?= formatDatum($a['datum']) ?></p>
                            <p class="mb-1"><strong>Uhrzeit:</strong> <?= formatZeit($a['zeit']) ?></p>
                            <p class="mb-1"><strong>Löcher:</strong> <?= (int)$a['lochs'] ?></p>
                            <p class="mb-1"><strong>Ankündiger:</strong> <?= htmlspecialchars($a['spieler']) ?></p>
                        </div>
                        <div class="card-footer">
                            <?= badgePlaetze($a['plaetze']) ?>
                            <?php if (istVoll($a['plaetze'])): ?>
                                <p class="text-danger small mt-1 mb-0">Dieser Flight ist leider voll.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>

</html>