<?php
/**
 * Werkbank Tag 7 — Aufgabe 7
 * Frage  : Wer spielt alles in einem bestimmten Flight mit?
 * Konzept: JOIN teilnahmen → mitglieder · WHERE auf ankuendigung_id · Grundlage für 
 * angebote_detail.php
 *
 * Aufgabe:
 *   → Einfachste Abfrage des Tages — nur zwei Tabellen. 
 * → Ausgangspunkt: teilnahmen; JOIN mitglieder über mitglied_id. 
 * → Filtere auf eine konkrete ankuendigung_id und t.status = 'angemeldet'. 
 * → Diese Abfrage wird direkt in angebote_detail.php übernommen (UE 4).
 *
 * Aufruf: http://localhost/teetimebuddy/practice/07_join_demo.php
 */

require_once '../init.php';
nurEingeloggt();

// ── Abfrage ───────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'SELECT   m.vorname, m.nachname
     FROM     teilnahmen t
     JOIN     mitglieder m ON m.id = t.mitglied_id
     WHERE    t.ankuendigung_id = :ankuendigung_id
     AND      t.status = \'angemeldet\''
     
);
$stmt->execute([':ankuendigung_id' => 22]);
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';
