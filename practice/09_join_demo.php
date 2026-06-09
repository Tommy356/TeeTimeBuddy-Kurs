<?php
/**
 * Werkbank Tag 7 — Aufgabe 9
 * Frage  : In welchen Flights ist Ryoko dabei — und in welcher Rolle?
 * Konzept: CASE WHEN · LEFT JOIN · WHERE mit OR · 
 *
 * Aufgabe:
 *   → Kombiniere Aufgaben 6 und 8: WHERE ersteller_id = :mid OR (mitglied_id = :mid AND status 
 *     = 'angemeldet'). 
 *   → Für die Rolle: CASE WHEN a.ersteller_id = :mid THEN 'Ersteller' ELSE 'Mitspieler' END AS 
 *     rolle. 
 *   → LEFT JOIN auf teilnahmen (nicht INNER JOIN) — sonst fallen Ankündigungen ohne 
 *     Teilnahme-Eintrag heraus.
 *   → PDO-Hinweis: :mid darf nicht doppelt vorkommen — verwende :mid, :mid2, :mid3, :mid4 mit 
 *     demselben Wert.
 *
 * Aufruf: http://localhost/teetimebuddy/practice/09_join_demo.php
 */

require_once '../init.php';
nurEingeloggt();

// ── Abfrage ───────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'SELECT   t.id AS teilnahme_id, a.id AS ankuendigung_id, m.vorname, m.nachname, a.datum, g.name AS club,
     CASE WHEN a.ersteller_id = :mid THEN \'Ersteller\' ELSE \'Mitspieler\' END AS rolle
     FROM     ankuendigungen a
     JOIN     plaetze p ON p.id = a.platz_id
     JOIN     golfclubs g ON g.id = p.club_id
     JOIN     mitglieder m ON m.id = a.ersteller_id
     LEFT JOIN teilnahmen t ON t.ankuendigung_id = a.id AND t.mitglied_id = :mid2 AND t.status = \'angemeldet\'
        WHERE    a.datum >= CURDATE()
        AND      (a.ersteller_id = :mid3 OR (t.mitglied_id = :mid4 AND t.status = \'angemeldet\'))
     '
);
$stmt->execute([':mid' => 3, ':mid2' => 3, ':mid3' => 3, ':mid4' => 3
]);
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';
