<?php
/**
 * Werkbank Tag 7 — Aufgabe 5
 * 
 * Welche Ankündigungen haben noch freie Plätze? 
 * → Freie Plätze = max_mitspieler − (anzahl_teilnehmer − 1). Die −1 ist nötig, weil der Ersteller 
 * selbst in teilnahmen eingetragen ist. 
 * → Die Anzahl Teilnehmer berechnest du mit einer Unterabfrage: (SELECT COUNT(*) FROM 
 * teilnahmen WHERE ankuendigung_id = a.id AND status = 'angemeldet'). 
 * → HAVING filtert auf das berechnete Feld freie_plaetze > 0 — WHERE kann hier nicht 
 * verwendet werden. 
 * → Schränke auf aktuelle Ankündigungen ein: a.datum >= CURDATE() und a.status = 'offen'.
 * 
 * Aufruf: http://localhost/teetimebuddy/practice/05_join_demo.php
 */

require_once '../init.php';
nurEingeloggt();

// ── Abfrage ───────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'SELECT   a.id,
              a.datum,
              a.startzeit,
              a.max_mitspieler,
              (     
                 a.max_mitspieler - 
                     (
                     (SELECT COUNT(*)
                     FROM teilnahmen
                     WHERE ankuendigung_id = a.id 
                     AND status = \'angemeldet\'
                     ) -1
                     )) AS freie_plaetze
     FROM     ankuendigungen a
     WHERE    a.status = \'offen\' 
     AND      a.datum >= CURDATE()
     HAVING   freie_plaetze > 0
     '
);
$stmt->execute([]);
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';
