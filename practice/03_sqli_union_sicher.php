<?php
// ============================================================
// TeeTimeBuddy · Werkbank Tag 8
// 03_sqli_union_sicher.php — UNION Attack: GESCHÜTZT
//
// Schutz: Prepared Statement.
// Der UNION-Payload wird als gebundener Parameter übergeben.
// Die Datenbankengine interpretiert ihn nie als SQL-Syntax —
// UNION, SELECT, -- sind bedeutungslos.
// ============================================================

require_once __DIR__ . '/../db/db.php';

$suche  = '';
$result = null;
$sql_angezeigt = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $suche = $_POST['club'] ?? '';

    // ✅ SICHER: Prepared Statement mit benanntem Platzhalter.
    // Auch = statt LIKE — konsistent mit der unsicheren Version.
    $sql = 'SELECT id, name
            FROM   golfclubs
            WHERE  name = :suche';

    $sql_angezeigt = $sql;

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':suche' => $suche]);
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
    <title>03 · SQL-Injection: UNION Attack (sicher)</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="alert alert-success">
    <strong>✅ Geschützte Version — Prepared Statement</strong>
</div>

<h4>SQL-Injection · UNION Attack — geschützt</h4>
<p class="text-muted">
    Dieselbe Eingabe <code>' UNION SELECT email, passwort_hash FROM mitglieder #</code>
    funktioniert hier nicht mehr.<br>
    Der Platzhalter <code>:suche</code> wird als reiner String übergeben —
    nie als SQL interpretiert. <code>UNION</code> und <code>--</code>
    sind für die Datenbank bedeutungslose Zeichen im Suchwert.
</p>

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
    <strong>Angriffs-Payload zum Testen:</strong><br>
    <code>' UNION SELECT email, passwort_hash FROM mitglieder #</code>
</div>

<?php if ($sql_angezeigt !== ''): ?>
    <h6>SQL-Template (Platzhalter bleibt Platzhalter):</h6>
    <pre class="bg-light p-3 border rounded"><?= htmlspecialchars($sql_angezeigt) ?></pre>

    <h6>Ergebnis:</h6>
    <?php if (is_string($result)): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($result) ?></div>
    <?php elseif (count($result) === 0): ?>
        <div class="alert alert-success">
            Keine Treffer — Angriff wirkungslos.
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <?= count($result) ?> Treffer für echten Suchbegriff:
        </div>
        <table class="table table-bordered table-sm">
            <thead class="table-dark">
                <tr><th>id</th><th>name</th></tr>
            </thead>
            <tbody>
                <?php foreach ($result as $row): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$row['id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>

<hr>
<a href="03_sqli_union.php" class="btn btn-outline-danger btn-sm">
    ← Zur unsicheren Version
</a>

</body>
</html>