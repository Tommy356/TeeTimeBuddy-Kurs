<?php
// ============================================================
// TeeTimeBuddy · Werkbank Tag 8
// 02_sqli_extract.php — SQL-Injection Demo: Data Extraction
//
// ⚠ ABSICHTLICH UNSICHER — NUR FÜR DEMONSTRATIONSZWECKE
//
// Szenario: Suchfeld für Mitglieder nach Nachnamen.
// Angriff: ' OR '1'='1 eingeben → alle Datensätze
// inkl. E-Mail, Handicap, passwort_hash werden ausgegeben.
//
// Hinweis zum Payload: Kein -- am Ende nötig.
// MariaDB/MySQL erkennt -- nur als Kommentar wenn ein
// Leerzeichen folgt (-- Kommentar). Da das schließende
// Anführungszeichen im Original-SQL ohnehin durch die
// OR-Bedingung umgangen wird, reicht ' OR '1'='1 vollständig.
// ============================================================

require_once __DIR__ . '/../db/db.php';

$suche  = '';
$result = null;
$sql_angezeigt = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $suche = $_POST['nachname'] ?? '';

    // ⚠ UNSICHER: $suche direkt in den SQL-String eingebaut.
    // SELECT * liefert absichtlich ALLE Spalten — inkl.
    // sensibler Daten wie passwort_hash.
    $sql = "SELECT *
            FROM   mitglieder
            WHERE  nachname = '$suche'";

    $sql_angezeigt = $sql;

    try {
        $stmt   = $pdo->query($sql);
        $result = $stmt->fetchAll();
    } catch (PDOException $e) {
        $result = 'FEHLER: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>02 · SQL-Injection: Data Extraction (unsicher)</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="alert alert-danger">
    <strong>⚠ Demonstrationsdatei — absichtlich unsicher!</strong>
    Nur im <code>practice/</code>-Ordner verwenden.
</div>

<h4>SQL-Injection · Data Extraction</h4>
<p class="text-muted">
    Normales Suchfeld: Nachname eingeben → passende Mitglieder erscheinen.<br>
    <strong>Angriff:</strong> <code>' OR '1'='1</code> eingeben →
    alle Mitglieder inkl. sensibler Daten werden ausgegeben.
</p>
<div class="alert alert-secondary small py-2">
    <strong>Hinweis zum Payload:</strong>
    Kein <code>--</code> am Ende nötig. MariaDB erkennt <code>--</code> nur als
    Kommentar wenn danach ein Leerzeichen folgt — ohne Leerzeichen entsteht ein
    SQL-Syntaxfehler. Die OR-Bedingung allein reicht vollständig.
</div>

<form method="post" class="mb-4" style="max-width: 420px;">
    <div class="mb-3">
        <label class="form-label">Nachname suchen</label>
        <input type="text" name="nachname" class="form-control"
               value="<?= htmlspecialchars($suche) ?>"
               placeholder="z.B. Müller  oder  ' OR '1'='1">
    </div>
    <button type="submit" class="btn btn-primary">Suchen</button>
</form>

<?php if ($sql_angezeigt !== ''): ?>
    <h6>Ausgeführtes SQL:</h6>
    <pre class="bg-light p-3 border rounded"><?= htmlspecialchars($sql_angezeigt) ?></pre>

    <h6>Ergebnis:</h6>
    <?php if (is_string($result)): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($result) ?></div>
    <?php elseif (count($result) === 0): ?>
        <div class="alert alert-secondary">Keine Treffer.</div>
    <?php else: ?>
        <div class="alert alert-danger">
            <strong><?= count($result) ?> Datensatz/Datensätze — komplette Tabelle ausgegeben!</strong>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm small">
                <thead class="table-dark">
                    <tr>
                        <?php foreach (array_keys($result[0]) as $col): ?>
                            <th><?= htmlspecialchars($col) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($result as $row): ?>
                    <tr>
                        <?php foreach ($row as $val): ?>
                            <td><?= htmlspecialchars((string)($val ?? '')) ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
<?php endif; ?>

<hr>
<a href="02_sqli_extract_sicher.php" class="btn btn-success btn-sm">
    → Zur sicheren Version
</a>

</body>
</html>
