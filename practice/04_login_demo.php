<?php
// =============================================================
//  TeeTimeBuddy · Werkbank · Tag 5
//  Datei   : practice/login_demo/04_login_demo.php
//  Zweck   : B4 — password_verify(): Hash gegen Eingabe prüfen.
//            Login-Erfolg und -Fehler werden angezeigt,
//            aber noch keine Session gesetzt (kommt in B5).
//
//  WERKBANK-DATEI — gehört nicht ins Projektverzeichnis.
//
//  Aufruf: http://localhost/teetimebuddy/practice/login_demo/04_login_demo.php
// =============================================================

session_start();

require_once __DIR__ . '/../db/db.php';
require_once __DIR__ . '/../tools/debug.php';

$istPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$email   = '';
$fehler  = '';

if ($istPost) {
    $email    = $_POST['email']    ?? '';
    $passwort = $_POST['passwort'] ?? '';

    debug_table($_POST, '$_POST');

    $stmt = $pdo->prepare(
        'SELECT id, vorname, nachname, passwort_hash, berechtigungen
           FROM mitglieder
          WHERE email = :email'
    );
    $stmt->execute([':email' => $email]);
    $mitglied = $stmt->fetch();

    // ------------------------------------------------------------
    //  password_verify() — Hash gegen Klartexteingabe prüfen
    //
    //  Funktionsweise:
    //    password_hash('geheim', PASSWORD_DEFAULT) → '$2y$10$...'
    //    password_verify('geheim', '$2y$10$...')   → true
    //    password_verify('falsch', '$2y$10$...')   → false
    //
    //  Warum nicht einfach hash($passwort) === $passwort_hash?
    //  password_hash() fügt ein zufälliges "Salt" ein — derselbe
    //  Klartext ergibt jedes Mal einen anderen Hash. password_verify()
    //  kennt das Salt und kann trotzdem korrekt vergleichen.
    //
    //  Die Bedingung prüft beides in einem Schritt:
    //    $mitglied              → E-Mail existiert in der DB
    //    password_verify(...)   → Passwort stimmt zum Hash
    //
    //  Fehlermeldung bewusst vage ("E-Mail oder Passwort falsch"):
    //    Eine präzise Meldung ("E-Mail nicht gefunden") würde
    //    verraten, welche E-Mail-Adressen registriert sind —
    //    das ist ein Sicherheitsrisiko (User Enumeration).
    // ------------------------------------------------------------
    if ($mitglied && password_verify($passwort, $mitglied['passwort_hash'])) {
        debug_log($mitglied['vorname'] . ' ' . $mitglied['nachname'], 'Login OK');
    } else {
        $fehler = 'E-Mail oder Passwort falsch.'; // bewusst vage!
        debug_log($fehler, 'Login fehlgeschlagen');
    }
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
        <span class="text-white-50 small">Werkbank · Tag 5 · 04_login_demo.php</span>
    </div>
</nav>

<div class="container py-4" style="max-width:480px">

    <h4 class="mb-1">Login — B4: password_verify()</h4>
    <p class="text-muted small mb-4">
        Passwort gegen den gespeicherten Hash prüfen.
        Bei Erfolg erscheint eine grüne Meldung — Session
        wird noch nicht gesetzt, das kommt in <strong>B5</strong>.
    </p>

    <?php if ($fehler): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($fehler) ?></div>
    <?php endif; ?>

    <?php if ($istPost && !$fehler): ?>
        <div class="alert alert-success">
            Passwort korrekt — <code>password_verify()</code> hat <code>true</code> zurückgegeben.
        </div>
    <?php endif; ?>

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

</div>

<footer class="text-center text-muted small py-3 border-top">
    Interaktive Gestaltung von Webseiten mit Datenbankanbindung · Tag 5
</footer>

</body>
</html>
