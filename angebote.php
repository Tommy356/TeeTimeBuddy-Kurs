<?php
// =============================================================================
// TeeTimeBuddy · Spielangebote mit dynamischen Filtern
// Datei   : angebote.php
// =============================================================================

require_once 'db/db.php';

// ── Filtervariablen ───────────────────────────────────────────────────────────
$filter_datum_von  = $_GET['datum_von'] ?? null;    // Ankündigungen ab diesem Datum (null = kein Filter)
$filter_datum_bis  = $_GET['datum_bis'] ?? null;;   // Ankündigungen bis zu diesem Datum (null = kein Filter)
$filter_loch       = null;           // nur diese Lochanzahl (null = alle)
$filter_club_id    = null;           // nur dieser Club per ID (null = alle Clubs)
$filter_hcp_max    = 36;             // nur Ersteller mit HCP ≤ diesem Wert (null = alle)
$filter_spielmodus = null;           // entspannt / normal / zuegig (null = alle)

// ── Dynamische WHERE-Klausel ──────────────────────────────────────────────────
$sql = 'SELECT   a.id,'
     . '       a.datum,'
     . '       a.startzeit,'
     . '       a.loch_anzahl,'
     . '       a.max_mitspieler,'
     . '       a.bemerkung,'
     . '       a.status,'
     . '       p.name AS platzname,'
     . '       g.id   AS club_id,'
     . '       g.name AS clubname,'
     . '       CONCAT(g.name, \' – \', p.name) AS platz,'
     . '       m.vorname,'
     . '       m.nachname,'
     . '       m.handicap,'
     . '       m.spieltempo,'
     . '       (SELECT COUNT(*)'
     . '          FROM teilnahmen t'
     . '         WHERE t.ankuendigung_id = a.id'
     . '           AND t.status = \'angemeldet\') AS anzahl_teilnehmer'
     . ' FROM  ankuendigungen a'
     . ' JOIN  plaetze     p ON p.id = a.platz_id'
     . ' JOIN  golfclubs   g ON g.id = p.club_id'
     . ' JOIN  mitglieder  m ON m.id = a.ersteller_id';

$bedingungen = [
    'a.status != \'archiviert\'',
    'a.datum >= CURDATE()',
];
$params = [];

if ($filter_datum_von !== null) {
    $bedingungen[] = 'a.datum >= :datum_von';
    $params[':datum_von'] = $filter_datum_von;
}
if ($filter_datum_bis !== null) {
    $bedingungen[] = 'a.datum <= :datum_bis';
    $params[':datum_bis'] = $filter_datum_bis;
}
if ($filter_loch !== null) {
    $bedingungen[] = 'a.loch_anzahl = :loch';
    $params[':loch'] = $filter_loch;
}
if ($filter_club_id !== null) {
    $bedingungen[] = 'g.id = :club_id';
    $params[':club_id'] = $filter_club_id;
}
if ($filter_hcp_max !== null) {
    $bedingungen[] = 'm.handicap <= :hcp_max';
    $params[':hcp_max'] = $filter_hcp_max;
}
if ($filter_spielmodus !== null) {
    $bedingungen[] = 'm.spieltempo = :spielmodus';
    $params[':spielmodus'] = $filter_spielmodus;
}

$sql .= ' WHERE ' . implode(' AND ', $bedingungen);
$sql .= ' ORDER BY a.datum ASC, a.startzeit ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$angebote = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy — Spielangebote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css?v=2" rel="stylesheet">
</head>
<body>

<!-- Navigation -->
<?php require_once 'partials/navbar.php'; ?>

<div class="container mt-4">
    <h1>Spielangebote</h1>

    <!-- ── Filter-Formular ───────────────────────────────────────────────── -->
    <form method="get" action="" class="row g-2 align-items-end mb-3">
        <div class="col-sm-4">
            <label for="datum_von" class="form-label fw-bold">Datum von</label>
            <input type="date"
                   class="form-control"
                   id="datum_von"
                   name="datum_von"
                   value="<?= htmlspecialchars($_GET['datum_von'] ?? '') ?>">
        </div>
        <div class="col-sm-4">
            <label for="datum_bis" class="form-label fw-bold">Datum bis</label>
            <input type="date"
                   class="form-control"
                   id="datum_bis"
                   name="datum_bis"
                   value="<?= htmlspecialchars($_GET['datum_bis'] ?? '') ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-success">Filtern</button>
            <?php if (isset($_GET['datum_von'])): ?>
                <a href="angebote.php" class="btn btn-outline-secondary ms-1">Zurücksetzen</a>
            <?php endif; ?>
        </div>
    </form>

    <!-- Aktive Filter anzeigen -->
    <p class="text-muted small">
        <?php
        $aktiv = [];
        if ($filter_datum_von)  $aktiv[] = 'ab ' . $filter_datum_von;
        if ($filter_datum_bis)  $aktiv[] = 'bis ' . $filter_datum_bis;
        if ($filter_loch)       $aktiv[] = $filter_loch . ' Loch';
        if ($filter_club_id)    $aktiv[] = 'Club-ID ' . $filter_club_id;
        if ($filter_hcp_max)    $aktiv[] = 'HCP ≤ ' . $filter_hcp_max;
        if ($filter_spielmodus) $aktiv[] = 'Tempo: ' . $filter_spielmodus;
        echo $aktiv ? 'Filter: ' . implode(' · ', $aktiv) : 'Keine Filter aktiv — alle offenen Angebote';
        ?>
        &nbsp;·&nbsp; <?= count($angebote) ?> Treffer
    </p>

    <!-- Debugging (auskommentieren zum Prüfen) -->
    <?php if (false): ?>
        <pre><?php var_dump($sql); var_dump($params); ?></pre>
    <?php endif; ?>

    <?php if (empty($angebote)): ?>
        <div class="alert alert-info">Keine Spielangebote für die gewählten Filter gefunden.</div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($angebote as $a):
                $frei = $a['max_mitspieler'] - ($a['anzahl_teilnehmer'] - 1);
            ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-success text-white">
                            <strong><?= htmlspecialchars($a['platz']) ?></strong>
                        </div>
                        <div class="card-body">
                            <p class="mb-1"><strong>Datum:</strong> <?= htmlspecialchars($a['datum']) ?></p>
                            <p class="mb-1"><strong>Uhrzeit:</strong> <?= htmlspecialchars(substr($a['startzeit'], 0, 5)) ?> Uhr</p>
                            <p class="mb-1"><strong>Löcher:</strong> <?= (int)$a['loch_anzahl'] ?></p>
                            <p class="mb-1"><strong>Ankündiger:</strong> <?= htmlspecialchars($a['vorname'] . ' ' . $a['nachname']) ?></p>
                            <p class="mb-1"><strong>HCP:</strong> <?= htmlspecialchars($a['handicap']) ?></p>
                            <p class="mb-1"><strong>Tempo:</strong> <?= htmlspecialchars($a['spieltempo']) ?></p>
                        </div>
                        <div class="card-footer">
                            <?php if ($frei <= 0): ?>
                                <span class="badge bg-danger">Voll</span>
                                <p class="text-danger small mt-1 mb-0">Dieser Flight ist leider voll.</p>
                            <?php elseif ($frei <= 3): ?>
                                <span class="badge bg-warning text-dark"><?= $frei ?> Platz/Plätze frei</span>
                            <?php else: ?>
                                <span class="badge bg-success"><?= $frei ?> Plätze frei</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
