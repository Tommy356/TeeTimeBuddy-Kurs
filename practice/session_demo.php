<?php
// =============================================================
//  TeeTimeBuddy · Werkbank · Tag 5
//  Datei   : practice/session_demo.php
//  Zweck   : Den Session-Lebenszyklus Schritt für Schritt zeigen:
//            Session starten → Werte schreiben → lesen/prüfen → beenden
//
//  WERKBANK-DATEI — gehört nicht ins Projektverzeichnis.
//
//  Aufruf: http://localhost/teetimebuddy/practice/session_demo.php
// =============================================================

// ------------------------------------------------------------
//  Schritt 0: session_start()
//
//  MUSS die erste PHP-Anweisung sein — vor jeder Ausgabe,
//  auch vor Leerzeilen oder HTML außerhalb von PHP-Blöcken.
//  Sonst: "Cannot send session cookie - headers already sent".
//
//  Was passiert beim Aufruf?
//    a) Erster Besuch:  PHP erzeugt eine eindeutige Session-ID
//                       (z.B. "abc123xyz..."), legt eine Datei
//                       auf dem Server an und schickt die ID
//                       als Cookie "PHPSESSID" an den Browser.
//    b) Folgebesuch:    Browser schickt das Cookie mit → PHP
//                       findet die Datei → lädt $_SESSION.
//
//  Merksatz: Session-Daten liegen auf dem SERVER.
//            Im Browser steckt nur die ID (der "Spindschlüssel").
// ------------------------------------------------------------
session_start();

// Einloggt-Zustand direkt nach session_start() bestimmen —
// vor den exit-Blöcken, damit der Linter die Variable kennt.
$eingeloggt = isset($_SESSION['mitglied_id']);

// ------------------------------------------------------------
//  Schritt 4: Session beenden (Logout)
//
//  Zwei Teilschritte — beide sind nötig:
//    1. $_SESSION = []     → Daten aus dem Speicher entfernen
//                            (ohne das sind sie bis Schritt 2 noch lesbar)
//    2. session_destroy()  → Session-Datei auf dem Server löschen
//
//  Danach: Redirect auf dieselbe Seite (PRG-Pattern).
//  Ohne Redirect würde F5 den Logout erneut ausführen.
// ------------------------------------------------------------
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: session_demo.php');
    exit;
}

// ------------------------------------------------------------
//  Schritt 1: Session-Werte schreiben
//
//  $_SESSION ist ein superglobales Array wie $_GET oder $_POST,
//  aber es überlebt den Request — Werte bleiben bis zum
//  Logout oder Timeout erhalten.
//
//  Typische Inhalte nach dem Login:
//    - Mitglied-ID  → für alle DB-Abfragen ("wer bin ich?")
//    - Name         → für die Begrüßung in der Navbar
//    - Rechte       → für Zugriffsprüfungen ("darf ich das?")
//
//  Im echten Login (login.php) kommen diese Werte aus der DB:
//    $_SESSION['name']        = $row['vorname'];
//    $_SESSION['mitglied_id'] = $row['id'];
//  Hier sind sie hartcodiert, damit die Demo ohne DB läuft.
//
//  Redirect danach: verhindert, dass "Seite neu laden"
//  den Schreib-Request wiederholt (PRG-Pattern).
// ------------------------------------------------------------
if (isset($_GET['einloggen'])) {
    $_SESSION['name']           = 'Max Mustermann';
    $_SESSION['mitglied_id']    = 42;
    $_SESSION['berechtigungen'] = 'join,post';
    header('Location: session_demo.php');
    exit;
}

