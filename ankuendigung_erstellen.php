<?php
// =============================================================================
// TeeTimeBuddy · Ankündigung erstellen — Stufe 06: Flash + Redirect (finale Version)
// =============================================================================

require_once 'init.php';
nurMitBerechtigung('post');

$plaetze = $pdo->query(
    'SELECT p.id, p.name, g.id AS club_id, g.name AS club_name
       FROM plaetze p
       JOIN golfclubs g ON g.id = p.club_id
      ORDER BY g.name, p.name'
)->fetchAll();

$istPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$fehler  = [];

// ── Voreinstellungen (nur für GET-Aufruf relevant) ────────────────────────────
// Datum: heute — nach 15:00 Uhr schon der nächste Tag
$nach15            = (int)date('H') >= 15;
$default_datum     = $nach15 ? date('Y-m-d', strtotime('+1 day')) : date('Y-m-d');
// Startzeit: aktuelle Uhrzeit + 3 Stunden
$default_startzeit = date('H:i', strtotime('+3 hours'));
// Heimatplatz: erster Platz des eigenen Clubs
$default_platz_id  = '';
foreach ($plaetze as $p) {
    if ((int)$p['club_id'] === (int)$_SESSION['club_id']) {
        $default_platz_id = $p['id'];
        break;
    }
}

// Formularwerte: bei POST aus $_POST (sticky), bei GET Voreinstellungen
$val_platz_id       = $istPost ? ($_POST['platz_id']      ?? '') : $default_platz_id;
$val_datum          = $istPost ? trim($_POST['datum']      ?? '') : $default_datum;
$val_startzeit      = $istPost ? trim($_POST['startzeit']  ?? '') : $default_startzeit;
$val_loch_anzahl    = $istPost ? ($_POST['loch_anzahl']    ?? '') : '9';
$val_max_mitspieler = $istPost ? ($_POST['max_mitspieler'] ?? '') : '3';
$val_bemerkung      = $istPost ? trim($_POST['bemerkung']  ?? '') : '';

if ($istPost) {
    $post_platz_id       = $val_platz_id;
    $post_datum          = $val_datum;
    $post_startzeit      = $val_startzeit;
    $post_loch_anzahl    = $val_loch_anzahl;
    $post_max_mitspieler = $val_max_mitspieler;
    $post_bemerkung      = $val_bemerkung;

    if (empty($post_platz_id)) {
        $fehler['platz_id'] = 'Bitte einen Golfplatz auswählen.';
    }
    if (empty($post_datum)) {
        $fehler['datum'] = 'Bitte ein Datum angeben.';
    } elseif ($post_datum < date('Y-m-d')) {
        $fehler['datum'] = 'Das Datum muss in der Zukunft liegen.';
    }
    if (empty($post_startzeit)) {
        $fehler['startzeit'] = 'Bitte eine Startzeit angeben.';
    }
    if (!in_array($post_loch_anzahl, ['9', '18'], true)) {
        $fehler['loch_anzahl'] = 'Bitte 9 oder 18 Löcher wählen.';
    }
    if (!in_array($post_max_mitspieler, ['1', '2', '3'], true)) {
        $fehler['max_mitspieler'] = 'Bitte die Anzahl der Mitspieler wählen.';
    }

    if (empty($fehler)) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO ankuendigungen
                    (ersteller_id, platz_id, datum, startzeit, loch_anzahl, max_mitspieler, bemerkung)
                 VALUES
                    (:ersteller_id, :platz_id, :datum, :startzeit, :loch_anzahl, :max_mitspieler, :bemerkung)'
            );
            $stmt->execute([
                ':ersteller_id'    => $_SESSION['mitglied_id'],
                ':platz_id'        => $post_platz_id,
                ':datum'           => $post_datum,
                ':startzeit'       => $post_startzeit,
                ':loch_anzahl'     => $post_loch_anzahl,
                ':max_mitspieler'  => $post_max_mitspieler,
                ':bemerkung'       => $post_bemerkung ?: null,
            ]);

            $aid = $pdo->lastInsertId();

            $stmt2 = $pdo->prepare(
                'INSERT INTO teilnahmen (ankuendigung_id, mitglied_id)
                 VALUES (:ankuendigung_id, :mitglied_id)'
            );
            $stmt2->execute([
                ':ankuendigung_id' => $aid,
                ':mitglied_id'     => $_SESSION['mitglied_id'],
            ]);

            $pdo->commit();

            // Schritt 6: Flash-Meldung in der Session speichern — wird nach dem Redirect
            //            von partials/flash.php auf der Zielseite einmalig angezeigt
            $_SESSION['meldung']     = 'Deine Ankündigung wurde erfolgreich erstellt.';
            $_SESSION['meldung_typ'] = 'success';

            // Schritt 6: Redirect zum Dashboard — header() muss vor jeglicher HTML-Ausgabe
            //            stehen; exit stoppt die weitere Ausführung sicher
            header('Location: ' . BASE_URL . '/index.php');
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $fehler['db'] = 'Datenbankfehler — bitte nochmals versuchen.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy — Ankündigung erstellen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css?v=2" rel="stylesheet">
</head>

