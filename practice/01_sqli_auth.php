<?php
// ============================================================
// TeeTimeBuddy · Werkbank Tag 8
// 01_sqli_auth.php — SQL-Injection Demo: Authentication Bypass
//
// ⚠ ABSICHTLICH UNSICHER — NUR FÜR DEMONSTRATIONSZWECKE
// Diese Datei zeigt wie ein Login OHNE Prepared Statements
// durch SQL-Injection umgangen werden kann.
//
// Angriff: ' OR '1'='1 in E-Mail und/oder Passwort eingeben
// ============================================================

require_once __DIR__ . '/../db/db.php';

$email  = '';
$pw     = '';
$result = null;
$sql_angezeigt = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pw    = $_POST['passwort'] ?? '';

    // ⚠ UNSICHER: Eingaben direkt in den SQL-String eingebaut
    // Ein Angreifer kann die Abfrage so manipulieren, dass sie
    // immer true ergibt — ohne gültiges Passwort zu kennen.
    $sql = "SELECT id, vorname, nachname, email
            FROM   mitglieder
            WHERE  email = '$email'
            AND    passwort_hash = '$pw'";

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
    <title>01 · SQL-Injection: Auth Bypass (unsicher)</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="alert alert-danger">
    <strong>⚠ Demonstrationsdatei — absichtlich unsicher!</strong>
    Nur im <code>practice/</code>-Ordner verwenden.
</div>

<h4>SQL-Injection · Authentication Bypass</h4>
<p class="text-muted">
    Normaler Login: E-Mail + Passwort korrekt eingeben.<br>
    <strong>Angriff:</strong> In beide Felder <code>' OR '1'='1</code> eingeben —
    kein gültiges Passwort nötig.
</p>

<form method="post" class="mb-4" style="max-width: 420px;">
    <div class="mb-3">
        <label class="form-label">E-Mail</label>
        <input type="text" name="email" class="form-control"
               value="<?= htmlspecialchars($email) ?>"
               placeholder="z.B. ' OR '1'='1">
    </div>
    <div class="mb-3">
        <label class="form-label">Passwort</label>
        <input type="text" name="passwort" class="form-control"
               value="<?= htmlspecialchars($pw) ?>"
               placeholder="z.B. ' OR '1'='1">
    </div>
    <button type="submit" class="btn btn-primary">Login</button>
</form>

<?php if ($sql_angezeigt !== ''): ?>
    <h6>Ausgeführtes SQL:</h6>
    <pre class="bg-light p-3 border rounded"><?= htmlspecialchars($sql_angezeigt) ?></pre>

    <h6>Ergebnis:</h6>
    <?php if (is_string($result)): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($result) ?></div>
    <?php elseif (count($result) === 0): ?>
        <div class="alert alert-secondary">Keine Treffer — Login fehlgeschlagen.</div>
    <?php else: ?>
        <div class="alert alert-danger">
            <strong><?= count($result) ?> Datensatz/Datensätze zurückgegeben — Login "erfolgreich"!</strong>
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
<a href="01_sqli_auth_sicher.php" class="btn btn-success btn-sm">
    → Zur sicheren Version
</a>

</body>
</html>
