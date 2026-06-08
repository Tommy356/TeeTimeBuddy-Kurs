<?php
// =============================================================================
// TeeTimeBuddy · Ankündigung erstellen — Stufe 03: Formular + Sticky Form
// =============================================================================

require_once 'init.php';
nurMitBerechtigung('post');

$plaetze = $pdo->query(
    'SELECT p.id, p.name, g.name AS club_name
       FROM plaetze p
       JOIN golfclubs g ON g.id = p.club_id
      ORDER BY g.name, p.name'
)->fetchAll();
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

        <form method="post" action="">

            <!-- Platz-Dropdown — Schritt 3: selected-Attribut für Sticky Form ergänzt -->
            <div class="mb-3">
                <label for="platz_id" class="form-label fw-bold">Golfplatz</label>
                <select class="form-select" id="platz_id" name="platz_id">
                    <option value="">— bitte wählen —</option>
                    <?php foreach ($plaetze as $p): ?>
                        <option value="<?= $p['id'] ?>"
                            <?= ($post_platz_id ?? '') == $p['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['club_name'] . ' – ' . $p['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Schritt 3: Datum + Uhrzeit — Sticky via $post_datum ?? '' -->
            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="datum" class="form-label fw-bold">Datum</label>
                    <input type="date"
                           class="form-control"
                           id="datum"
                           name="datum"
                           value="<?= htmlspecialchars($post_datum ?? '') ?>">
                </div>
                <div class="col-sm-6">
                    <label for="startzeit" class="form-label fw-bold">Startzeit</label>
                    <input type="time"
                           class="form-control"
                           id="startzeit"
                           name="startzeit"
                           value="<?= htmlspecialchars($post_startzeit ?? '') ?>">
                </div>
            </div>

            <!-- Schritt 3: Lochanzahl + Max. Mitspieler -->
            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="loch_anzahl" class="form-label fw-bold">Lochanzahl</label>
                    <select class="form-select" id="loch_anzahl" name="loch_anzahl">
                        <option value="">— bitte wählen —</option>
                        <option value="18" <?= ($post_loch_anzahl ?? '') === '18' ? 'selected' : '' ?>>18 Löcher</option>
                        <option value="9"  <?= ($post_loch_anzahl ?? '') === '9'  ? 'selected' : '' ?>>9 Löcher</option>
                    </select>
                </div>
                <div class="col-sm-6">
                    <label for="max_mitspieler" class="form-label fw-bold">Max. Mitspieler</label>
                    <select class="form-select" id="max_mitspieler" name="max_mitspieler">
                        <option value="">— bitte wählen —</option>
                        <?php for ($i = 1; $i <= 3; $i++): ?>
                            <option value="<?= $i ?>"
                                <?= ($post_max_mitspieler ?? '') == $i ? 'selected' : '' ?>>
                                <?= $i ?> Mitspieler
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <!-- Schritt 3: Bemerkung — optional, textarea mit Sticky -->
            <div class="mb-3">
                <label for="bemerkung" class="form-label fw-bold">
                    Bemerkung <span class="text-muted fw-normal">(optional)</span>
                </label>
                <textarea class="form-control"
                          id="bemerkung"
                          name="bemerkung"
                          rows="3"
                          maxlength="200"><?= htmlspecialchars($post_bemerkung ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-success">Speichern</button>

        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
