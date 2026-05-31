<?php
// =============================================================================
// TeeTimeBuddy · Werkbank
// Datei   : practice/01_select.php
// Stufe   : 1 — Minimalabfrage
//
// Neu gegenüber Stufe 0:
//   · prepare() / execute() / fetchAll() — der PDO-Grundworkflow
//   · Nur Felder aus ankuendigungen (kein JOIN noch)
//   · WHERE: kein 'archiviert', nur zukünftige Termine
//   · ORDER BY datum ASC, startzeit ASC
//   · Ausgabe mit print_r() — Rohstruktur sichtbar machen
//
// Was noch fehlt: Platzname, Clubname, Ankündiger-Name, Teilnehmeranzahl
//
//  Aufruf mit: localhost/teetimebuddy/practice/01_select.php
//
// =============================================================================

require_once 'db.php';

// ── Abfrage ───────────────────────────────────────────────────────────────────
// :status ist ein Platzhalter — kein fester Wert im SQL-String.
// PDO ersetzt ihn erst in execute() durch den echten Wert 'archiviert'.
// Das ergibt letztendlich: WHERE a.status != 'archiviert'
//
// Warum Platzhalter statt direkt ' != \'archiviert\'' im String?
//   · Schutz vor SQL-Injection: der Wert wird niemals als SQL interpretiert
//   · Gute Gewohnheit: funktioniert für variable Werte (z.B. $_GET) genauso
//   · Ab Stufe 2 werden weitere Platzhalter dazukommen (:datum_von, :loch, …)

$stmt = $pdo->prepare(
    'SELECT   a.id,'
    . '       a.datum,'
    . '       a.startzeit,'
    . '       a.loch_anzahl,'
    . '       a.max_mitspieler,'
    . '       a.bemerkung,'
    . '       a.status'
    . ' FROM  ankuendigungen a'
    . ' WHERE a.status != :status'      // :status → wird in execute() ersetzt
    . '   AND a.datum  >= CURDATE()'
    . ' ORDER BY a.datum ASC, a.startzeit ASC'
);
$stmt->execute([':status' => 'archiviert']);  // :status = 'archiviert'
$ankuendigungen = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Werkbank · Stufe 1</title>
    <style>
        body { font-family: monospace; padding: 20px; }
        h2   { color: #1F4E79; }
        pre  { background: #f0f0f0; padding: 15px; border-radius: 4px;
               font-size: 13px; overflow-x: auto; }
        .info { color: #666; margin-bottom: 20px; }
    </style>
</head>
<body>

<h2>Stufe 1 — Minimalabfrage</h2>
<p class="info">
    Abfrage: <code>ankuendigungen</code> · kein JOIN ·
    <?= count($ankuendigungen) ?> Treffer
</p>

<pre><?php print_r($ankuendigungen); ?></pre>

<p class="info">
    <strong>Was fehlt noch:</strong>
    Platzname (→ Stufe 2), Clubname (→ Stufe 3),
    Ankündiger (→ Stufe 4), Teilnehmeranzahl (→ Stufe 5)
</p>

</body>
</html>