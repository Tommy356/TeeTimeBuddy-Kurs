<?php
// =============================================================================
// TeeTimeBuddy · Ankündigung erstellen — Stufe 04: POST-Verarbeitung + Validierung
// =============================================================================

require_once 'init.php';
nurMitBerechtigung('post');

$plaetze = $pdo->query(
    'SELECT p.id, p.name, g.name AS club_name
       FROM plaetze p
       JOIN golfclubs g ON g.id = p.club_id
      ORDER BY g.name, p.name'
)->fetchAll();

// Schritt 4: POST-Weiche — unterscheidet zwischen erstem Aufruf (GET) und Absenden (POST)
$istPost = ($_SERVER['REQUEST_METHOD'] === 'POST');

// Schritt 4: Fehler-Array — wird bei der Validierung befüllt; leeres Array = alles ok
$fehler = [];

if ($istPost) {
    // Schritt 4: Formulardaten aus $_POST auslesen und bereinigen.
    //            trim() entfernt führende/nachfolgende Leerzeichen.
    //            ?? '' schützt vor undefined-index-Notices.
    $post_platz_id       = $_POST['platz_id']       ?? '';
    $post_datum          = trim($_POST['datum']      ?? '');
    $post_startzeit      = trim($_POST['startzeit']  ?? '');
    $post_loch_anzahl    = $_POST['loch_anzahl']     ?? '';
    $post_max_mitspieler = $_POST['max_mitspieler']  ?? '';
    $post_bemerkung      = trim($_POST['bemerkung']  ?? '');

    // Schritt 4: Validierung — Fehler werden als assoziatives Array gesammelt.
    //            Der Schlüssel entspricht dem Feldnamen, damit das HTML gezielt
    //            auf $fehler['feldname'] prüfen kann.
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

    // Schritt 4: Wenn keine Fehler → Speichern folgt in Stufe 05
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

        <!-- Schritt 4: Sammel-Alert — erscheint nur wenn mindestens ein Fehler vorhanden -->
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
                            <?= ($post_platz_id ?? '') == $p['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['club_name'] . ' – ' . $p['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <!-- Schritt 4: Inline-Fehlermeldung — nur sichtbar wenn $fehler['platz_id'] gesetzt -->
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
                           value="<?= htmlspecialchars($post_datum ?? '') ?>">
                    <?php if (isset($fehler['datum'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($fehler['datum']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-sm-6">
                    <label for="startzeit" class="form-label fw-bold">Startzeit</label>
                    <input type="time"
                           class="form-control <?= isset($fehler['startzeit']) ? 'is-invalid' : '' ?>"
                           id="startzeit" name="startzeit"
                           value="<?= htmlspecialchars($post_startzeit ?? '') ?>">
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
                        <option value="18" <?= ($post_loch_anzahl ?? '') === '18' ? 'selected' : '' ?>>18 Löcher</option>
                        <option value="9"  <?= ($post_loch_anzahl ?? '') === '9'  ? 'selected' : '' ?>>9 Löcher</option>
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
                                <?= ($post_max_mitspieler ?? '') == $i ? 'selected' : '' ?>>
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
                          rows="3" maxlength="200"><?= htmlspecialchars($post_bemerkung ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-success">Speichern</button>

        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
