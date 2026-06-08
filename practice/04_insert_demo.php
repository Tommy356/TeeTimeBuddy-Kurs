<?php
/**
 * Werkbank Tag 6 — Stufe 4: Transaktion
 * Beide INSERTs in einer atomaren Transaktion — entweder beide oder keiner.
 *
 * Aufgabe:
 *   1. Formular normal absenden → beide INSERTs klappen.
 *   2. Für den Fehlertest: ändere in Zeile (*) die Spalte 'status' zu 'ungueltig'
 *      → rollBack() greift, kein INSERT bleibt in der DB.
 *   3. Stelle 'status' danach wieder zurück.
  * 
 *  Ausführen mit: http://localhost/teetimebuddy/practice/04_insert_demo.php
*/

require_once '../init.php';
nurEingeloggt();

$meldung      = '';
$meldung_typ  = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $platz_id    = (int)($_POST['platz_id']      ?? 0);
    $datum       = trim($_POST['datum']           ?? '');
    $startzeit   = trim($_POST['startzeit']       ?? '');
    $loch_anzahl = (int)($_POST['loch_anzahl']    ?? 18);
    $max         = (int)($_POST['max_mitspieler'] ?? 3);
    $bemerkung   = trim($_POST['bemerkung']       ?? '');

    try {
        // ── Transaktion starten ───────────────────────────────────────────────
        $pdo->beginTransaction();

        // ── 1. INSERT in ankuendigungen ───────────────────────────────────────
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

        // ── 2. lastInsertId() — direkt nach execute() ─────────────────────────
        $neue_id = $pdo->lastInsertId();

        // ── 3. INSERT in teilnahmen ───────────────────────────────────────────
        $stmt2 = $pdo->prepare(
            "INSERT INTO teilnahmen (ankuendigung_id, mitglied_id, status)
             VALUES (:aid, :mid, 'angemeldet')"  // (*) für Fehlertest: 'angemeldet' → 'ungueltig'
        );
        $stmt2->execute([
            ':aid' => $neue_id,
            ':mid' => $_SESSION['mitglied_id'],
        ]);

        // ── Alles OK → dauerhaft speichern ────────────────────────────────────
        $pdo->commit();
        $meldung = "Transaktion erfolgreich — Ankündigung #{$neue_id} + Teilnahme gespeichert.";

    } catch (PDOException $e) {
        // ── Fehler → alles rückgängig ─────────────────────────────────────────
        $pdo->rollBack();
        $meldung     = 'Fehler — rollBack() ausgeführt. Kein Datensatz wurde gespeichert.';
        $meldung_typ = 'danger';
        // Für Debugging (nur in der Werkbank):
        $meldung    .= '<br><small>PDO-Fehler: ' . htmlspecialchars($e->getMessage()) . '</small>';
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Werkbank: Transaktion</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<h4>Werkbank Stufe 4 — Transaktion: <code>beginTransaction</code> / <code>commit</code> / <code>rollBack</code></h4>
<p class="text-muted small">
    Für den Fehlertest: Zeile (*) im PHP-Code auf <code>'ungueltig'</code> ändern,
    dann absenden — <code>rollBack()</code> verhindert jeden Eintrag in der DB.
</p>

<?php if ($meldung): ?>
    <div class="alert alert-<?= $meldung_typ ?>">
        <?= $meldung ?>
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
    <button type="submit" class="btn btn-success">Anlegen (mit Transaktion)</button>
</form>
</body>
</html>
