<?php
/**
 * Werkbank Tag 7 — Aufgabe 2
 * Frage  : Wie viele Mitglieder hat Golfclub St. Leon-Rot?
 * Konzept: JOIN mitglieder → golfclubs, COUNT(), GROUP BY
 *
 * Aufgabe:
 *   
 *
 * Aufruf: http://localhost/teetimebuddy/practice/02_join_demo.php
 */

require_once '../init.php';
nurEingeloggt();

// ── Abfrage ───────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'SELECT   p.id,
              p.name
                            
     FROM     plaetze p
     INNER JOIN     golfclubs g 
     ON p.club_id = g.id
     WHERE    g.name = :club
     GROUP BY p.name'
);
$stmt->execute([':club' => 'Golfclub Hösel e.V.']);
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';
