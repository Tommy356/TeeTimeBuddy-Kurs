<?php
// ==============================================================
//  TeeTimeBuddy · Werkbank · Tag 4
//  Datei   : practice/debug_demo.php
//  Zweck   : Das debug.php-Modul in Aktion zeigen.
//            Wird direkt nach get_demo.php in der Werkbank
//            durchgespielt.
//
//  WERKBANK-DATEI — gehört nicht ins Projektverzeichnis.
//
//  Aufruf: http://localhost/teetimebuddy/practice/debug_demo.php
// ==============================================================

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Werkbank · debug.php Demo · Tag 4</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="py-5">
<div class="container" style="max-width: 720px;">

<h1 class="h5 border-bottom pb-2 mb-4">Werkbank · debug.php Demo · Tag 4</h1>

<div class="alert alert-success">
    <strong>Öffne die Browser-Konsole!</strong><br><br>
    Drücke <strong>F12</strong> → Tab <strong>Konsole</strong> (Chrome/Edge)
    oder <strong>Console</strong> (Firefox).<br>
    Dort siehst du alle Debug-Ausgaben — die Seite selbst bleibt sauber.
</div>

<!-- ===========================================================
     TESTFORMULAR — GET, damit die Parameter in der URL
     sichtbar sind (Wiederholung get_demo.php)
     =========================================================== -->
<h2 class="h6 text-secondary mt-4 mb-3">Testformular (GET)</h2>
<form method="get" action="">
    <div class="mb-3">
        <label for="datum" class="form-label fw-bold">Datum</label>
        <input type="date" class="form-control" id="datum" name="datum"
               value="<?= htmlspecialchars($filter_datum ?? '') ?>">
    </div>

    <div class="mb-3">
        <label for="loch" class="form-label fw-bold">Lochanzahl</label>
        <select class="form-select" id="loch" name="loch">
            <option value="">-- alle --</option>
            <option value="9"  <?= $filter_loch === '9'  ? 'selected' : '' ?>>9 Löcher</option>
            <option value="18" <?= $filter_loch === '18' ? 'selected' : '' ?>>18 Löcher</option>
            <option value="99" <?= $filter_loch === '99' ? 'selected' : '' ?>>99 (ungültig → Fehler)</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">Absenden → Konsole prüfen</button>
    <?php if (!empty($_GET)): ?>
        <a href="debug_demo.php" class="ms-3 small text-secondary text-decoration-none">✕ Zurücksetzen</a>
    <?php endif; ?>
</form>

<!-- ===========================================================
     ERKLÄRUNG DER FUNKTIONEN
     =========================================================== -->
<h2 class="h6 text-secondary mt-5 mb-3">Die vier Funktionen</h2>

<div class="row row-cols-2 g-3">
    <div class="col">
        <div class="card h-100 p-3">
            <strong class="d-block font-monospace text-success mb-1">debug_log($wert, $label)</strong>
            Beliebiger Wert: String, Zahl, Boolean, Array, Objekt.
            Erscheint als <code>console.log()</code>.
        </div>
    </div>
    <div class="col">
        <div class="card h-100 p-3">
            <strong class="d-block font-monospace text-success mb-1">debug_table($array, $label)</strong>
            Array oder DB-Ergebnis als formatierte Tabelle.
            Erscheint als <code>console.table()</code>.
        </div>
    </div>
    <div class="col">
        <div class="card h-100 p-3">
            <strong class="d-block font-monospace text-success mb-1">debug_error($meldung, $kontext)</strong>
            Fehlermeldung rot hervorgehoben.
            Erscheint als <code>console.error()</code>.
        </div>
    </div>
    <div class="col">
        <div class="card h-100 p-3">
            <strong class="d-block font-monospace text-success mb-1">debug_trennlinie($titel)</strong>
            Grüne Trennlinie zwischen Abschnitten.
            Erscheint als <code>console.log()</code> mit Styling.
        </div>
    </div>
</div>

<!-- ===========================================================
     CODE-BEISPIELE
     =========================================================== -->
<h2 class="h6 text-secondary mt-5 mb-3">So sieht es im Code aus</h2>
<pre class="bg-dark text-light p-3 rounded small"><?php echo htmlspecialchars(
'<?php
// 1. Einbinden (einmalig pro Datei)
require_once __DIR__ . \'/tools/debug.php\';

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
<h2 class="h6 text-secondary mt-5 mb-3">Übernahme ins Projekt</h2>

<div class="alert alert-warning">
    <strong>Schritt 1</strong> — <code>debug.php</code> in den <code>tools/</code>-Ordner legen<br><br>
    <strong>Schritt 2</strong> — <code>DEBUG_MODE</code> in <code>config.php</code> eintragen:<br>
    <pre class="bg-dark text-light p-2 rounded small mt-2">define('DEBUG_MODE', true);  // Entwicklung
define('DEBUG_MODE', false); // Produktion</pre>
    <strong>Schritt 3</strong> — in jeder Projektseite einbinden (nach <code>config.php</code>):<br>
    <pre class="bg-dark text-light p-2 rounded small mt-2">require_once __DIR__ . '/config.php';
require_once __DIR__ . '/tools/debug.php';</pre>
    <strong>Wichtig:</strong> <code>DEBUG_MODE = false</code> setzen bevor die Seite live geht —
    sonst sehen alle Besucher eure Variablen in der Konsole. Kommt ausführlich auf Tag 8.
</div>

</div>
</body>
</html>
