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
    'SELECT   a.id,
              a.datum,
              a.startzeit,
              a.max_mitspieler,

              (SELECT COUNT(*)
                FROM teilnahmen t
                WHERE t.ankuendigung_id = a.id AND t.status = \'angemeldet\') AS anzahl_teilnehmer,

              a.max_mitspieler - ( (SELECT COUNT(*)
                                    FROM teilnahmen t
                                    WHERE t.ankuendigung_id = a.id
                                    AND t.status = \'angemeldet\') - 1 ) AS freie_plaetze

     FROM     ankuendigungen a
     WHERE    a.datum >= CURDATE() AND a.status = \'offen\'
     HAVING   freie_plaetze > 0
     ORDER BY a.datum, a.startzeit'
);
$stmt->execute();
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';
