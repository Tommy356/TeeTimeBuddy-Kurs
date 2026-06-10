<?php
// ============================================================
// TeeTimeBuddy · Werkbank Tag 8
// 02_sqli_extract_sicher.php — Data Extraction: GESCHÜTZT
//
// Schutz: Prepared Statement + bewusst nur benötigte Spalten
// selektieren (kein SELECT *).
// ============================================================

require_once __DIR__ . '/../db/db.php';

$suche  = '';
$result = null;
$sql_angezeigt = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $suche = $_POST['nachname'] ?? '';

    // ✅ SICHER: Prepared Statement + nur benötigte Spalten.
    // ' OR '1'='1' -- wird als reiner Suchwert behandelt —
    // kein Datensatz hat diesen Nachnamen → keine Treffer.
    $sql = 'SELECT id, vorname, nachname, email
            FROM   mitglieder
            WHERE  nachname = :nachname';

    $sql_angezeigt = $sql;

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':nachname' => $suche]);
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
    <title>02 · SQL-Injection: Data Extraction (sicher)</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="alert alert-success">
    <strong>✅ Geschützte Version — Prepared Statement + gezielter SELECT</strong>
</div>

<h4>SQL-Injection · Data Extraction — geschützt</h4>
<p class="text-muted">
    <code>' OR '1'='1' --</code> liefert hier keine Ergebnisse mehr.<br>
    Zusätzlich: Kein <code>SELECT *</code> — nur die Felder die wirklich
    gebraucht werden. <code>passwort_hash</code> erscheint nie in der Ausgabe.
</p>

<form method="post" class="mb-4" style="max-width: 420px;">
    <div class="mb-3">
        <label class="form-label">Nachname suchen</label>
        <input type="text" name="nachname" class="form-control"
               value="<?= htmlspecialchars($suche) ?>"
               placeholder="z.B. Müller  oder  ' OR '1'='1' --">
    </div>
    <button type="submit" class="btn btn-primary">Suchen</button>
</form>

<?php if ($sql_angezeigt !== ''): ?>
    <h6>SQL-Template:</h6>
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
                <tr>
                    <th>id</th><th>vorname</th><th>nachname</th><th>email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($result as $row): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$row['id']) ?></td>
                    <td><?= htmlspecialchars($row['vorname']) ?></td>
                    <td><?= htmlspecialchars($row['nachname']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>

<hr>
<a href="02_sqli_extract.php" class="btn btn-outline-danger btn-sm">
    ← Zur unsicheren Version
</a>
<a href="03_sqli_union.php" class="btn btn-primary btn-sm ms-2">
    → Nächste Demo
</a>

</body>
</html>
