<?php
/**
 * Werkbank Tag 6 — Stufe 3: lastInsertId() → INSERT in teilnahmen
 * Zwei verkettete INSERTs: Ankündigung anlegen, dann Ersteller als Teilnehmer eintragen.
 *
 * Aufgabe:
 *   1. Formular absenden.
 *   2. Beachte: lastInsertId() muss DIREKT nach dem ersten execute() aufgerufen werden.
 *   3. Prüfe phpMyAdmin: beide Tabellen — ankuendigungen UND teilnahmen.
 * 
 *  Ausführen mit: http://localhost/teetimebuddy/practice/03_insert_demo.php
 */

require_once '../init.php';
nurEingeloggt();

$meldung   = '';
$neue_id   = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $platz_id    = (int)($_POST['platz_id']      ?? 0);
    $datum       = trim($_POST['datum']           ?? '');
    $startzeit   = trim($_POST['startzeit']       ?? '');
    $loch_anzahl = (int)($_POST['loch_anzahl']    ?? 18);
    $max         = (int)($_POST['max_mitspieler'] ?? 3);
    $bemerkung   = trim($_POST['bemerkung']       ?? '');

    // ── 1. INSERT in ankuendigungen ───────────────────────────────────────────
    $stmt1 = $pdo->prepare(
        'INSERT INTO ankuendigungen
            (ersteller_id, platz_id, datum, startzeit, loch_anzahl, max_mitspieler, bemerkung)
         VALUES
            (:eid, :pid, :datum, :start, :loch, :max, :bem)'
    );
    $stmt1->execute([
        ':eid'   => $_SESSION['mitglied_id'],
        ':pid'   => $platz_id,
        ':datum' => $datum,
        ':start' => $startzeit,
        ':loch'  => $loch_anzahl,
        ':max'   => $max,
        ':bem'   => $bemerkung ?: null,
    ]);

    // ── 2. lastInsertId() — DIREKT nach execute(), nicht später! ──────────────
    $neue_id = $pdo->lastInsertId();

    // ── 3. INSERT in teilnahmen — Ersteller automatisch eintragen ────────────
    $stmt2 = $pdo->prepare(
        "INSERT INTO teilnahmen (ankuendigung_id, mitglied_id, status)
         VALUES (:aid, :mid, 'angemeldet')"
    );
    $stmt2->execute([
        ':aid' => $neue_id,
        ':mid' => $_SESSION['mitglied_id'],
    ]);

    $meldung = "Ankündigung #{$neue_id} angelegt + Ersteller als Teilnehmer eingetragen.";
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Werkbank: lastInsertId()</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<h4>Werkbank Stufe 3 — <code>lastInsertId()</code> → INSERT in <code>teilnahmen</code></h4>

<?php if ($meldung): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($meldung) ?>
        <br><small>Prüfe phpMyAdmin: <code>ankuendigungen</code> und <code>teilnahmen</code></small>
    </div>
<?php endif ?>

<form method="post" class="mt-3" style="max-width: 420px;">
    <div class="mb-2">
        <label class="form-label">Platz-ID</label>
        <input type="number" name="platz_id" class="form-control"
               value="<?= htmlspecialchars($_POST['platz_id'] ?? '1') ?>" min="1">
    </div>
    <div class="mb-2">
        <label class="form-label">Datum</label>
        <input type="date" name="datum" class="form-control"
               value="<?= htmlspecialchars($_POST['datum'] ?? date('Y-m-d')) ?>"
               min="<?= date('Y-m-d') ?>">
    </div>
    <div class="mb-2">
        <label class="form-label">Startzeit</label>
        <input type="time" name="startzeit" class="form-control"
               value="<?= htmlspecialchars($_POST['startzeit'] ?? '10:00') ?>">
    </div>
    <div class="mb-2">
        <label class="form-label">Lochanzahl</label>
        <select name="loch_anzahl" class="form-select">
            <option value="9"  <?= ($_POST['loch_anzahl'] ?? '18') === '9'  ? 'selected' : '' ?>>9 Löcher</option>
            <option value="18" <?= ($_POST['loch_anzahl'] ?? '18') === '18' ? 'selected' : '' ?>>18 Löcher</option>
        </select>
    </div>
    <div class="mb-2">
        <label class="form-label">Max. Mitspieler (1–3)</label>
        <input type="number" name="max_mitspieler" class="form-control"
               value="<?= htmlspecialchars($_POST['max_mitspieler'] ?? '3') ?>" min="1" max="3">
    </div>
    <div class="mb-3">
        <label class="form-label">Bemerkung (optional)</label>
        <input type="text" name="bemerkung" class="form-control"
               value="<?= htmlspecialchars($_POST['bemerkung'] ?? '') ?>">
    </div>
    <button type="submit" class="btn btn-success">Anlegen + als Teilnehmer eintragen</button>
</form>
</body>
</html>
