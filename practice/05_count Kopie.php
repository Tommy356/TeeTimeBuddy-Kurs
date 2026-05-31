<?php
// =============================================================================
// TeeTimeBuddy · Werkbank
// Datei   : practice/05_count.php
// Stufe   : 5 — COUNT-Unterabfrage + freie Plätze
//
// Neu gegenüber Stufe 4:
//   · Unterabfrage: COUNT(*) aus teilnahmen WHERE status = 'angemeldet'
//     → AS anzahl_teilnehmer
//   · Berechnung freier Plätze in PHP:
//     $frei = max_mitspieler - (anzahl_teilnehmer - 1)
//     Warum -1? Der Ersteller ist selbst in teilnahmen eingetragen.
//     max_mitspieler zählt nur die Mitspieler, nicht den Ersteller.
//
// Dies ist die vollständige Abfrage — bereit für die Übernahme in index.php.
//
//  Aufruf mit: localhost/teetimebuddy/practice/05_count.php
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
    . '       g.name AS clubname,'
    . '       CONCAT(g.name, \' – \', p.name) AS platz,'
    . '       m.vorname,'
    . '       m.nachname,'
    . '       (SELECT COUNT(*)'                             // NEU
    . '          FROM teilnahmen t'
    . '         WHERE t.ankuendigung_id = a.id'
    . '           AND t.status = \'angemeldet\') AS anzahl_teilnehmer'
    . ' FROM  ankuendigungen a'
    . ' JOIN  plaetze     p ON p.id = a.platz_id'
    . ' JOIN  golfclubs   g ON g.id = p.club_id'
    . ' JOIN  mitglieder  m ON m.id = a.ersteller_id'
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
    <title>Werkbank · Stufe 5</title>
    <style>
        body { font-family: monospace; padding: 20px; }
        h2   { color: #1F4E79; }
        pre  { background: #f0f0f0; padding: 15px; border-radius: 4px;
               font-size: 13px; overflow-x: auto; }
        .info  { color: #666; margin-bottom: 20px; }
        .neu   { color: #198754; font-weight: bold; }
        table  { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 6px 10px;
                 text-align: left; font-size: 13px; }
        th     { background: #1F4E79; color: white; }
        tr:nth-child(even) { background: #f0f0f0; }
        .voll  { color: #dc3545; font-weight: bold; }
        .ok    { color: #198754; }
    </style>
</head>
<body>

<h2>Stufe 5 — COUNT-Unterabfrage (vollständige Abfrage)</h2>
<p class="info">
    Neu: <span class="neu">anzahl_teilnehmer</span> und
    Berechnung freier Plätze ·
    <?= count($ankuendigungen) ?> Treffer
</p>

<!-- Rohdaten -->
<h3>Rohdaten (print_r)</h3>
<pre><?php print_r($ankuendigungen); ?></pre>

<!-- Übersichtstabelle -->
<h3>Auswertung — bereit für index.php</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Datum</th>
        <th>Platz</th>
        <th>Ankündiger</th>
        <th>Loch</th>
        <th>max_mitspieler</th>
        <th>angemeldet</th>
        <th>frei</th>
    </tr>
    <?php foreach ($ankuendigungen as $a):
        // Ersteller zählt als Teilnehmer — daher -1
        $frei = $a['max_mitspieler'] - ($a['anzahl_teilnehmer'] - 1);
    ?>
    <tr>
        <td><?= $a['id'] ?></td>
        <td><?= $a['datum'] ?></td>
        <td><?= htmlspecialchars($a['platz']) ?></td>
        <td><?= htmlspecialchars($a['vorname'] . ' ' . $a['nachname']) ?></td>
        <td><?= $a['loch_anzahl'] ?></td>
        <td><?= $a['max_mitspieler'] ?></td>
        <td><?= $a['anzahl_teilnehmer'] ?></td>
        <td class="<?= $frei <= 0 ? 'voll' : 'ok' ?>">
            <?= $frei <= 0 ? 'voll' : $frei ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<p class="info">
    <strong>Formel freie Plätze:</strong>
    <code>max_mitspieler - (anzahl_teilnehmer - 1)</code><br>
    Der Ersteller ist selbst in <code>teilnahmen</code> eingetragen —
    daher -1. max_mitspieler zählt nur die Mitspieler, nicht den Ersteller.
</p>

<p class="info" style="color: #198754; font-weight: bold;">
    ✓ Werkbank abgeschlossen — diese Abfrage ist bereit für die Übernahme in index.php.
</p>

</body>
</html>
