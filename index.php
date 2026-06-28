<?php
require_once 'init.php';
if (!isset($_SESSION['mitglied_id'])) {
    header('Location: ' . BASE_URL . '/welcome.php');
    exit;
}

$mid     = (int)$_SESSION['mitglied_id'];
$club_id = (int)$_SESSION['club_id'];

// Club-Name laden
$stmt = $pdo->prepare('SELECT name FROM golfclubs WHERE id = :id');
$stmt->execute([':id' => $club_id]);
$club_name = $stmt->fetchColumn() ?: '';

// Kennzahl: Offene Angebote heute im eigenen Club
$stmt = $pdo->prepare(
    'SELECT COUNT(*) FROM ankuendigungen a'
    . ' JOIN plaetze p ON a.platz_id = p.id'
    . " WHERE p.club_id = :club_id AND a.datum = CURDATE() AND a.status = 'offen'"
);
$stmt->execute([':club_id' => $club_id]);
$offene_heute = (int)$stmt->fetchColumn();

// Meine Flights — Ankündigungen als Ersteller oder angemeldeter Mitspieler
$nur_aktuell = ($_GET['flights'] ?? 'aktuell') !== 'alle';
$datum_filter = $nur_aktuell ? ' AND a.datum >= CURDATE()' : '';

$stmt = $pdo->prepare(
    'SELECT a.id, a.datum, a.startzeit, a.loch_anzahl, a.status,'
    . '     p.name AS platz_name, g.name AS club_name,'
    . "     CASE WHEN a.ersteller_id = :mid THEN 'Ersteller' ELSE 'Mitspieler' END AS rolle"
    . ' FROM ankuendigungen a'
    . ' JOIN plaetze p ON a.platz_id = p.id'
    . ' JOIN golfclubs g ON p.club_id = g.id'
    . ' LEFT JOIN teilnahmen t ON t.ankuendigung_id = a.id AND t.mitglied_id = :mid2'
    . ' WHERE (a.ersteller_id = :mid3'
    . "    OR (t.mitglied_id = :mid4 AND t.status = 'angemeldet'))"
    . $datum_filter
    . ' ORDER BY a.datum ASC, a.startzeit ASC'
);
$stmt->execute([':mid' => $mid, ':mid2' => $mid, ':mid3' => $mid, ':mid4' => $mid]);
$meine_flights = $stmt->fetchAll();

$berechtigungen = explode(',', $_SESSION['berechtigungen'] ?? '');
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – TeeTimeBuddy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="assets/img/logo-icon-transparent.svg">
    <link href="css/styles.css?v=5" rel="stylesheet">
</head>
<body>

<?php require_once 'partials/navbar.php'; ?>

<div class="container mt-4">

    <?php require_once 'partials/flash.php'; ?>

    <!-- Begrüßung -->
    <div class="mb-4">
        <h1>Willkommen, <?= h($_SESSION['vorname']) ?>!</h1>
        <p class="text-muted mb-0"><?= h($club_name) ?></p>
    </div>

    <!-- Kennzahl-Widget + CTAs -->
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card text-center h-100 border-success">
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="display-3 fw-bold text-success"><?= $offene_heute ?></div>
                    <div class="text-muted">offene Angebote heute in deinem Club</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 d-flex align-items-center">
            <a href="angebote.php" class="btn btn-primary btn-lg w-100">
                Alle Spielangebote anzeigen
            </a>
        </div>
        <?php if (in_array('post', $berechtigungen) || in_array('admin', $berechtigungen)): ?>
        <div class="col-md-4 d-flex align-items-center">
            <a href="ankuendigung_erstellen.php" class="btn btn-primary btn-lg w-100">
                + Neue Ankündigung erstellen
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Meine Flights -->
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="mb-0">Meine Flights</h2>
        <div class="btn-group" role="group">
            <a href="?flights=aktuell"
               class="btn btn-sm <?= $nur_aktuell ? 'btn-dark' : 'btn-outline-dark' ?>">
                Aktuell &amp; künftig
            </a>
            <a href="?flights=alle"
               class="btn btn-sm <?= !$nur_aktuell ? 'btn-dark' : 'btn-outline-dark' ?>">
                Alle
            </a>
        </div>
    </div>

    <?php if (empty($meine_flights)): ?>
        <p class="text-muted">
            Du hast noch keine Flights – melde dich bei einem Angebot an oder erstelle ein neues.
        </p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Datum</th>
                        <th>Uhrzeit</th>
                        <th>Platz</th>
                        <th>Löcher</th>
                        <th>Rolle</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($meine_flights as $f):
                        $status_badge = match($f['status']) {
                            'offen'      => '<span class="badge bg-primary">Offen</span>',
                            'voll'       => '<span class="badge bg-warning text-dark">Voll</span>',
                            'archiviert' => '<span class="badge bg-secondary">Archiviert</span>',
                            default      => '<span class="badge bg-light text-dark">' . h($f['status']) . '</span>',
                        };
                        $aktiv = $f['status'] !== 'archiviert' && $f['datum'] >= date('Y-m-d');
                    ?>
                        <tr <?= $aktiv ? 'style="cursor:pointer" onclick="location.href=\'angebote.php?id=' . $f['id'] . '&from_view=dashboard\'"' : '' ?>>
                            <td><?= formatDatum($f['datum']) ?></td>
                            <td><?= formatZeit($f['startzeit']) ?></td>
                            <td><?= h($f['platz_name']) ?></td>
                            <td><?= (int)$f['loch_anzahl'] ?></td>
                            <td><?= h($f['rolle']) ?></td>
                            <td><?= $status_badge ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</div>

<?php require_once 'partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
