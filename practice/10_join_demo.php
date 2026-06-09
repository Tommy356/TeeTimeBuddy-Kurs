<?php
/**
 * Werkbank Tag 7 — Aufgabe 10
 * Frage  : Für jeden Flight: wer ist dabei und in welcher Rolle? 
 * Konzept: CASE WHEN auf Tabellen-Vergleich · mehrere Zeilen pro Flight
 *
 * Aufgabe:
 *   → Ausgangstabelle: teilnahmen — von hier aus JOINs zu allen fünf Tabellen.
 *   → CASE WHEN a.ersteller_id = m.id — vergleicht zwei Tabellenspalten (kein Parameter).
 *   → Das Ergebnis hat mehrere Zeilen pro Flight — überlege, warum das in index.php ein Problem 
 *     wäre.
 *   → Filtere auf t.status = 'angemeldet' — sonst erscheinen auch abgesagte Teilnehmer
 *
 * Aufruf: http://localhost/teetimebuddy/practice/10_join_demo.php
 */

require_once '../init.php';
nurEingeloggt();

// ── Abfrage ───────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'SELECT a.id AS ankuendigung_id, m.vorname, m.nachname, a.datum,
     CASE WHEN a.ersteller_id = m.id THEN \'Ersteller\' ELSE \'Mitspieler\' END AS rolle
     FROM     teilnahmen t
        JOIN     ankuendigungen a ON a.id = t.ankuendigung_id
        JOIN     plaetze p ON p.id = a.platz_id
        JOIN     golfclubs g ON g.id = p.club_id
        JOIN     mitglieder m ON m.id = t.mitglied_id
        WHERE    t.status = \'angemeldet\'
        AND      a.datum >= CURDATE()
    ORDER BY a.id'
);
$stmt->execute([]);
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';
