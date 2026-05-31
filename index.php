<!--
    Diese Datei ist die Startseite der TeeTimeBuddy-Webanwendung. 
    Sie enthält eine einfache Navigation und einen Willkommensgruß.
    Der Name in der Begrüßung ist derzeit fest codiert, aber in einer 
    echten Anwendung würde er dynamisch basierend auf dem angemeldeten 
    Benutzer angezeigt werden.
-->
<?php
require_once 'functions.php';
require_once 'db/db.php';

$stmt = $pdo->prepare(
    'SELECT   a.id,'
    . '       a.datum,'
    . '       a.startzeit,'
    . '       a.loch_anzahl,'
    . '       a.max_mitspieler,'
    . '       a.bemerkung,'
    . '       a.status,'
    . '       p.name AS platzname,'
    . '       g.name AS clubname,'
    . '       CONCAT(g.name, \' – \', p.name) AS platz,'
    . '       m.vorname,'
    . '       m.nachname,'
    . '       (SELECT COUNT(*)'
    . '          FROM teilnahmen t'
    . '         WHERE t.ankuendigung_id = a.id'
    . '           AND t.status = \'angemeldet\') AS anzahl_teilnehmer'
    . ' FROM  ankuendigungen a'
    . ' JOIN  plaetze     p ON p.id = a.platz_id'
    . ' JOIN  golfclubs   g ON g.id = p.club_id'
    . ' JOIN  mitglieder  m ON m.id = a.ersteller_id'
    . ' WHERE a.status != :status'
    . '   AND a.datum  >= CURDATE()'
    . ' ORDER BY a.datum ASC, a.startzeit ASC'
);
$stmt->execute([':status' => 'archiviert']);
$ankuendigungen = $stmt->fetchAll();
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
            <?php foreach ($ankuendigungen as $a):
                $frei = $a['max_mitspieler'] - ($a['anzahl_teilnehmer'] - 1);
            ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-success text-white">
                            <strong><?= formatPlatz($a['platz']) ?></strong>
                        </div>
                        <div class="card-body">
                            <p class="mb-1"><strong>Datum:</strong> <?= formatDatum($a['datum']) ?></p>
                            <p class="mb-1"><strong>Uhrzeit:</strong> <?= formatZeit($a['startzeit']) ?></p>
                            <p class="mb-1"><strong>Löcher:</strong> <?= (int)$a['loch_anzahl'] ?></p>
                            <p class="mb-1"><strong>Ankündiger:</strong> <?= htmlspecialchars($a['vorname'] . ' ' . $a['nachname']) ?></p>
                        </div>
                        <div class="card-footer">
                            <?= badgePlaetze($frei) ?>
                            <?php if (istVoll($frei)): ?>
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