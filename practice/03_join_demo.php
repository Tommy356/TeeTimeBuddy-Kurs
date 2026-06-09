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
    'SELECT   m.vorname,
              m.nachname,
              COUNT(a.id) AS anzahl_ankuendigungen
     FROM     mitglieder m
     JOIN     ankuendigungen a
                ON a.ersteller_id = m.id
     GROUP BY m.id, m.vorname, m.nachname
     ORDER BY anzahl_ankuendigungen DESC
     LIMIT 1'
);
$stmt->execute();
$ergebnis = $stmt->fetch();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';
