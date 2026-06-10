<?php
// ============================================================
// TeeTimeBuddy · Werkbank Tag 8
// 01_sqli_auth_sicher.php — Authentication Bypass: GESCHÜTZT
//
// Schutz: Prepared Statement mit benannten Platzhaltern.
// Die Eingabe wird niemals als SQL interpretiert — egal was
// der Benutzer eingibt.
// ============================================================

require_once __DIR__ . '/../db/db.php';

$email  = '';
$pw     = '';
$result = null;
$sql_angezeigt = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pw    = $_POST['passwort'] ?? '';

    // ✅ SICHER: Prepared Statement — Eingaben sind Parameter,
    // kein Teil des SQL-Texts. ' OR '1'='1 wird als reiner
    // String behandelt, nicht als SQL-Logik.
    $sql = 'SELECT id, vorname, nachname, email
            FROM   mitglieder
            WHERE  email = :email
            AND    passwort_hash = :pw';

    $sql_angezeigt = $sql;

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email, ':pw' => $pw]);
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
    <title>01 · SQL-Injection: Auth Bypass (sicher)</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="alert alert-success">
    <strong>✅ Geschützte Version — Prepared Statement</strong>
</div>

<h4>SQL-Injection · Authentication Bypass — geschützt</h4>
<p class="text-muted">
    Dieselbe Eingabe <code>' OR '1'='1</code> funktioniert hier nicht mehr.<br>
    Der Platzhalter <code>:email</code> wird als reiner String übergeben —
    nie als SQL interpretiert.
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
    <h6>SQL-Template (Platzhalter bleiben Platzhalter):</h6>
    <pre class="bg-light p-3 border rounded"><?= htmlspecialchars($sql_angezeigt) ?></pre>

    <h6>Ergebnis:</h6>
    <?php if (is_string($result)): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($result) ?></div>
    <?php elseif (count($result) === 0): ?>
        <div class="alert alert-success">
            Keine Treffer — Angriff wirkungslos. Login fehlgeschlagen.
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Login erfolgreich (echte Zugangsdaten verwendet).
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
<a href="01_sqli_auth.php" class="btn btn-outline-danger btn-sm">
    ← Zur unsicheren Version
</a>
<a href="02_sqli_extract.php" class="btn btn-primary btn-sm ms-2">
    → Nächste Demo
</a>

</body>
</html>
