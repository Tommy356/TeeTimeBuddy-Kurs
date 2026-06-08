<?php
/**
 * Werkbank Tag 6 — Stufe 1: INSERT in ankuendigungen
 * Alle Werte hardcodiert — Fokus auf das PDO-Muster für Schreiboperationen.
 *
 * Aufgabe:
 *   1. Führe die Datei im Browser aus.
 *   2. Prüfe in phpMyAdmin ob der Datensatz in ankuendigungen angelegt wurde.
 *   3. Führe die Datei mehrfach aus — rowCount() bleibt immer 1.
 * 
 *  Ausführen mit: http://localhost/teetimebuddy/practice/01_insert_demo.php
 */

require_once '../init.php';
nurEingeloggt(); // session_start() + $pdo verfügbar, $_SESSION['mitglied_id'] gesetzt

// ── INSERT vorbereiten ────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'INSERT INTO ankuendigungen
        (ersteller_id, platz_id, datum, startzeit, loch_anzahl, max_mitspieler, bemerkung)
     VALUES
        (:eid, :pid, :datum, :start, :loch, :max, :bem)'
);

// ── Werte hardcodiert ─────────────────────────────────────────────────────────
$stmt->execute([
    ':eid'   => $_SESSION['mitglied_id'], // eingeloggter User als Ersteller
    ':pid'   => 1,                        // Platz-ID 1 (Golfclub Hösel)
    ':datum' => '2026-07-15',
    ':start' => '10:00:00',
    ':loch'  => 18,
    ':max'   => 3,
    ':bem'   => 'Werkbank-Testeintrag (Stufe 1)',
]);

// ── Ergebnis ausgeben ─────────────────────────────────────────────────────────
$anzahl = $stmt->rowCount();
echo "<p>INSERT ausgeführt — betroffene Zeilen: <strong>{$anzahl}</strong></p>";
echo "<p>Prüfe phpMyAdmin: Tabelle <code>ankuendigungen</code></p>";
