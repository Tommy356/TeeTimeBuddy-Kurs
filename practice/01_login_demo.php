<?php
// =============================================================
//  TeeTimeBuddy · Werkbank · Tag 5
//  Datei   : practice/login_demo/01_login_demo.php
//  Zweck   : B1 — Gerüst: session_start(), POST-Weiche,
//            Login-Formular ohne Verarbeitung.
//            Ausgangspunkt für die folgenden Stufen B2–B5.
//
//  WERKBANK-DATEI — gehört nicht ins Projektverzeichnis.
//
//  Aufruf: http://localhost/teetimebuddy/practice/login_demo/01_login_demo.php
// =============================================================

// ------------------------------------------------------------
//  session_start()
//
//  Muss als erste PHP-Anweisung stehen — vor jeder Ausgabe.
//  Auch wenn wir die Session hier noch nicht nutzen, gehört
//  der Aufruf von Anfang an ins Gerüst: Login-Seiten brauchen
//  immer Zugriff auf $_SESSION (z.B. um zu prüfen ob jemand
//  bereits eingeloggt ist).
// ------------------------------------------------------------
session_start();

// ------------------------------------------------------------
//  POST-Weiche
//
//  $_SERVER['REQUEST_METHOD'] enthält die HTTP-Methode:
//    'GET'  → normaler Seitenaufruf, Formular anzeigen
//    'POST' → Formular wurde abgeschickt, Daten verarbeiten
//
//  Diese Weiche ist das Grundgerüst jeder Login-Seite.
//  In B1 tun wir noch nichts mit $istPost — wir bauen
//  die Verarbeitung Stufe für Stufe in B2–B5 ein.
// ------------------------------------------------------------
$istPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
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
        <span class="text-white-50 small">Werkbank · Tag 5 · 01_login_demo.php</span>
    </div>
</nav>

<div class="container py-4" style="max-width:480px">

    <h4 class="mb-1">Login — B1: Formular</h4>
    <p class="text-muted small mb-4">
        Gerüst mit <code>session_start()</code>, POST-Weiche und Formular.
        Beim Absenden passiert noch nichts — das kommt in B2.
    </p>

    <!--
        method="post" → Felder gehen als HTTP-Body, NICHT in die URL.
        Das ist für Login-Formulare Pflicht: Passwörter dürfen
        nie als URL-Parameter übertragen werden (sichtbar in Logs,
        Browser-History, Referrer-Headern).

        action="" → sendet an dieselbe Datei (aktuellen URL).
    -->
    <form method="post">
        <div class="mb-3">
            <label class="form-label">E-Mail</label>
            <input type="email" name="email" class="form-control"
                   placeholder="z.B. anna@golfclub.de">
        </div>
        <div class="mb-3">
            <label class="form-label">Passwort</label>
            <input type="password" name="passwort" class="form-control">
        </div>
        <button type="submit" class="btn btn-success w-100">Einloggen</button>
    </form>

    <div class="alert alert-info mt-4 small">
        <strong>Was passiert beim Absenden?</strong><br>
        Noch nichts — <code>$istPost</code> ist zwar <code>true</code>,
        aber wir lesen <code>$_POST</code> noch nicht aus.
        Das kommt in <strong>B2</strong>.
    </div>

</div>

<footer class="text-center text-muted small py-3 border-top">
    Interaktive Gestaltung von Webseiten mit Datenbankanbindung · Tag 5
</footer>

</body>
</html>
