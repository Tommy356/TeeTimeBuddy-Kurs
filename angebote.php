<?php
// =============================================================================
// TeeTimeBuddy · Spielangebote mit dynamischen Filtern
// Datei   : angebote.php
//
// Änderungen:
// Tag 05: Zugangsbeschränkung, nur für angeledete Nutzer.
//         Als Club-ID wird die Club-ID des Mitglieds voreingestellt, 
//         damit es sofort Angebote aus dem eigenen Club sieht.  
// =============================================================================
require_once 'init.php';
nurEingeloggt();

// ── Clubs für Dropdown laden ──────────────────────────────────────────────────
$clubs = $pdo->query('SELECT id, name FROM golfclubs ORDER BY name')->fetchAll();

// ── Filtervariablen ───────────────────────────────────────────────────────────
$filter_datum_von  = !empty($_GET['datum_von']) ? $_GET['datum_von'] : null;
$filter_datum_bis  = !empty($_GET['datum_bis']) ? $_GET['datum_bis'] : null;
$filter_loch       = !empty($_GET['loch'])      ? $_GET['loch']      : null;
// Bei Direktsprung per ?id= keinen Club-Filter vorbelegen — sonst wird der Flight evtl. nicht gefunden
$filter_club_id    = !empty($_GET['club_id'])   ? (int)$_GET['club_id']
                   : (empty($_GET['id'])         ? (int)$_SESSION['club_id'] : null);
$filter_hcp_max    = null;             // nur Ersteller mit HCP ≤ diesem Wert (null = alle)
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
    . '       m.id   AS ersteller_id,'      // für Stornieren-Button in der Detailansicht
    . '       m.vorname,'
    . '       m.nachname,'
    . '       m.handicap,'
    . '       m.spieltempo,'
    . '       (SELECT COUNT(*)'
    . '          FROM teilnahmen t'
    . '         WHERE t.ankuendigung_id = a.id'
    . '           AND t.status = \'angemeldet\') AS anzahl_teilnehmer,'
    . '       (SELECT COUNT(*)'             // für Zurückziehen-Button in der Detailansicht
    . '          FROM teilnahmen t2'
    . '         WHERE t2.ankuendigung_id = a.id'
    . '           AND t2.mitglied_id = :mitglied_id'
    . '           AND t2.status = \'angemeldet\') AS ist_angemeldet'
    . ' FROM  ankuendigungen a'
    . ' JOIN  plaetze     p ON p.id = a.platz_id'
    . ' JOIN  golfclubs   g ON g.id = p.club_id'
    . ' JOIN  mitglieder  m ON m.id = a.ersteller_id';

$bedingungen = [
    'a.status != \'archiviert\'',
    'a.datum >= CURDATE()',
];
// :mitglied_id wird immer benötigt (ist_angemeldet-Subquery)
$params = [':mitglied_id' => $_SESSION['mitglied_id']];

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
    <link rel="icon" type="image/svg+xml" href="assets/img/logo-icon-transparent.svg">
    <link href="css/styles.css?v=5" rel="stylesheet">
</head>

