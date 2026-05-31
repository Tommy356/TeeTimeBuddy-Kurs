<?php
// =============================================================================
// TeeTimeBuddy · Werkbank
// Datei   : practice/03_join_golfclubs.php
// Stufe   : 3 — JOIN golfclubs + CONCAT
//
// Neu gegenüber Stufe 2:
//   · JOIN golfclubs g ON g.id = p.club_id
//   · g.name AS clubname
//   · CONCAT(g.name, ' – ', p.name) AS platz
//     → Alias 'platz' ist bewusst gleich wie im alten hardcodierten Array
//     → Die foreach-Schleife in index.php muss nicht angepasst werden
//
// Was noch fehlt: Ankündiger-Name, Teilnehmeranzahl
//
//  Aufruf mit: localhost/teetimebuddy/practice/03_join_golfclubs.php
//
// =============================================================================

require_once 'db.php';

// ── Abfrage ───────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'SELECT   a.id,'
    . '       a.datum,'
    . '       a.startzeit,'
    . '       a.loch_anzahl,'
    . '       a.max_mitspieler,'
    . '       a.bemerkung,'
    . '       a.status,'
    . '       p.name AS platzname,'
    . '       g.name AS clubname,'                          // NEU: Clubname aus golfclubs
    . '       CONCAT(g.name, \' – \', p.name) AS platz'   // NEU: zusammengesetzter Platzname
    // CONCAT(g.name, ' – ', p.name) AS platz:
    //   → CONCAT() ist eine SQL-Funktion die Strings zusammensetzt —
    //     wie der Punkt-Operator in PHP, nur in SQL.
    //   → Ergebnis: 'Golfclub Hösel e.V. – Nordplatz'
    //   → Alias 'platz' ist bewusst identisch mit dem Feldnamen im alten
    //     hardcodierten Array ($a['platz']) — so muss die foreach-Schleife
    //     in index.php nicht angepasst werden.
    //
    // JOIN golfclubs g ON g.id = p.club_id
    //   → Dritter JOIN: golfclubs über die plaetze-Tabelle verknüpft.
    //   → Wir kommen also nicht direkt von ankuendigungen zu golfclubs,
    //     sondern über den Zwischenschritt plaetze:
    //     ankuendigungen → plaetze → golfclubs
    //   → g.id = p.club_id: jeder Platz gehört zu einem Club.
    . ' FROM  ankuendigungen a'
    . ' JOIN  plaetze   p ON p.id = a.platz_id'
    . ' JOIN  golfclubs g ON g.id = p.club_id'             // NEU: über plaetze mit golfclubs verknüpft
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
    <title>Werkbank · Stufe 3</title>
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

<h2>Stufe 3 — JOIN golfclubs + CONCAT</h2>
<p class="info">
    Neu: <span class="neu">clubname</span> und
    <span class="neu">platz</span> (zusammengesetzt via CONCAT) ·
    <?= count($ankuendigungen) ?> Treffer
</p>

<pre><?php print_r($ankuendigungen); ?></pre>

<?php if (!empty($ankuendigungen)): ?>
<p class="info">
    <strong>Beispiel platz:</strong>
    "<?= htmlspecialchars($ankuendigungen[0]['platz']) ?>"
    — identisch mit dem alten hardcodierten Array-Feld.
</p>
<?php endif; ?>

<p class="info">
    <strong>Was fehlt noch:</strong>
    Ankündiger (→ Stufe 4), Teilnehmeranzahl (→ Stufe 5)
</p>

</body>
</html>
