<?php
// =============================================================================
// TeeTimeBuddy · Werkbank
// Datei   : practice/02_join_plaetze.php
// Stufe   : 2 — JOIN plaetze
//
// Neu gegenüber Stufe 1:
//   · JOIN plaetze p ON p.id = a.platz_id
//   · p.name AS platzname in der SELECT-Liste
//   · Aliase a. und p. vermeiden Mehrdeutigkeiten
//
// Was noch fehlt: Clubname, Ankündiger-Name, Teilnehmeranzahl
//
//  Aufruf mit: localhost/teetimebuddy/practice/02_join_plaetze.php
//
// =============================================================================

require_once 'db.php';

// ── Abfrage ───────────────────────────────────────────────────────────────────
// Wie funktioniert JOIN?
//
// FROM ankuendigungen a
//   → Haupttabelle ist ankuendigungen. 'a' ist ein Alias —
//     eine Abkürzung damit wir nicht immer den vollen Namen schreiben.
//
// JOIN plaetze p ON p.id = a.platz_id
//   → Zweite Tabelle plaetze, Alias 'p'.
//   → ON p.id = a.platz_id ist die Verknüpfungsbedingung:
//     Verbinde jede Zeile aus ankuendigungen mit der Zeile aus plaetze,
//     bei der die IDs übereinstimmen.
//   → Konkret: Ankündigung hat platz_id = 3
//              → JOIN sucht in plaetze die Zeile mit id = 3
//              → und hängt deren Daten ans Ergebnis
//
// p.name AS platzname
//   → p.name = die name-Spalte aus der plaetze-Tabelle.
//   → AS platzname gibt ihr einen eindeutigen Namen im Ergebnis —
//     'name' alleine wäre mehrdeutig wenn beide Tabellen eine haben.
//
// Das Ergebnis sieht so aus als wäre es eine einzige Tabelle:
//   id | datum      | startzeit | ... | platzname
//    1 | 2026-06-18 | 08:00:00  | ... | Nordplatz
//    2 | 2026-06-19 | 10:30:00  | ... | Ostplatz
//
$stmt = $pdo->prepare(
    'SELECT   a.id,'
    . '       a.datum,'
    . '       a.startzeit,'
    . '       a.loch_anzahl,'
    . '       a.max_mitspieler,'
    . '       a.bemerkung,'
    . '       a.status,'
    . '       p.name AS platzname'              // NEU: Spalte aus plaetze-Tabelle
    . ' FROM  ankuendigungen a'
    . ' JOIN  plaetze p ON p.id = a.platz_id'   // NEU: plaetze über platz_id verknüpfen
    . ' WHERE a.status != :status'
    . '   AND a.datum  >= CURDATE()'
    . ' ORDER BY a.datum ASC, a.startzeit ASC'
);
$stmt->execute([':status' => 'archiviert']);
$ankuendigungen = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Werkbank · Stufe 2</title>
    <style>
        body { font-family: monospace; padding: 20px; }
        h2   { color: #1F4E79; }
        pre  { background: #f0f0f0; padding: 15px; border-radius: 4px;
               font-size: 13px; overflow-x: auto; }
        .info  { color: #666; margin-bottom: 20px; }
        .neu   { color: #198754; font-weight: bold; }
    </style>
</head>
<body>

<h2>Stufe 2 — JOIN plaetze</h2>
<p class="info">
    Neu: <span class="neu">platzname</span> aus
    <code>plaetze</code>-Tabelle ·
    <?= count($ankuendigungen) ?> Treffer
</p>

<pre><?php print_r($ankuendigungen); ?></pre>

<p class="info">
    <strong>Was fehlt noch:</strong>
    Clubname (→ Stufe 3), Ankündiger (→ Stufe 4),
    Teilnehmeranzahl (→ Stufe 5)
</p>

</body>
</html>