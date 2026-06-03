<?php
// =============================================================
//  TeeTimeBuddy · Werkbank · Tag 5
//  Datei   : practice/user_demo.php
//  Zweck   : Seitenschutz demonstrieren: nicht eingeloggte
//            User werden sofort umgeleitet. Eingeloggte User
//            sehen den Session-Inhalt und einen Logout-Button.
//            Vorstufe zur Funktion nurEingeloggt() in functions.php.
//
//  WERKBANK-DATEI — gehört nicht ins Projektverzeichnis.
//
//  Aufruf: http://localhost/teetimebuddy/practice/user_demo.php
// =============================================================

session_start();

// ------------------------------------------------------------
//  Seitenschutz — Guard Clause
//
//  Bevor irgendein HTML ausgegeben wird, prüfen wir ob der
//  Benutzer eingeloggt ist. Ist das nicht der Fall, leiten
//  wir sofort auf die Login-Seite weiter.
//
//  Das Muster heißt "Guard Clause" — eine frühe Rückgabe/
//  Weiterleitung, die verhindert, dass der restliche Code
//  mit einem ungültigen Zustand läuft.
//
//  Im echten Projekt wird daraus die Hilfsfunktion:
//    function nurEingeloggt() {
//        if (!isset($_SESSION['mitglied_id'])) {
//            header('Location: login.php'); exit;
//        }
//    }
//  Diese Funktion reicht man dann per init.php in alle
//  geschützten Seiten ein.
//
//  Testen: URL direkt im Browser aufrufen ohne vorher
//  eingeloggt zu sein → Redirect passiert sofort.
// ------------------------------------------------------------
if (!isset($_SESSION['mitglied_id'])) {
    header('Location: 05_login_demo.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User-Demo · Werkbank Tag 5</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/styles.css?v=2">
</head>
<body>

<nav class="navbar navbar-dark" style="background-color:#1a4a35">
    <div class="container">
        <span class="navbar-brand">
            <span class="brand-teetime">TeeTime</span><span class="brand-buddy">Buddy</span>
        </span>
        <span class="text-white-50 small">Werkbank · Tag 5 · user_demo.php</span>
    </div>
</nav>

<div class="container py-4" style="max-width:640px">

    <!--
        $_SESSION['vorname'] und $_SESSION['nachname'] wurden in
        05_login_demo.php nach erfolgreichem Login gesetzt.
        htmlspecialchars() schützt vor XSS — auch bei Daten aus
        der eigenen Datenbank ist das gute Praxis.
    -->
    <h4 class="mb-4">Eingeloggt als: <?= htmlspecialchars($_SESSION['vorname'] . ' ' . $_SESSION['nachname']) ?></h4>

    <div class="alert alert-success">
        Seitenschutz aktiv — diese Seite ist nur für eingeloggte Nutzer erreichbar.<br>
        <small class="text-success">Teste es: logout → URL direkt aufrufen → Redirect zu Login.</small>
    </div>

    <!-- ===========================================================
         Session-Inhalt anzeigen
         var_dump($_SESSION) zeigt alle aktuell gespeicherten Werte.
         Im echten Projekt würde man das NIE ausgeben — nur hier
         zum Verstehen und Nachvollziehen des Session-Inhalts.
         =========================================================== -->
    <p class="small fw-bold mb-1">Aktueller Inhalt von <code>$_SESSION</code>:</p>
    <pre class="bg-dark text-light p-3 rounded small mb-4"><?php var_dump($_SESSION); ?></pre>

    <!--
        Der Logout-Link zeigt auf logout_demo.php, welche die
        Session beendet und zurück auf die Login-Seite leitet.
        Ein einfacher Link reicht hier — kein Formular nötig,
        da Logout keine schreibende Datenbankoperation ist.
    -->
    <a href="logout_demo.php" class="btn btn-danger">Logout</a>

</div>

<footer class="text-center text-muted small py-3 border-top">
    Interaktive Gestaltung von Webseiten mit Datenbankanbindung · Tag 5
</footer>

</body>
</html>
