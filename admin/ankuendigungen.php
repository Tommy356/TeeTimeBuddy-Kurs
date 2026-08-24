<?php
require_once '../init.php';
nurMitBerechtigung('admin');

// ── Admin-Stornierung ─────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['stornieren_id'])) {
    $aid = (int)$_POST['stornieren_id'];
    $stmt = $pdo->prepare(
        "UPDATE ankuendigungen SET status = 'archiviert' WHERE id = :id"
    );
    $stmt->execute([':id' => $aid]);
    $_SESSION['meldung']     = 'Ankündigung #' . $aid . ' wurde archiviert.';
    $_SESSION['meldung_typ'] = 'warning';
    header('Location: ' . BASE_URL . '/admin/ankuendigungen.php' .
           (!empty($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
    exit;
}

// ── Demo-Ankündigungen generieren (GC Hösel) ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['demo_generieren'])) {
    $anzahl_demo = 10;

    $stmt_platz = $pdo->prepare(
        "SELECT p.id, p.name FROM plaetze p
           JOIN golfclubs g ON g.id = p.club_id
          WHERE g.name = 'Golfclub Hösel e.V.'
          ORDER BY p.name"
    );
    $stmt_platz->execute();
    $hoesel_plaetze = $stmt_platz->fetchAll();

    $stmt_mitglieder = $pdo->prepare(
        "SELECT m.id FROM mitglieder m
           JOIN golfclubs g ON g.id = m.club_id
          WHERE g.name = 'Golfclub Hösel e.V.'"
    );
    $stmt_mitglieder->execute();
    $hoesel_mitglieder = array_column($stmt_mitglieder->fetchAll(), 'id');

    if (count($hoesel_plaetze) < 2 || count($hoesel_mitglieder) < 2) {
        $_SESSION['meldung']     = 'Demo-Generierung nicht möglich: Golfclub Hösel benötigt mindestens 2 Plätze und 2 Mitglieder.';
        $_SESSION['meldung_typ'] = 'danger';
    } else {
        $stmt_ank = $pdo->prepare(
            'INSERT INTO ankuendigungen
                (ersteller_id, platz_id, datum, startzeit, loch_anzahl, max_mitspieler, bemerkung, status)
             VALUES
                (:ersteller_id, :platz_id, :datum, :startzeit, :loch_anzahl, :max_mitspieler, :bemerkung, :status)'
        );
        $stmt_teil = $pdo->prepare(
            'INSERT INTO teilnahmen (ankuendigung_id, mitglied_id, status)
             VALUES (:ankuendigung_id, :mitglied_id, :status)'
        );

        $loch_optionen    = [9, 18];
        $minuten_optionen = [0, 10, 20, 30, 40, 50];

        $pdo->beginTransaction();
        try {
            for ($i = 0; $i < $anzahl_demo; $i++) {
                $platz          = $hoesel_plaetze[$i % count($hoesel_plaetze)];
                $loch_anzahl    = $loch_optionen[array_rand($loch_optionen)];
                $max_mitspieler = rand(1, 3);
                // rollierendes ~5-Wochen-Fenster ab heute, statt fest an Aug/Sep gebunden
                $tag_offset     = rand(0, 37);
                $datum          = date('Y-m-d', strtotime("+{$tag_offset} days"));
                $startzeit      = sprintf('%02d:%02d:00', rand(7, 15), $minuten_optionen[array_rand($minuten_optionen)]);
                $ersteller_id   = $hoesel_mitglieder[array_rand($hoesel_mitglieder)];

                $stmt_ank->execute([
                    ':ersteller_id'   => $ersteller_id,
                    ':platz_id'       => $platz['id'],
                    ':datum'          => $datum,
                    ':startzeit'      => $startzeit,
                    ':loch_anzahl'    => $loch_anzahl,
                    ':max_mitspieler' => $max_mitspieler,
                    ':bemerkung'      => 'Demo-Termin',
                    ':status'         => 'offen',
                ]);
                $aid = (int) $pdo->lastInsertId();

                $stmt_teil->execute([
                    ':ankuendigung_id' => $aid,
                    ':mitglied_id'     => $ersteller_id,
                    ':status'          => 'angemeldet',
                ]);

                $kandidaten = array_values(array_diff($hoesel_mitglieder, [$ersteller_id]));
                shuffle($kandidaten);
                $weitere = rand(0, min($max_mitspieler, count($kandidaten)));
                foreach (array_slice($kandidaten, 0, $weitere) as $mid) {
                    $stmt_teil->execute([
                        ':ankuendigung_id' => $aid,
                        ':mitglied_id'     => $mid,
                        ':status'          => 'angemeldet',
                    ]);
                }

                if ($weitere >= $max_mitspieler) {
                    $pdo->prepare("UPDATE ankuendigungen SET status = 'voll' WHERE id = :id")
                        ->execute([':id' => $aid]);
                }
            }
            $pdo->commit();
            $_SESSION['meldung']     = $anzahl_demo . ' Demo-Ankündigungen für Golfclub Hösel wurden erstellt.';
            $_SESSION['meldung_typ'] = 'success';
        } catch (Exception $e) {
            $pdo->rollBack();
            $_SESSION['meldung']     = 'Demo-Generierung fehlgeschlagen: Datenbankfehler.';
            $_SESSION['meldung_typ'] = 'danger';
        }
    }

    header('Location: ' . BASE_URL . '/admin/ankuendigungen.php' .
           (!empty($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
    exit;
}

// ── Status-Filter ─────────────────────────────────────────────────────────────
$filter_status = $_GET['status'] ?? '';
$erlaubte_status = ['offen', 'voll', 'archiviert'];

$where  = '';
$params = [];
if (in_array($filter_status, $erlaubte_status, true)) {
    $where  = 'WHERE a.status = :status';
    $params = [':status' => $filter_status];
}

// ── Alle Ankündigungen laden ──────────────────────────────────────────────────
$sql = "SELECT a.id, a.datum, a.startzeit, a.loch_anzahl, a.max_mitspieler,
               a.status, a.erstellt_am,
               p.name AS platz_name,
               g.name AS club_name,
               m.vorname, m.nachname
          FROM ankuendigungen a
          JOIN plaetze   p ON a.platz_id    = p.id
          JOIN golfclubs g ON p.club_id     = g.id
          JOIN mitglieder m ON a.ersteller_id = m.id
        $where
         ORDER BY a.datum DESC, a.startzeit DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ankuendigungen = $stmt->fetchAll();

$status_badge = [
    'offen'      => '<span class="badge bg-primary">offen</span>',
    'voll'       => '<span class="badge bg-warning text-dark">voll</span>',
    'archiviert' => '<span class="badge bg-secondary">archiviert</span>',
];

// ── Detail: ?id=X ─────────────────────────────────────────────────────────────
$angebote      = [];
$current_index = 0;
$filter_qs     = $filter_status ? 'status=' . urlencode($filter_status) : '';
$row_prefix    = ($filter_qs ? $filter_qs . '&' : '') . 'from_view=admin&id=';

if (!empty($_GET['id'])) {
    $stmt_d = $pdo->prepare(
        'SELECT a.id, a.datum, a.startzeit, a.loch_anzahl, a.max_mitspieler,
                a.status, a.bemerkung, a.ersteller_id,
                p.name AS platz,
                p.name AS platzname,
                g.name AS clubname,
                m.vorname, m.nachname, m.handicap, m.spieltempo,
                (SELECT COUNT(*) FROM teilnahmen t
                  WHERE t.ankuendigung_id = a.id
                    AND t.status = :s) AS anzahl_teilnehmer,
                0 AS ist_angemeldet
           FROM ankuendigungen a
           JOIN plaetze    p ON a.platz_id    = p.id
           JOIN golfclubs  g ON p.club_id     = g.id
           JOIN mitglieder m ON a.ersteller_id = m.id
          WHERE a.id = :id'
    );
    $stmt_d->execute([':id' => (int)$_GET['id'], ':s' => 'angemeldet']);
    $row = $stmt_d->fetch();
    if ($row) {
        $angebote = [$row];
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ankündigungen – TeeTimeBuddy Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>/assets/img/logo-icon-transparent.svg">
    <link href="<?= BASE_URL ?>/css/styles.css" rel="stylesheet">
</head>
<body>

<?php require_once 'partials/navbar.php'; ?>

<div class="container-fluid mt-4">

    <?php require_once '../partials/flash.php'; ?>

    <?php if (!empty($angebote)): ?>
        <?php require_once '../partials/angebote_detail.php'; ?>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Ankündigungen (<?= count($ankuendigungen) ?>)</h1>

        <div class="d-flex gap-2 align-items-center">
            <form method="post"
                  onsubmit="return confirm('10 Demo-Ankündigungen für Golfclub Hösel erstellen?')">
                <input type="hidden" name="demo_generieren" value="1">
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    🧪 Demo generieren
                </button>
            </form>

            <!-- Status-Filter -->
            <form method="get" class="d-flex gap-2 align-items-center">
                <label class="mb-0 text-muted small">Filter:</label>
                <select name="status" class="form-select form-select-sm" style="width:auto"
                        onchange="this.form.submit()">
                    <option value="">Alle</option>
                    <?php foreach ($erlaubte_status as $s): ?>
                        <option value="<?= $s ?>" <?= $filter_status === $s ? 'selected' : '' ?>>
                            <?= ucfirst($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($filter_status): ?>
                    <a href="<?= BASE_URL ?>/admin/ankuendigungen.php"
                       class="btn btn-sm btn-outline-secondary">✕ Reset</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <table class="table table-sm table-bordered table-hover align-middle"
           style="cursor:pointer">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Datum</th>
                <th>Zeit</th>
                <th>Platz</th>
                <th>Club</th>
                <th>Ersteller</th>
                <th>Löcher</th>
                <th>Status</th>
                <th>Aktion</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ankuendigungen as $a): ?>
            <tr onclick="location.href='?<?= $row_prefix ?><?= $a['id'] ?>'"
                class="<?= isset($_GET['id']) && (int)$_GET['id'] === (int)$a['id'] ? 'table-active' : '' ?>">
                <td class="text-muted"><?= $a['id'] ?></td>
                <td><?= formatDatum($a['datum']) ?></td>
                <td><?= formatZeit($a['startzeit']) ?></td>
                <td><?= h($a['platz_name']) ?></td>
                <td><?= h($a['club_name']) ?></td>
                <td><?= h($a['vorname'] . ' ' . $a['nachname']) ?></td>
                <td><?= (int)$a['loch_anzahl'] ?></td>
                <td><?= $status_badge[$a['status']] ?? h($a['status']) ?></td>
                <td>
                    <?php if ($a['status'] !== 'archiviert'): ?>
                    <form method="post"
                          onclick="event.stopPropagation()"
                          onsubmit="return confirm('Ankündigung #<?= $a['id'] ?> wirklich archivieren?')">
                        <?php if ($filter_status): ?>
                            <input type="hidden" name="redirect_status"
                                   value="<?= h($filter_status) ?>">
                        <?php endif; ?>
                        <input type="hidden" name="stornieren_id" value="<?= $a['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            Archivieren
                        </button>
                    </form>
                    <?php else: ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($ankuendigungen)): ?>
            <tr><td colspan="9" class="text-muted text-center">Keine Einträge.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
