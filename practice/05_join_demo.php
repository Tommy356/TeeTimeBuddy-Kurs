<?php
/**
 * Werkbank Tag 7 — Aufgabe 5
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
    'SELECT   a.id AS ankuendigung_id,
              a.max_mitspieler - (SELECT COUNT(*) FROM
              teilnahmen WHERE ankuendigung_id = a.id AND status = \'angemeldet\') -1 AS freie_plaetze
     FROM     ankuendigungen a
     JOIN     plaetze p ON p.id = a.platz_id
     WHERE    a.status = \'offen\' AND a.datum >= CURDATE()
     GROUP BY a.id
     Having   freie_plaetze > 0'
);
$stmt->execute();
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';