<body>

    <?php require_once 'partials/navbar.php'; ?>

    <div class="container mt-4">
        <h1>Ankündigung erstellen</h1>

        <!-- Schritt 6: Flash-Partial einbinden — zeigt z. B. Fehlermeldungen von
             anderen Seiten an, die hierher weiterleiten -->
        <?php require_once 'partials/flash.php'; ?>

        <?php if (!empty($fehler)): ?>
            <div class="alert alert-danger">
                Bitte korrigiere die markierten Felder.
            </div>
        <?php endif; ?>

        <form method="post" action="">

            <div class="mb-3">
                <label for="platz_id" class="form-label fw-bold">Golfplatz</label>
                <select class="form-select <?= isset($fehler['platz_id']) ? 'is-invalid' : '' ?>"
                        id="platz_id" name="platz_id">
                    <option value="">— bitte wählen —</option>
                    <?php foreach ($plaetze as $p): ?>
                        <option value="<?= $p['id'] ?>"
                            <?= $val_platz_id == $p['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['club_name'] . ' – ' . $p['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($fehler['platz_id'])): ?>
                    <div class="invalid-feedback d-block"><?= htmlspecialchars($fehler['platz_id']) ?></div>
                <?php endif; ?>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="datum" class="form-label fw-bold">Datum</label>
                    <input type="date"
                           class="form-control <?= isset($fehler['datum']) ? 'is-invalid' : '' ?>"
                           id="datum" name="datum"
                           value="<?= htmlspecialchars($val_datum) ?>">
                    <?php if (isset($fehler['datum'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($fehler['datum']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-sm-6">
                    <label for="startzeit" class="form-label fw-bold">Startzeit</label>
                    <input type="time"
                           class="form-control <?= isset($fehler['startzeit']) ? 'is-invalid' : '' ?>"
                           id="startzeit" name="startzeit"
                           value="<?= htmlspecialchars($val_startzeit) ?>">
                    <?php if (isset($fehler['startzeit'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($fehler['startzeit']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="loch_anzahl" class="form-label fw-bold">Lochanzahl</label>
                    <select class="form-select <?= isset($fehler['loch_anzahl']) ? 'is-invalid' : '' ?>"
                            id="loch_anzahl" name="loch_anzahl">
                        <option value="">— bitte wählen —</option>
                        <option value="18" <?= $val_loch_anzahl === '18' ? 'selected' : '' ?>>18 Löcher</option>
                        <option value="9"  <?= $val_loch_anzahl === '9'  ? 'selected' : '' ?>>9 Löcher</option>
                    </select>
                    <?php if (isset($fehler['loch_anzahl'])): ?>
                        <div class="invalid-feedback d-block"><?= htmlspecialchars($fehler['loch_anzahl']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-sm-6">
                    <label for="max_mitspieler" class="form-label fw-bold">Max. Mitspieler</label>
                    <select class="form-select <?= isset($fehler['max_mitspieler']) ? 'is-invalid' : '' ?>"
                            id="max_mitspieler" name="max_mitspieler">
                        <option value="">— bitte wählen —</option>
                        <?php for ($i = 1; $i <= 3; $i++): ?>
                            <option value="<?= $i ?>"
                                <?= $val_max_mitspieler == $i ? 'selected' : '' ?>>
                                <?= $i ?> Mitspieler
                            </option>
                        <?php endfor; ?>
                    </select>
                    <?php if (isset($fehler['max_mitspieler'])): ?>
                        <div class="invalid-feedback d-block"><?= htmlspecialchars($fehler['max_mitspieler']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-3">
                <label for="bemerkung" class="form-label fw-bold">
                    Bemerkung <span class="text-muted fw-normal">(optional)</span>
                </label>
                <textarea class="form-control"
                          id="bemerkung" name="bemerkung"
                          rows="3" maxlength="200"><?= htmlspecialchars($val_bemerkung) ?></textarea>
            </div>

            <button type="submit" class="btn btn-success">Speichern</button>

        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
