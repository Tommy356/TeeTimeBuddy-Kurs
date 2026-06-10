<?php
// ============================================================
// TeeTimeBuddy · Werkbank Tag 8
// 03_sqli_union.php — SQL-Injection Demo: UNION Attack
//
// ⚠ ABSICHTLICH UNSICHER — NUR FÜR DEMONSTRATIONSZWECKE
//
// Szenario: Suche nach Golfclub-Namen (öffentliche Funktion,
// kein Login nötig — erscheint harmlos).
//
// Angriff: UNION SELECT hängt eine zweite Abfrage an, die
// E-Mail-Adressen und Passwort-Hashes aus mitglieder liest.
//
// Technischer Hinweis zu UNION:
// Beide SELECT-Teile müssen GLEICH VIELE Spalten haben.
// Die ursprüngliche Abfrage liefert 2 Spalten (id, name).
// Der UNION-Teil muss also ebenfalls 2 Spalten liefern:
//   email, passwort_hash
// Daher lautet der Angriff:
//   ' UNION SELECT email, passwort_hash FROM mitglieder #
//
// Wichtig: Die Abfrage verwendet = statt LIKE.
// Mit LIKE '%$suche%' würde das % nach dem -- landen:
//   WHERE name LIKE '%...--%'  → MariaDB-Syntaxfehler.
// Mit = wird das SQL korrekt zu:
//   WHERE name = '' UNION SELECT ... #  (Rest auskommentiert)
// ============================================================

require_once __DIR__ . '/../db/db.php';

$suche  = '';
$result = null;
$sql_angezeigt = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $suche = $_POST['club'] ?? '';

    // ⚠ UNSICHER: Suche nach Clubnamen, direkt eingebaut.
    // Bewusst = statt LIKE — damit der UNION-Payload mit --
    // korrekt funktioniert (LIKE '%...--%' bricht ab, weil %
    // nach dem Kommentar-Zeichen landet).
    $sql = "SELECT id, name
            FROM   golfclubs
            WHERE  name = '$suche'";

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
    <title>03 · SQL-Injection: UNION Attack (unsicher)</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="alert alert-danger">
    <strong>⚠ Demonstrationsdatei — absichtlich unsicher!</strong>
    Nur im <code>practice/</code>-Ordner verwenden.
</div>

<h4>SQL-Injection · UNION Attack</h4>
<p class="text-muted">
    Normales Suchfeld: Clubnamen exakt eingeben → Club erscheint.<br>
    <strong>Angriff:</strong> UNION hängt eine zweite Abfrage an eine bestehende an.<br>
    Beide SELECTs müssen gleich viele Spalten haben — hier 2 (id + name).<br>
    Eingabe: <code>' UNION SELECT email, passwort_hash FROM mitglieder #</code>
</p>
<div class="alert alert-secondary small py-2">
    <strong>Hinweis:</strong> Die Abfrage verwendet <code>=</code> statt <code>LIKE</code>.
    Mit <code>LIKE '%$suche%'</code> würde das <code>%</code> nach dem <code>--</code> landen
    und einen Syntaxfehler erzeugen. Mit <code>=</code> klappt der Angriff korrekt.
</div>

<form method="post" class="mb-4" style="max-width: 520px;">
    <div class="mb-3">
        <label class="form-label">Golfclub suchen (exakter Name)</label>
        <input type="text" name="club" class="form-control"
               value="<?= htmlspecialchars($suche) ?>"
               placeholder="z.B. Golfclub Hösel e.V.  oder  UNION-Angriff einfügen">
    </div>
    <button type="submit" class="btn btn-primary">Suchen</button>
</form>

<div class="alert alert-secondary small">
    <strong>Angriffs-Payload zum Kopieren:</strong><br>
    <code>' UNION SELECT email, passwort_hash FROM mitglieder #</code>
</div>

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
            <strong><?= count($result) ?> Zeilen zurückgegeben —
            Passwort-Hashes aus mitglieder sichtbar!</strong>
        </div>
        <table class="table table-bordered table-sm">
            <thead class="table-dark">
                <tr>
                    <th>Spalte 1 (id / email)</th>
                    <th>Spalte 2 (name / passwort_hash)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($result as $row): ?>
                <tr>
                    <?php foreach ($row as $val): ?>
                        <td class="font-monospace small">
                            <?= htmlspecialchars((string)($val ?? '')) ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>

<hr>
<a href="03_sqli_union_sicher.php" class="btn btn-success btn-sm">
    → Zur sicheren Version
</a>

</body>
</html>