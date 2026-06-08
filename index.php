<!--
    Diese Datei ist die Startseite der TeeTimeBuddy-Webanwendung. 
    Sie enthält eine einfache Navigation und einen Willkommensgruß.
    Der Name in der Begrüßung ist derzeit fest codiert, aber in einer 
    echten Anwendung würde er dynamisch basierend auf dem angemeldeten 
    Benutzer angezeigt werden.
-->
<?php
require_once 'init.php';
if (!isset($_SESSION['mitglied_id'])) {
    header('Location: ' . BASE_URL . '/welcome.php');
    exit;
}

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
    <link href="css/styles.css?v=2" rel="stylesheet">
</head>

<body>

    <!-- Navigation -->
    <?php require_once 'partials/navbar.php'; ?>

    <!-- Hauptinhalt -->
    <div class="container mt-4">

        <h1>Willkommen bei TeeTimeBuddy</h1>

        <p class="lead">
            <?php
            $name = htmlspecialchars($_SESSION['vorname'] . ' ' . $_SESSION['nachname']);
            echo "Hallo, " . $name . "!";
            ?>
        </p>

        <p>Finde Mitspieler für deine nächste Golfrunde.</p>

        <?php
        $berechtigungen = explode(',', $_SESSION['berechtigungen'] ?? '');
        if (in_array('post', $berechtigungen) || in_array('admin', $berechtigungen)):
        ?>
            <a href="ankuendigung_erstellen.php" class="btn btn-success">
                + Neue Ankündigung erstellen
            </a>
        <?php endif; ?>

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