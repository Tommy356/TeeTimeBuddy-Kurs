<?php
// =============================================================================
// TeeTimeBuddy · Werkbank
// Datei   : practice/04_join_mitglieder.php
// Stufe   : 4 — JOIN mitglieder (Ankündiger-Name)
//
// Neu gegenüber Stufe 3:
//   · JOIN mitglieder m ON m.id = a.ersteller_id
//   · m.vorname, m.nachname
//   · Hinweis: a.ersteller_id — nicht mitglied_id!
//     Der Alias 'ersteller_id' macht den Zweck eindeutig.
//
// Was noch fehlt: Teilnehmeranzahl (→ Stufe 5)
//
//  Aufruf mit: localhost/teetimebuddy/practice/04_join_mitglieder.php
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
    . '       m.vorname,'                                    // NEU: Vorname des Erstellers
    . '       m.nachname'                                    // NEU: Nachname des Erstellers
    // m.vorname und m.nachname:
    //   → Kommen aus der mitglieder-Tabelle (Alias 'm').
    //   → Im alten hardcodierten Array war das ein fertiger String: $a['spieler'].
    //   → Jetzt kommen zwei separate Felder — in der foreach-Schleife
    //     zusammensetzen: $a['vorname'] . ' ' . $a['nachname']
    //
    // JOIN mitglieder m ON m.id = a.ersteller_id
    //   → Diesmal direkt von ankuendigungen zu mitglieder —
    //     kein Zwischenschritt wie bei golfclubs.
    //   → a.ersteller_id verweist auf die id des Mitglieds, das die
    //     Ankündigung erstellt hat.
    //   → Warum ersteller_id und nicht mitglied_id?
    //     Weil 'ersteller' klar macht wer gemeint ist — in teilnahmen
    //     gibt es auch eine mitglied_id, die aber etwas anderes bedeutet.
    //
    // Die vollständige Verknüpfungskette bis hierher:
    //   ankuendigungen → plaetze → golfclubs  (Platz und Club)
    //   ankuendigungen → mitglieder            (Ersteller)
    . ' FROM  ankuendigungen a'
    . ' JOIN  plaetze     p ON p.id = a.platz_id'
    . ' JOIN  golfclubs   g ON g.id = p.club_id'
    . ' JOIN  mitglieder  m ON m.id = a.ersteller_id'       // NEU: Ersteller über ersteller_id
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
    <title>Werkbank · Stufe 4</title>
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

<h2>Stufe 4 — JOIN mitglieder</h2>
<p class="info">
    Neu: <span class="neu">vorname</span> und
    <span class="neu">nachname</span> des Ankündigers ·
    <?= count($ankuendigungen) ?> Treffer
</p>

<pre><?php print_r($ankuendigungen); ?></pre>

<?php if (!empty($ankuendigungen)): ?>
<p class="info">
    <strong>Beispiel Ankündiger:</strong>
    "<?= htmlspecialchars($ankuendigungen[0]['vorname'] . ' ' . $ankuendigungen[0]['nachname']) ?>"
    — in der foreach-Schleife zusammensetzen:
    <code>$a['vorname'] . ' ' . $a['nachname']</code>
</p>
<?php endif; ?>

<p class="info">
    <strong>Was fehlt noch:</strong>
    Teilnehmeranzahl und freie Plätze (→ Stufe 5)
</p>

</body>
</html>
