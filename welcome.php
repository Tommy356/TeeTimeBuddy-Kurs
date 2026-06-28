<?php
// welcome.php — Öffentliche Landingpage für nicht angemeldete Besucher.
// Eingeloggte Benutzer werden direkt zum Dashboard weitergeleitet.
require_once 'init.php';

if (isset($_SESSION['mitglied_id'])) {
    header('Location: index.php');
    exit;
}

// Anonymisierte Vorschau: keine Mitgliederdaten, nur Angebot-Infos
$stmt = $pdo->prepare(
    'SELECT   a.datum,'
    . '       a.startzeit,'
    . '       a.loch_anzahl,'
    . '       a.max_mitspieler,'
    . '       p.name AS platzname,'
    . '       g.name AS clubname,'
    . '       CONCAT(g.name, \' – \', p.name) AS platz,'
    . '       (SELECT COUNT(*)'
    . '          FROM teilnahmen t'
    . '         WHERE t.ankuendigung_id = a.id'
    . '           AND t.status = \'angemeldet\') AS anzahl_teilnehmer'
    . ' FROM  ankuendigungen a'
    . ' JOIN  plaetze    p ON p.id = a.platz_id'
    . ' JOIN  golfclubs  g ON g.id = p.club_id'
    . ' WHERE a.status  = \'offen\''
    . '   AND a.datum  >= CURDATE()'
    . ' ORDER BY a.datum ASC, a.startzeit ASC'
    . ' LIMIT 6'
);
$stmt->execute();
$vorschau = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy — Finde Mitspieler für deine nächste Golfrunde</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="assets/img/logo-icon-transparent.svg">
    <link href="css/styles.css?v=2" rel="stylesheet">
</head>
<body>

    <?php require_once 'partials/navbar.php'; ?>

    <!-- ── Demo-Hinweis ─────────────────────────────────────────────────────── -->
    <div class="alert alert-warning rounded-0 mb-0 text-center py-2" role="alert">
        <strong>Demo-Webseite</strong> — Diese Seite dient ausschließlich zu Demonstrationszwecken. Alle Daten sind fiktiv.
    </div>

    <!-- ── Hero ──────────────────────────────────────────────────────────────── -->
    <div style="background-color:var(--ttb-color-primary); color:var(--ttb-color-text-on-primary);">
        <div class="container py-5 text-center">
            <p class="lead mb-4" style="max-width:560px; margin:0 auto;">
                Kündige spontane Golfrunden an und finde Mitspieler aus deinem Club —
                schnell, unkompliziert, direkt.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="register.php" class="btn btn-outline-light btn-lg px-4">Registrieren</a>
            <a href="login.php"    class="btn btn-light    btn-lg px-4">Anmelden</a>
            </div>
        </div>
    </div>

    <!-- ── Feature-Highlights ────────────────────────────────────────────────── -->
    <div class="container py-5">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-4 rounded" style="background-color:var(--ttb-color-accent-light);">
                    <div class="mb-2" style="font-size:3.5rem;">⛳</div>
                    <h5 class="fw-bold">Runde ankündigen</h5>
                    <p class="text-muted small">Teile Datum, Platz und gewünschte Mitspieleranzahl — in wenigen Sekunden.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded" style="background-color:var(--ttb-color-accent-light);">
                    <div class="mb-2" style="font-size:3.5rem;">🤝</div>
                    <h5 class="fw-bold">Mitspieler finden</h5>
                    <p class="text-muted small">Sieh offene Flights deines Clubs und melde dich direkt mit einem Klick an.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded" style="background-color:var(--ttb-color-accent-light);">
                    <div class="mb-2" style="font-size:3.5rem;">🏌️</div>
                    <h5 class="fw-bold">Nur für Clubmitglieder</h5>
                    <p class="text-muted small">Alle Angebote bleiben im Club — vertraut, sicher, unter Gleichgesinnten.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Aktuelle Angebote (anonymisiert) ──────────────────────────────────── -->
    <div style="background-color:#f8f9fa;">
        <div class="container py-5">
            <h2 class="h4 fw-bold mb-1">Aktuelle Spielangebote</h2>
            <p class="text-muted small mb-4">
                Vorschau offener Flights — melde dich an, um Mitspieler zu sehen und teilzunehmen.
            </p>

            <?php if (empty($vorschau)): ?>
                <div class="alert alert-info">Derzeit sind keine offenen Angebote vorhanden.</div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($vorschau as $a):
                        $frei = $a['max_mitspieler'] - ($a['anzahl_teilnehmer'] - 1);
                    ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-header bg-primary text-white">
                                    <strong><?= formatPlatz($a['platz']) ?></strong>
                                </div>
                                <div class="card-body">
                                    <p class="mb-1"><strong>Datum:</strong> <?= formatDatum($a['datum']) ?></p>
                                    <p class="mb-1"><strong>Uhrzeit:</strong> <?= formatZeit($a['startzeit']) ?></p>
                                    <p class="mb-1"><strong>Löcher:</strong> <?= (int)$a['loch_anzahl'] ?></p>
                                </div>
                                <div class="card-footer">
                                    <?= badgePlaetze($frei) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="text-center mt-3">
                <a href="register.php" class="btn btn-primary me-2">Jetzt registrieren</a>
                <a href="login.php"    class="btn btn-outline-secondary">Bereits Mitglied? Anmelden</a>
            </div>
        </div>
    </div>

    <?php require_once 'partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
