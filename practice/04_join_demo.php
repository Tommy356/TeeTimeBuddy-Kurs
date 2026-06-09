<?php
/**
 * Werkbank Tag 7 — Aufgabe 1
 * Frage  : Wie viele Mitglieder hat Golfclub St. Leon-Rot?
 * Konzept: JOIN mitglieder → golfclubs, COUNT(), GROUP BY
 *
 * Aufgabe:
 *   1. Führe die Datei im Browser aus.
 *   2. Wie viele Mitglieder werden angezeigt?
 *   3. Ändere den Club-Namen — was passiert bei einem unbekannten Club?
 *
 * Aufruf: http://localhost/teetimebuddy/practice/04_join_demo.php
 */

require_once '../init.php';
nurEingeloggt();

// ── Abfrage ───────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'SELECT   g.name AS club,
              COUNT(a.id) AS anzahl_flights
     FROM     ankuendigungen a
     JOIN     plaetze p ON p.id = a.platz_id
     JOIN     golfclubs g ON g.id = p.club_id
     WHERE    a.status = \'offen\'
     GROUP BY g.id, g.name
     ORDER BY g.name'
);
$stmt->execute();
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';