// ------------------------------------------------------------
//  Schritt 3: Einloggt-Zustand prüfen
//
//  isset($_SESSION['mitglied_id']) ist die Standardprüfung:
//    true  → Wert wurde gesetzt → Benutzer ist eingeloggt
//    false → Schlüssel fehlt    → keine aktive Session
//
//  Wichtig: Wir prüfen einen *spezifischen* Schlüssel, nicht
//  ob $_SESSION leer ist — das Array kann auch nach session_start()
//  noch andere Reste enthalten.
//
//  $eingeloggt wurde bereits direkt nach session_start() gesetzt
//  (vor den exit-Blöcken) und spiegelt den aktuellen Zustand wider.
// ------------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session-Demo · Werkbank Tag 5</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/styles.css?v=2">
</head>
<body>

<nav class="navbar navbar-dark" style="background-color:#1a4a35">
    <div class="container">
        <span class="navbar-brand">
            <span class="brand-teetime">TeeTime</span><span class="brand-buddy">Buddy</span>
        </span>
        <span class="text-white-50 small">Werkbank · Tag 5 · practice/session_demo.php</span>
    </div>
</nav>

<div class="container py-4" style="max-width:640px">

    <h4 class="mb-1">Session-Demo</h4>
    <p class="text-muted small mb-4">
        Klick auf die Schaltflächen und beobachte, wie sich
        <code>$_SESSION</code> und der Cookie im Browser verändern
        (F12 → Application → Cookies → PHPSESSID).
    </p>

    <!-- ===========================================================
         Schritt 2: Session-Werte lesen und anzeigen
         $_SESSION steht überall im Script zur Verfügung —
         kein require, kein Parameter nötig.
         =========================================================== -->
    <?php if ($eingeloggt): ?>
        <div class="alert alert-success">
            <strong>Session aktiv</strong><br>
            Name: <?= htmlspecialchars($_SESSION['name']) ?><br>
            ID: <?= (int)$_SESSION['mitglied_id'] ?> &nbsp;·&nbsp;
            Berechtigungen: <?= htmlspecialchars($_SESSION['berechtigungen']) ?>
        </div>
    <?php else: ?>
        <div class="alert alert-secondary">
            <code>$_SESSION</code> ist leer — noch keine Werte gesetzt.
        </div>
    <?php endif; ?>

    <!-- Aktionsschaltflächen — lösen je einen GET-Request aus -->
    <div class="d-flex gap-2 mb-4">
        <!--
            "?einloggen=1" → setzt $_SESSION-Werte (Schritt 1 oben)
            "?logout=1"    → leert und zerstört die Session (Schritt 4)
            Beide Aktionen enden mit header('Location: ...') + exit,
            damit danach ein sauberer GET ohne Query-Parameter folgt.
        -->
        <a href="?einloggen=1" class="btn btn-success btn-sm">▶ Session setzen</a>
        <?php if ($eingeloggt): ?>
            <a href="?logout=1" class="btn btn-danger btn-sm">■ Session beenden</a>
        <?php endif; ?>
    </div>

    <!-- var_dump zeigt den aktuellen Inhalt von $_SESSION.
         Im Projekt würde man das NIE ausgeben — nur hier zum Lernen. -->
    <p class="small fw-bold mb-1">Aktueller Inhalt von <code>$_SESSION</code>:</p>
    <pre class="bg-dark text-light p-3 rounded small"><?php var_dump($_SESSION); ?></pre>

    <!-- Erklärungskasten: Wo liegen die Daten? -->
    <div class="alert alert-info mt-4 small">
        <strong>Wo werden Session-Daten gespeichert?</strong><br><br>
        Auf dem <strong>Server</strong> — standardmäßig als Datei unter
        <code>/tmp/sess_&lt;session-id&gt;</code>.<br>
        Im Browser liegt nur die <strong>Session-ID</strong> als Cookie
        (<code>PHPSESSID</code>) — kein Name, keine Rechte, keine Daten.<br><br>
        Das unterscheidet Sessions von Cookies:
        Cookies speichern Daten <em>im Browser</em>, Sessions <em>auf dem Server</em>.
    </div>

</div>

<footer class="text-center text-muted small py-3 border-top">
    Interaktive Gestaltung von Webseiten mit Datenbankanbindung · Tag 5
</footer>

</body>
</html>
