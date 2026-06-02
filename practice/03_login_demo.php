<?php
// =============================================================
//  TeeTimeBuddy · Werkbank · Tag 5
//  Datei   : practice/login_demo/03_login_demo.php
//  Zweck   : B3 — Datenbankabfrage: Mitglied per E-Mail suchen.
//            Zeigt das Ergebnis in der Konsole — noch ohne
//            Passwortprüfung (das kommt in B4).
//
//  WERKBANK-DATEI — gehört nicht ins Projektverzeichnis.
//
//  Aufruf: http://localhost/teetimebuddy/practice/login_demo/03_login_demo.php
// =============================================================

session_start();

require_once __DIR__ . '/../db/db.php';
require_once __DIR__ . '/../tools/debug.php';

$istPost  = ($_SERVER['REQUEST_METHOD'] === 'POST');
$email    = '';
$mitglied = null;   // null = noch nicht gesucht / nicht gefunden

if ($istPost) {
    $email    = $_POST['email']    ?? '';
    $passwort = $_POST['passwort'] ?? '';

    debug_table($_POST, '$_POST');

    // ------------------------------------------------------------
    //  DB-Abfrage: Mitglied per E-Mail suchen
    //
    //  Wichtig: Das Passwort gehört NICHT in die SQL-WHERE-Klausel.
    //  Grund: Wir suchen zuerst den Datensatz und prüfen dann den
    //  Hash mit password_verify() in PHP (kommt in B4).
    //
    //  Würden wir das Passwort direkt im SQL prüfen, müssten wir
    //  es im Klartext übergeben — das widerspricht dem Hash-Prinzip.
    //
    //  fetch() gibt zurück:
    //    - ein assoziatives Array wenn die E-Mail gefunden wurde
    //    - false wenn kein Treffer
    //
    //  Prepared Statement schützt vor SQL-Injection: der Wert aus
    //  $_POST wird nie direkt in den SQL-String eingebaut.
    // ------------------------------------------------------------
    $stmt = $pdo->prepare(
        'SELECT id, vorname, nachname, passwort_hash, berechtigungen
           FROM mitglieder
          WHERE email = :email'
    );
    $stmt->execute([':email' => $email]);
    $mitglied = $stmt->fetch();

    // Zeigt den DB-Treffer (oder false) in der Konsole.
    // Beachte: passwort_hash ist hier sichtbar — nur in der Werkbank tolerierbar!
    debug_log($mitglied, 'mitglied aus DB');
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login-Demo · Werkbank Tag 5</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../css/styles.css?v=2">
</head>
<body>

<nav class="navbar navbar-dark" style="background-color:#1a4a35">
    <div class="container">
        <span class="navbar-brand">
            <span class="brand-teetime">TeeTime</span><span class="brand-buddy">Buddy</span>
        </span>
        <span class="text-white-50 small">Werkbank · Tag 5 · 03_login_demo.php</span>
    </div>
</nav>

<div class="container py-4" style="max-width:480px">

    <h4 class="mb-1">Login — B3: DB-Abfrage</h4>
    <p class="text-muted small mb-4">
        Mitglied per E-Mail in der DB suchen. Das Passwort wird
        noch nicht geprüft — schau in die Konsole (F12) was zurückkommt.
    </p>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">E-Mail</label>
            <input type="email" name="email" class="form-control"
                   placeholder="z.B. anna@golfclub.de"
                   value="<?= htmlspecialchars($email) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Passwort</label>
            <input type="password" name="passwort" class="form-control">
        </div>
        <button type="submit" class="btn btn-success w-100">Einloggen</button>
    </form>

    <?php if ($istPost): ?>
        <hr>
        <!-- Zeigt ob fetch() einen Datensatz oder false zurückgegeben hat -->
        <p class="small fw-bold mb-1 mt-3">Ergebnis von <code>$stmt->fetch()</code>:</p>
        <pre class="bg-dark text-light p-3 rounded small"><?php var_dump($mitglied); ?></pre>
    <?php endif; ?>

</div>

<footer class="text-center text-muted small py-3 border-top">
    Interaktive Gestaltung von Webseiten mit Datenbankanbindung · Tag 5
</footer>

</body>
</html>
