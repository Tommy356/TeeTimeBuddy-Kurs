<?php
// =============================================================
//  TeeTimeBuddy · Werkbank · Tag 5
//  Datei   : practice/logout_demo.php
//  Zweck   : Session sauber beenden und auf die Login-Seite
//            weiterleiten. Diese Datei enthält nur PHP-Code —
//            kein HTML, kein Formular, keine Ausgabe.
//
//  WERKBANK-DATEI — gehört nicht ins Projektverzeichnis.
//
//  Aufruf: Wird von user_demo.php über den Logout-Button aufgerufen.
// =============================================================

// ------------------------------------------------------------
//  session_start() — auch beim Logout zwingend erforderlich!
//
//  Ohne session_start() kennt PHP die aktuelle Session nicht
//  und kann sie weder leeren noch zerstören.
//  session_start() muss also vor JEDEM Zugriff auf $_SESSION
//  stehen — egal ob lesen, schreiben oder löschen.
// ------------------------------------------------------------
session_start();

// ------------------------------------------------------------
//  Session beenden — zwei Schritte, beide nötig
//
//  Schritt 1: $_SESSION = []
//    Leert das superglobale Array im Arbeitsspeicher sofort.
//    Ohne diesen Schritt wären die Daten bis zum Ende des
//    Requests noch über $_SESSION lesbar.
//
//  Schritt 2: session_destroy()
//    Löscht die Session-Datei auf dem Server (z.B. /tmp/sess_abc123).
//    Danach existiert keine serverseitige Session mehr.
//    Das Session-Cookie im Browser bleibt aber noch bis zum
//    nächsten Request erhalten — es zeigt dann nur noch auf
//    eine nicht mehr existierende Datei.
//
//  Merksatz: $_SESSION = [] löscht die Daten, session_destroy()
//  löscht den "Spind" auf dem Server.
// ------------------------------------------------------------
$_SESSION = [];
session_destroy();

// ------------------------------------------------------------
//  Redirect zur Login-Seite
//
//  Nach dem Logout leiten wir sofort weiter — der Benutzer
//  soll keine "leere" Seite sehen.
//
//  exit nach header() ist Pflicht: ohne exit würde PHP den
//  restlichen Code weiter ausführen, auch wenn der Browser
//  bereits umgeleitet wird.
// ------------------------------------------------------------
header('Location: 05_login_demo.php');
exit;
