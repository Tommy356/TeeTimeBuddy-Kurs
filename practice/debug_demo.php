<?php
// =============================================================
//  TeeTimeBuddy · Werkbank · Tag 4
//  Datei   : practice/debug_demo.php
//  Zweck   : Das debug.php-Modul in Aktion zeigen.
//            Wird direkt nach get_demo.php in der Werkbank
//            durchgespielt.
//
//  WERKBANK-DATEI — gehört nicht ins Projektverzeichnis.
// =============================================================

// DEBUG_MODE manuell aktivieren — in der Werkbank noch
// ohne config.php. Im Projekt kommt das aus config.php.
define('DEBUG_MODE', true);

// debug.php einbinden — aus dem tools/-Ordner.
// Im Projekt: require_once __DIR__ . '/../tools/debug.php';
require_once __DIR__ . '/../tools/debug.php';

// ------------------------------------------------------------
//  Beispieldaten — so wie sie im Projekt vorkommen würden
// ------------------------------------------------------------

// Simulierter $_GET-Inhalt (wie nach Formular-Absenden)
$filter_datum   = $_GET['datum']    ?? null;
$filter_loch    = $_GET['loch']     ?? null;
$filter_club_id = $_GET['club_id']  ?? null;

// Simuliertes DB-Ergebnis (wie aus angebote.php)
$ankuendigungen = [
    [
        'id'            => 1,
        'datum'         => '2026-06-15',
        'startzeit'     => '09:00',
        'platz'         => 'Golfclub Hösel · Nord',
        'loch_anzahl'   => 18,
        'vorname'       => 'Anna',
        'nachname'      => 'Müller',
        'frei'          => 2,
    ],
    [
        'id'            => 2,
        'datum'         => '2026-06-16',
        'startzeit'     => '11:30',
        'platz'         => 'Golfclub Hösel · Süd',
        'loch_anzahl'   => 9,
        'vorname'       => 'Ben',
        'nachname'      => 'Schmidt',
        'frei'          => 0,
    ],
];

// ------------------------------------------------------------
//  Debug-Ausgaben — diese erscheinen NUR in der Konsole,
//  nicht auf der Seite selbst
// ------------------------------------------------------------

debug_trennlinie('Seiten-Start: debug_demo.php');

// Einfache Werte aus $_GET
debug_log($filter_datum,   'filter_datum   ($_GET)');
debug_log($filter_loch,    'filter_loch    ($_GET)');
debug_log($filter_club_id, 'filter_club_id ($_GET)');

// Ganzes $_GET-Array als Tabelle
debug_table($_GET, '$_GET komplett');

// DB-Ergebnis als Tabelle — ideal für fetchAll()-Ergebnisse
debug_table($ankuendigungen, 'DB-Ergebnis: $ankuendigungen');

// Fehlermeldung demonstrieren
if ($filter_loch !== null && !in_array($filter_loch, ['9', '18'])) {
    debug_error('Ungültige Lochanzahl empfangen', $filter_loch);
}

