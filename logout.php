<?php
// =============================================================
//  TeeTimeBuddy – Logout
//  Datei   : logout.php
//  Zweck   : Beendet die Session sauber und leitet zur
//            Login-Seite weiter.
//
//  Lernziele (Kursplan):
//    Tag 5  – session_destroy(), Session sauber beenden
//
//  Hinweis: Diese Seite hat kein HTML – sie arbeitet nur
//  und leitet dann sofort weiter. Kein direkter Aufruf
//  im Browser vorgesehen.
// =============================================================

session_start();

// Session-Daten löschen
$_SESSION = [];

// Session-Cookie im Browser löschen
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Session auf dem Server zerstören
session_destroy();

// Zur Login-Seite weiterleiten mit Bestätigungshinweis
header('Location: login.php?hinweis=abgemeldet');
exit;