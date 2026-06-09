<?php
/**
 * Werkbank Tag 7 — Aufgabe 3
 * → Ausgangstabelle: ankuendigungen — jede Zeile hat eine ersteller_id. 
 * → JOIN mitglieder über ersteller_id → mitglieder.id um den Namen zu bekommen. 
 * → GROUP BY mitglied_id, dann ORDER BY COUNT() DESC. 
 * → LIMIT 1 gibt nur den ersten Treffer zurück — ändere auf 3 für die Top 3. 
 *
 * 
 * Aufruf: http://localhost/teetimebuddy/practice/03_join_demo.php
 */

require_once '../init.php';
nurEingeloggt();

// ── Abfrage ───────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'SELECT   m.vorname, m.nachname, COUNT(a.id) AS anzahl_ankuendigungen,g.name AS club
     FROM     ankuendigungen a
     INNER JOIN    mitglieder m ON m.id = a.ersteller_id
     JOIN     golfclubs g ON g.id = m.club_id
     GROUP BY m.id
     ORDER BY COUNT(a.id) DESC
     LIMIT 1'
);
$stmt->execute([]);
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';
