<?php
/**
 * Werkbank Tag 7 — Aufgabe 4
 *  Wie viele offene Flights gibt es pro Club?
 *
 * → Die Verbindung Club → Ankündigung geht über zwei Schritte: ankuendigungen → plaetze → 
 *   golfclubs. 
 * → Filtere mit WHERE auf status = 'offen' bevor du zählst. 
 * → GROUP BY golfclubs.id liefert eine Zeile pro Club. 
 * → Entferne die WHERE-Bedingung testweise — was ändert sich an den Zahlen?
 * 
 * Aufruf: http://localhost/teetimebuddy/practice/04_join_demo.php
 */

require_once '../init.php';
nurEingeloggt();

// ── Abfrage ───────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'SELECT   COUNT(a.id) AS offene_flights, g.name AS club
     FROM     ankuendigungen a
     JOIN     mitglieder m ON m.id = a.ersteller_id
     INNER JOIN    golfclubs g ON g.id = m.club_id
     WHERE    status = \'offen\'
     GROUP BY g.id, g.name'
);
$stmt->execute([]);
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';