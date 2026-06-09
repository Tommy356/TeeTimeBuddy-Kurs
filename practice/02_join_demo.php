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
 * Aufruf: http://localhost/teetimebuddy/practice/01_join_demo.php
 */

require_once '../init.php';
nurEingeloggt();

// ── Abfrage ───────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'SELECT   p.name AS platz
     FROM     plaetze p
     JOIN     golfclubs g ON g.id = p.club_id
     WHERE    g.name = :club
     ORDER BY p.name'
);
$stmt->execute([':club' => 'Golfclub Hösel e.V.']);
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';
