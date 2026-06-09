<?php
/**
 * Werkbank Tag 7 — Aufgabe 6
 * Frage  : In welchen Flights spielt Ryoko mit — zukünftige, alle angemeldeten?
 * Konzept: JOIN über 5 Tabellen · WHERE auf Name + Status + Datum 
 * 
 * Aufgabe:
 *   → Ausgangstabelle ist teilnahmen — dort steht wer an welchem Flight teilnimmt. 
 * → Von teilnahmen aus brauchst du JOINs zu: ankuendigungen, plaetze, golfclubs und 
 * mitglieder. 
 * → Filtere WHERE auf Vor- und Nachname, t.status = 'angemeldet' und a.datum >= CURDATE(). 
 * → Entferne die Datum-Bedingung testweise — wie viele Flights findet Ryoko insgesamt? 
 *
 * Aufruf: http://localhost/teetimebuddy/practice/06_join_demo.php
 */

require_once '../init.php';
nurEingeloggt();

// ── Abfrage ───────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'SELECT   COUNT(t.id) AS anzahl_flights
     FROM     teilnahmen t
     JOIN     ankuendigungen a ON a.id = t.ankuendigung_id
     JOIN     plaetze p ON p.id = a.platz_id
     JOIN     golfclubs g ON g.id = p.club_id
        JOIN     mitglieder m ON m.id = t.mitglied_id
        WHERE    m.vorname = :vorname
     AND      t.status = \'angemeldet\'
     AND      a.datum >= CURDATE()
     '
);
$stmt->execute([':vorname' => 'Ryoko']);
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';
