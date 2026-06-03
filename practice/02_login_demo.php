<?php
// =============================================================
//  TeeTimeBuddy · Werkbank · Tag 5
//  Datei   : practice/login_demo/02_login_demo.php
//  Zweck   : B2 — $_POST auslesen, debug_table, Sticky E-Mail.
//            Zeigt, welche Daten beim Absenden ankommen —
//            noch ohne Datenbankzugriff.
//
//  WERKBANK-DATEI — gehört nicht ins Projektverzeichnis.
//
//  Aufruf: http://localhost/teetimebuddy/practice/login_demo/02_login_demo.php
// =============================================================

session_start();

// ------------------------------------------------------------
//  debug.php einbinden
//
//  Gibt $_POST in der Browser-Konsole aus (F12 → Konsole),
//  ohne die Seite zu verändern. Nur in der Werkbank — im
//  echten Login niemals POST-Daten ausgeben!
// ------------------------------------------------------------
define('DEBUG_MODE', true);    
require_once __DIR__ . '/../tools/debug.php';

// ------------------------------------------------------------
//  POST-Weiche + $_POST auslesen
//
//  Wir lesen die Formularfelder nur aus, wenn tatsächlich
//  ein POST-Request ankam — sonst sind die Variablen leer.
//
//  Null-Koaleszenz (?? '') schützt vor PHP-Notices, falls
//  ein Feld im Formular fehlen sollte.
//
//  $email wird als Sticky-Variable gebraucht (Wert bleibt
//  nach dem Absenden im Feld). $passwort wird bewusst NICHT
//  sticky gemacht — Passwörter nie zurück ins Formular schreiben.
// ------------------------------------------------------------
$istPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$email   = '';

if ($istPost) {
    $email    = $_POST['email']    ?? '';
    $passwort = $_POST['passwort'] ?? '';

    // Zeigt $_POST in der Konsole — zum Verstehen der Datenstruktur.
    // Network-Tab (F12) → Anfrage anklicken → Payload zeigt dasselbe.
    debug_table($_POST, '$_POST');
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login-Demo · Werkbank Tag 5</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/styles.css?v=2">
</head>
<body>

<nav class="navbar navbar-dark" style="background-color:#1a4a35">
    <div class="container">
        <span class="navbar-brand">
            <span class="brand-teetime">TeeTime</span><span class="brand-buddy">Buddy</span>
        </span>
        <span class="text-white-50 small">Werkbank · Tag 5 · 02_login_demo.php</span>
    </div>
</nav>

<div class="container py-4" style="max-width:480px">

    <h4 class="mb-1">Login — B2: POST auslesen</h4>
    <p class="text-muted small mb-4">
        Schau nach dem Absenden in die Konsole (F12) —
        dort erscheinen die Werte aus <code>$_POST</code>.
    </p>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">E-Mail</label>
            <!--
                Sticky Form: value="..." gibt den letzten Wert zurück.
                Bei Login-Formularen nur für E-Mail, NICHT für Passwort.
                Grund: Das Passwort soll nach einem Fehler erneut
                eingetippt werden — das verhindert versehentliches
                Speichern im Browser-Autofill.
            -->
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
        <!-- var_dump nur hier in der Werkbank — nie im echten Projekt! -->
        <p class="small fw-bold mb-1 mt-3">Inhalt von <code>$_POST</code>:</p>
        <pre class="bg-dark text-light p-3 rounded small"><?php var_dump($_POST); ?></pre>
    <?php endif; ?>

</div>

<footer class="text-center text-muted small py-3 border-top">
    Interaktive Gestaltung von Webseiten mit Datenbankanbindung · Tag 5
</footer>

</body>
</html>
