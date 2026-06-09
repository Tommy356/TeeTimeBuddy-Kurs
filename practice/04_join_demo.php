<?php
/**
 * Werkbank Tag 7 — Aufgabe 4
 * 
 *
 * Aufruf: http://localhost/teetimebuddy/practice/04_join_demo.php
 */

require_once '../init.php';
nurEingeloggt();

// ── Abfrage ───────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'SELECT   g.name AS club,
              COUNT(m.id) AS anzahl_mitglieder
     FROM     mitglieder m
     JOIN     golfclubs g ON g.id = m.club_id
     WHERE    g.name = :club
     GROUP BY g.id, g.name'
);
$stmt->execute([':club' => 'Golf Club St. Leon-Rot']);
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';