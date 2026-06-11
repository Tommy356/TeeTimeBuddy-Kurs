<?php
// =============================================================
//  TeeTimeBuddy · Debug-Konsolen-Modul · Tag 4
//  Datei   : tools/debug.php
//  Zweck   : PHP-Variablen und -Arrays in die Browser-
//            JavaScript-Konsole ausgeben, ohne die Seite
//            zu verändern.
//
//  VERWENDUNG:
//    require_once __DIR__ . '/tools/debug.php';   // einbinden
//    debug_log($variable, 'mein Label');    // einfacher Wert
//    debug_table($array,  'meine Tabelle'); // Array als Tabelle
//    debug_error('Etwas ist schiefgegangen.');
//
//  EIN-/AUSSCHALTEN:
//    In config.php:
//      define('DEBUG_MODE', true);   // Entwicklung
//      define('DEBUG_MODE', false);  // Produktion
//
//    Ist DEBUG_MODE nicht definiert, ist das Modul standardmäßig
//    DEAKTIVIERT — sicheres Verhalten ohne config.php.
//
//  WICHTIG (Vorschau Tag 8):
//    Debug-Output in der Produktion lassen ist ein
//    Sicherheitsrisiko. Variablennamen, Datenbankstrukturen
//    und interne Logik werden für jeden sichtbar, der die
//    Browser-Konsole öffnet. DEBUG_MODE immer auf false
//    setzen bevor eine Seite live geht.
// =============================================================


// ------------------------------------------------------------
//  Hilfsfunktion: ist Debugging aktiv?
//
//  defined() prüft ob die Konstante überhaupt existiert —
//  verhindert einen PHP-Notice wenn config.php nicht geladen
//  wurde. DEBUG_MODE selbst muss dann noch true sein.
// ------------------------------------------------------------
function debug_aktiv(): bool {
    return defined('DEBUG_MODE') && DEBUG_MODE === true;
}


// ------------------------------------------------------------
//  debug_log() — einfacher Wert oder Variable
//
//  Gibt einen beliebigen PHP-Wert als console.log() aus.
//  Funktioniert mit Strings, Zahlen, Booleans, Arrays und
//  Objekten — alles wird via json_encode() serialisiert.
//
//  Parameter:
//    $wert   — der auszugebende Wert (beliebiger Typ)
//    $label  — optionaler Name, erscheint vor dem Wert
//              in der Konsole
//
//  Beispiel:
//    debug_log($filter_datum, 'filter_datum');
//    → console.log('[TTB] filter_datum', "2026-06-15")
// ------------------------------------------------------------
function debug_log(mixed $wert, string $label = ''): void {
    if (!debug_aktiv()) return;

    // json_encode() wandelt PHP-Werte in gültiges JSON um.
    // JSON_UNESCAPED_UNICODE: Umlaute bleiben lesbar (ä statt \u00e4).
    // JSON_PRETTY_PRINT: verschachtelte Arrays werden eingerückt.
    $json = json_encode($wert, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

    // Der Label erscheint als erster Parameter in console.log —
    // so kann man in der Konsole sofort sehen, welche Variable
    // gemeint ist, wenn mehrere debug_log()-Aufrufe auf einer
    // Seite sind.
    $labelJs = $label !== ''
        ? "'[TTB] " . addslashes($label) . "'"
        : "'[TTB]'";

    // Das <script>-Tag wird direkt in den HTML-Output geschrieben.
    // Es erscheint im Browser nicht sichtbar, wird aber vom
    // JavaScript-Interpreter ausgeführt.
    echo "<script>console.log({$labelJs}, {$json});</script>\n";
}


// ------------------------------------------------------------
//  debug_table() — Array als formatierte Tabelle
//
//  console.table() zeigt ein Array oder assoziatives Array
//  als übersichtliche Tabelle in der Konsole — ideal für
//  Datenbankabfragen und $_GET / $_POST.
//
//  Parameter:
//    $array  — ein Array (indexiert oder assoziativ)
//    $label  — optionaler Name, erscheint als console.log()
//              über der Tabelle
//
//  Beispiel:
//    debug_table($_GET, '$_GET');
//    debug_table($ankuendigungen, 'DB-Ergebnis');
// ------------------------------------------------------------
function debug_table(mixed $array, string $label = ''): void {
    if (!debug_aktiv()) return;

    // Kurzer Label als Überschrift über der Tabelle —
    // console.table() selbst zeigt keinen Titel.
    if ($label !== '') {
        $labelJs = "'[TTB] " . addslashes($label) . "'";
        echo "<script>console.log({$labelJs});</script>\n";
    }

    $json = json_encode($array, JSON_UNESCAPED_UNICODE);
    echo "<script>console.table({$json});</script>\n";
}


// ------------------------------------------------------------
//  debug_error() — Fehlermeldung in der Konsole
//
//  console.error() zeigt die Meldung rot mit einem
//  Fehler-Icon — gut sichtbar zwischen normalen Ausgaben.
//  Sinnvoll für: Validierungsfehler, unerwartete Zustände,
//  fehlende Werte.
//
//  Parameter:
//    $meldung — die Fehlermeldung als String
//    $kontext — optionale Zusatzinfo (z.B. Variablenwert)
//
//  Beispiel:
//    debug_error('Datum fehlt', $_GET);
//    → console.error('[TTB] Datum fehlt', {...})
// ------------------------------------------------------------
function debug_error(string $meldung, mixed $kontext = null): void {
    if (!debug_aktiv()) return;

    $meldungJs = "'" . addslashes('[TTB] ' . $meldung) . "'";

    if ($kontext !== null) {
        $kontextJson = json_encode($kontext, JSON_UNESCAPED_UNICODE);
        echo "<script>console.error({$meldungJs}, {$kontextJson});</script>\n";
    } else {
        echo "<script>console.error({$meldungJs});</script>\n";
    }
}


// ------------------------------------------------------------
//  debug_trennlinie() — visuelle Trennung in der Konsole
//
//  Gibt eine Trennlinie aus — nützlich wenn mehrere Seiten
//  oder Abschnitte nacheinander debuggt werden.
//
//  Beispiel:
//    debug_trennlinie('Filter-Auswertung');
//    → console.log('─── [TTB] Filter-Auswertung ───')
// ------------------------------------------------------------
function debug_trennlinie(string $titel = ''): void {
    if (!debug_aktiv()) return;

    $text = $titel !== ''
        ? '\u2500\u2500\u2500 [TTB] ' . addslashes($titel) . ' \u2500\u2500\u2500'
        : '\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500\u2500';

    echo "<script>console.log('%c{$text}', 'color: #2d6a4f; font-weight: bold;');</script>\n";
}
