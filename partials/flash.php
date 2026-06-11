<?php
// =============================================================================
// TeeTimeBuddy · Flash-Meldungen
// Datei   : partials/flash.php
//
// Zweck   : Zeigt einmalige Session-Meldungen nach einem Redirect an —
//           z. B. „Bitte melde dich an." nach nurEingeloggt() oder
//           „Du hast keine Berechtigung." nach nurMitBerechtigung().
//
// Konzept : Das Flash-Pattern funktioniert so:
//           1. Seite A setzt $_SESSION['meldung'] und leitet per Redirect weiter.
//           2. Seite B bindet dieses Partial ein.
//           3. Das Partial liest die Meldung, gibt sie aus und löscht sie sofort.
//           Beim nächsten Seitenaufruf ist die Session sauber — die Meldung
//           erscheint genau einmal, nicht bei jedem F5.
//
// Einbinden: require_once 'partials/flash.php'  im HTML-Body,
//            dort wo der Alert erscheinen soll (typischerweise über dem
//            Seiteninhalt, nach der Navbar).
//
// Voraussetzung: session_start() muss bereits gelaufen sein — das übernimmt
//                init.php, das jede Seite als erstes einbindet.
// =============================================================================

// ------------------------------------------------------------
//  Nur ausgeben wenn eine Meldung vorhanden ist
//
//  Kein isset() nötig — empty() gibt true für nicht gesetzte
//  Variablen, leere Strings und null. Der gesamte Block wird
//  übersprungen wenn keine Meldung in der Session liegt.
// ------------------------------------------------------------
if (!empty($_SESSION['meldung'])) {

    // ------------------------------------------------------------
    //  Meldungstext und Typ auslesen
    //
    //  meldung_typ steuert die Bootstrap-Alert-Farbe:
    //    'success' → grün   (z. B. „Registrierung erfolgreich")
    //    'danger'  → rot    (z. B. „Keine Berechtigung")
    //    'warning' → gelb   (z. B. „Bitte melde dich an")
    //    'info'    → blau   (allgemeine Hinweise)
    //
    //  Der Fallback-Wert 'info' greift, wenn meldung_typ nicht gesetzt
    //  wurde — defensiv, damit kein ungültiger CSS-Klassenname entsteht.
    //
    //  htmlspecialchars() schützt vor XSS: Sonderzeichen wie < > & "
    //  werden in HTML-Entities umgewandelt, bevor sie ausgegeben werden.
    //  Das ist hier besonders wichtig, weil die Meldung aus der Session
    //  stammt — auch Session-Daten sind grundsätzlich nicht vertrauenswürdig.
    // ------------------------------------------------------------
    $typ     = htmlspecialchars($_SESSION['meldung_typ'] ?? 'info', ENT_QUOTES, 'UTF-8');
    $meldung = htmlspecialchars($_SESSION['meldung'],               ENT_QUOTES, 'UTF-8');

    // ------------------------------------------------------------
    //  Session-Variablen sofort löschen (Flash-Verhalten)
    //
    //  unset() direkt nach dem Auslesen — nicht erst nach der Ausgabe.
    //  So ist die Session schon sauber, wenn der Browser die Seite
    //  mit F5 neu lädt: die Meldung erscheint genau einmal.
    // ------------------------------------------------------------
    unset($_SESSION['meldung'], $_SESSION['meldung_typ']);

    // ------------------------------------------------------------
    //  HTML ausgeben — Heredoc hält den PHP-Block durchgehend offen,
    //  kein wechselndes Öffnen/Schließen von PHP-Tags nötig.
    //  Variablen werden innerhalb von {$var} interpoliert.
    // ------------------------------------------------------------
    echo <<<HTML
    <div class="alert alert-{$typ} alert-dismissible fade show" role="alert">
        {$meldung}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    HTML;
}
