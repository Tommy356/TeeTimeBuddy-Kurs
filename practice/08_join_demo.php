<?php
/**
 * Werkbank Tag 7 — Aufgabe 8
 * Frage  : Bei welchen Flights ist Ryoko dabei, aber nicht Ersteller?
 * Konzept: Vergleich t.mitglied_id != a.ersteller_id · Unterschied Ersteller vs. Mitspieler
 *
 * Aufgabe:
 *   → Grundlage ist Aufgabe 6 — selbe Tabellenstruktur, eine zusätzliche WHERE-Bedingung.
 *   → Der Ersteller einer Ankündigung ist in ankuendigungen.ersteller_id gespeichert.
 *   → Ein Mitspieler ist jemand, dessen mitglied_id in teilnahmen steht, aber NICHT gleich 
 *     ersteller_id ist.
 *   → Drehe die Bedingung um (= statt !=) — was passiert dann?
 *
 * Aufruf: http://localhost/teetimebuddy/practice/08_join_demo.php
 */

require_once '../init.php';
nurEingeloggt();

// ── Abfrage ───────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'SELECT   t.id AS teilnahme_id, a.id AS ankuendigung_id, m.vorname, m.nachname, a.datum, g.name AS club
     FROM     teilnahmen t
     JOIN     ankuendigungen a ON a.id = t.ankuendigung_id
     JOIN     plaetze p ON p.id = a.platz_id
     JOIN     golfclubs g ON g.id = p.club_id
     JOIN     mitglieder m ON m.id = t.mitglied_id
        WHERE     m.vorname = :vorname 
        AND       t.mitglied_id != a.ersteller_id
     AND      t.status = \'angemeldet\'
     AND      a.datum >= CURDATE()
     '
);
$stmt->execute([':vorname' => 'Ryoko']);
$ergebnis = $stmt->fetchAll();

// ── Ausgabe ───────────────────────────────────────────────────────────────────
echo '<pre>';
print_r($ergebnis);
echo '</pre>';