debug_trennlinie('Seiten-Ende');

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Werkbank · debug.php Demo · Tag 4</title>
    <style>
        body       { font-family: sans-serif; max-width: 720px;
                     margin: 40px auto; padding: 0 20px; }
        h1         { font-size: 1.3rem; border-bottom: 2px solid #2d6a4f;
                     padding-bottom: 8px; }
        h2         { font-size: 1.05rem; color: #2d6a4f; margin-top: 28px; }
        .box       { background: #f0f4f0; border-left: 4px solid #2d6a4f;
                     padding: 14px 18px; border-radius: 4px; margin: 16px 0;
                     font-size: 0.9rem; }
        .hinweis   { background: #fff8e1; border-left: 4px solid #f59e0b;
                     padding: 14px 18px; border-radius: 4px; margin: 16px 0;
                     font-size: 0.9rem; }
        code       { background: #e8f0e8; padding: 2px 6px;
                     border-radius: 3px; font-size: 0.85rem; }
        pre        { background: #1e293b; color: #e2e8f0; padding: 14px;
                     border-radius: 4px; font-size: 0.85rem;
                     line-height: 1.6; overflow-x: auto; }
        label      { display: block; margin-top: 12px; font-weight: bold;
                     font-size: 0.9rem; }
        input, select { width: 100%; padding: 7px 10px; margin-top: 4px;
                        font-size: 1rem; border: 1px solid #ccc;
                        border-radius: 4px; box-sizing: border-box; }
        button     { margin-top: 16px; padding: 9px 24px;
                     background: #2d6a4f; color: white; border: none;
                     border-radius: 4px; font-size: 1rem; cursor: pointer; }
        button:hover { background: #1b4332; }
        .fn-liste  { display: grid; grid-template-columns: 1fr 1fr;
                     gap: 12px; margin-top: 12px; }
        .fn-box    { background: #e8f0e8; border: 1px solid #a8d5b5;
                     padding: 10px 14px; border-radius: 4px; font-size: 0.85rem; }
        .fn-box strong { display: block; font-family: monospace;
                         color: #1b4332; margin-bottom: 4px; }
    </style>
</head>
<body>

<h1>Werkbank · debug.php Demo · Tag 4</h1>

<div class="box">
    <strong>Öffne die Browser-Konsole!</strong><br><br>
    Drücke <strong>F12</strong> → Tab <strong>Konsole</strong> (Chrome/Edge)
    oder <strong>Console</strong> (Firefox).<br>
    Dort siehst du alle Debug-Ausgaben — die Seite selbst bleibt sauber.
</div>

<!-- ===========================================================
     TESTFORMULAR — GET, damit die Parameter in der URL
     sichtbar sind (Wiederholung get_demo.php)
     =========================================================== -->
<h2>Testformular (GET)</h2>
<form method="get" action="">
    <label for="datum">Datum</label>
    <input type="date" id="datum" name="datum"
           value="<?= htmlspecialchars($filter_datum ?? '') ?>">

    <label for="loch">Lochanzahl</label>
    <select id="loch" name="loch">
        <option value="">-- alle --</option>
        <option value="9"  <?= $filter_loch === '9'  ? 'selected' : '' ?>>9 Löcher</option>
        <option value="18" <?= $filter_loch === '18' ? 'selected' : '' ?>>18 Löcher</option>
        <option value="99" <?= $filter_loch === '99' ? 'selected' : '' ?>>99 (ungültig → Fehler)</option>
    </select>

    <button type="submit">Absenden → Konsole prüfen</button>
    <?php if (!empty($_GET)): ?>
        <a href="debug_demo.php" style="margin-left:14px; font-size:0.9rem;">
            ✕ Zurücksetzen
        </a>
    <?php endif; ?>
</form>

<!-- ===========================================================
     ERKLÄRUNG DER FUNKTIONEN
     =========================================================== -->
<h2>Die vier Funktionen</h2>

<div class="fn-liste">
    <div class="fn-box">
        <strong>debug_log($wert, $label)</strong>
        Beliebiger Wert: String, Zahl, Boolean, Array, Objekt.
        Erscheint als <code>console.log()</code>.
    </div>
    <div class="fn-box">
        <strong>debug_table($array, $label)</strong>
        Array oder DB-Ergebnis als formatierte Tabelle.
        Erscheint als <code>console.table()</code>.
    </div>
    <div class="fn-box">
        <strong>debug_error($meldung, $kontext)</strong>
        Fehlermeldung rot hervorgehoben.
        Erscheint als <code>console.error()</code>.
    </div>
    <div class="fn-box">
        <strong>debug_trennlinie($titel)</strong>
        Grüne Trennlinie zwischen Abschnitten.
        Erscheint als <code>console.log()</code> mit Styling.
    </div>
</div>

<!-- ===========================================================
     CODE-BEISPIELE
     =========================================================== -->
<h2>So sieht es im Code aus</h2>
<pre><?php echo htmlspecialchars(
'<?php
// 1. Einbinden (einmalig pro Datei)
require_once __DIR__ . \'/../tools/debug.php\';

// 2. Einfache Variable ausgeben
debug_log($filter_datum, \'filter_datum\');

// 3. $_GET als Tabelle
debug_table($_GET, \'$_GET\');

// 4. DB-Ergebnis als Tabelle
$liste = $stmt->fetchAll();
debug_table($liste, \'DB-Ergebnis\');

// 5. Fehlermeldung
if (empty($filter_datum)) {
    debug_error(\'Datum fehlt\', $_GET);
}

// 6. Abschnitte trennen
debug_trennlinie(\'Filter-Auswertung\');'
); ?></pre>

<!-- ===========================================================
     EINBINDEN IM PROJEKT
     =========================================================== -->
<h2>Übernahme ins Projekt</h2>

<div class="hinweis">
    <strong>Schritt 1</strong> — <code>debug.php</code> in den <code>tools/</code>-Ordner legen<br><br>
    <strong>Schritt 2</strong> — <code>DEBUG_MODE</code> in <code>config.php</code> eintragen:<br>
    <pre style="margin: 8px 0;">define('DEBUG_MODE', true);  // Entwicklung
define('DEBUG_MODE', false); // Produktion</pre>
    <strong>Schritt 3</strong> — in jeder Projektseite einbinden (nach <code>config.php</code>):<br>
    <pre style="margin: 8px 0;">require_once __DIR__ . '/config.php';
require_once __DIR__ . '/tools/debug.php';</pre>
    <strong>Wichtig:</strong> <code>DEBUG_MODE = false</code> setzen bevor die Seite live geht —
    sonst sehen alle Besucher eure Variablen in der Konsole. Kommt ausführlich auf Tag 8.
</div>

</body>
</html>