<body>

    <!-- Navigation -->
    <?php require_once 'partials/navbar.php'; ?>

    <div class="container mt-4">
        <?php require_once 'partials/flash.php'; ?>
        <h1>Spielangebote</h1>

        <!-- ── Filter-Formular ───────────────────────────────────────────────── -->
        <form method="get" action="" class="row g-2 align-items-end mb-3">
            <div class="col-sm-3">
                <label for="club_id" class="form-label fw-bold">Golfclub</label>
                <select class="form-select" id="club_id" name="club_id">
                    <option value="">-- alle --</option>
                    <?php foreach ($clubs as $club): ?>
                        <option value="<?= $club['id'] ?>"
                            <?= $filter_club_id == $club['id'] ? 'selected' : '' ?>>
                            <?= h($club['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-sm-4">
                <label for="datum_von" class="form-label fw-bold">Datum von</label>
                <input type="date"
                    class="form-control"
                    id="datum_von"
                    name="datum_von"
                    value="<?= h($_GET['datum_von'] ?? '') ?>">
            </div>
            <div class="col-sm-4">
                <label for="datum_bis" class="form-label fw-bold">Datum bis</label>
                <input type="date"
                    class="form-control"
                    id="datum_bis"
                    name="datum_bis"
                    value="<?= h($_GET['datum_bis'] ?? '') ?>">
            </div>
            <div class="col-sm-3">
                <label for="loch" class="form-label fw-bold">Lochanzahl</label>
                <select class="form-select" id="loch" name="loch">
                    <option value="">-- alle --</option>
                    <option value="9" <?= $filter_loch === '9'  ? 'selected' : '' ?>>9 Löcher</option>
                    <option value="18" <?= $filter_loch === '18' ? 'selected' : '' ?>>18 Löcher</option>
                </select>
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Filtern</button>
                <?php if (!empty($_GET)): ?>
                    <a href="angebote.php" class="btn btn-outline-secondary ms-1">Zurücksetzen</a>
                <?php endif; ?>
            </div>
        </form>

        <!-- ── Ergebnis-Leiste & View-Toggle ──────────────────────────────────── -->
        <?php
        $view          = $_GET['view'] ?? 'karte';
        $filter_params = $_GET;
        unset($filter_params['view'], $filter_params['index'], $filter_params['from_view'], $filter_params['id']);
        $filter_qs = http_build_query($filter_params);

        // Direktlink vom Dashboard: Ankündigung per ID im geladenen Array suchen
        if (!empty($_GET['id'])) {
            $such_id = (int)$_GET['id'];
            foreach ($angebote as $i => $a) {
                if ((int)$a['id'] === $such_id) {
                    $view          = 'detail';
                    $current_index = $i;
                    break;
                }
            }
        }
        ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <p class="text-muted small mb-0">
                <?php
                $aktiv = [];
                // Sicherheit: Alle Filterwerte werden mit h() ausgegeben, um XSS-Angriffe zu verhindern.
                if ($filter_datum_von)  $aktiv[] = 'ab ' . h($filter_datum_von);
                if ($filter_datum_bis)  $aktiv[] = 'bis ' . h($filter_datum_bis);
                if ($filter_loch)       $aktiv[] = h($filter_loch) . ' Loch';
                if ($filter_club_id)    $aktiv[] = 'Club-ID ' . $filter_club_id;
                if ($filter_hcp_max)    $aktiv[] = 'HCP ≤ ' . $filter_hcp_max;
                if ($filter_spielmodus) $aktiv[] = 'Tempo: ' . $filter_spielmodus;
                echo $aktiv ? 'Filter: ' . implode(' · ', $aktiv) : 'Keine Filter aktiv — alle offenen Angebote';
                ?>
                &nbsp;·&nbsp; <?= count($angebote) ?> Treffer
            </p>
            <div class="btn-group btn-group-sm">
                <a href="angebote.php?view=karte<?= $filter_qs ? '&' . $filter_qs : '' ?>"
                   class="btn <?= $view === 'karte' ? 'btn-primary' : 'btn-outline-primary' ?>">Karten</a>
                <a href="angebote.php?view=tabelle<?= $filter_qs ? '&' . $filter_qs : '' ?>"
                   class="btn <?= $view === 'tabelle' ? 'btn-primary' : 'btn-outline-primary' ?>">Tabelle</a>
            </div>
        </div>

        <!-- ── View-Routing ───────────────────────────────────────────────────── -->
        <?php
        if ($view === 'detail') {
            $current_index ??= isset($_GET['index']) ? (int)$_GET['index'] : 0;
            require 'partials/angebote_detail.php';
        } elseif ($view === 'tabelle') {
            require 'partials/angebote_tabelle.php';
        } else {
            require 'partials/angebote_karten.php';
        }
        ?>
    </div>

    <?php require_once 'partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>