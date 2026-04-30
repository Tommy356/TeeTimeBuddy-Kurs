<?php
// =============================================================
//  TeeTimeBuddy – Teilnahme anmelden
//  Datei   : teilnahme.php
//  Zweck   : Verarbeitet den "Ich spiele mit"-Button.
//            Kein eigenes HTML – nur Logik und Weiterleitung.
//            Schützt gegen Doppeleinträge, volle Flights und
//            ungültige Ankündigungs-IDs.
//
//  Lernziele (Kursplan):
//    Tag 5  – Seitenschutz, Session auslesen
//    Tag 7  – INSERT, SELECT, Transaktion
//    Tag 8  – Prepared Statements, Eingabevalidierung
// =============================================================

session_start();

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Nur für eingeloggte Mitglieder
nurEingeloggt();

$meineMitgliedId = eingeloggteMitgliedId();

// -------------------------------------------------------------
//  Nur POST erlaubt – kein direkter Aufruf über Browser-URL
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// -------------------------------------------------------------
//  Eingabe validieren
// -------------------------------------------------------------
$ankuendigungId = isset($_POST['ankuendigung_id'])
    ? (int) $_POST['ankuendigung_id']
    : 0;

if ($ankuendigungId <= 0) {
    $_SESSION['meldung'] = [
        'typ'  => 'fehler',
        'text' => 'Ungültige Anfrage.',
    ];
    header('Location: index.php');
    exit;
}

// -------------------------------------------------------------
//  Ankündigung laden und prüfen
//  Wir lesen gleichzeitig:
//    - Gibt es die Ankündigung überhaupt?
//    - Ist sie noch offen?
//    - Wie viele Mitspieler sind schon angemeldet?
//    - Ist der Eingeloggte der Ersteller?
// -------------------------------------------------------------
$stmt = $pdo->prepare("
    SELECT
        a.id,
        a.ersteller_id,
        a.max_mitspieler,
        a.status,
        COUNT(t.id) AS angemeldete
    FROM  ankuendigungen a
    LEFT  JOIN teilnahmen t
          ON  t.ankuendigung_id = a.id
          AND t.status = 'angemeldet'
    WHERE a.id = :id
    GROUP BY a.id
");
$stmt->execute([':id' => $ankuendigungId]);
$ankuendigung = $stmt->fetch();

// Ankündigung existiert nicht
if (!$ankuendigung) {
    $_SESSION['meldung'] = [
        'typ'  => 'fehler',
        'text' => 'Diese Ankündigung existiert nicht.',
    ];
    header('Location: index.php');
    exit;
}

// Ersteller kann sich nicht selbst anmelden
if ((int) $ankuendigung['ersteller_id'] === $meineMitgliedId) {
    $_SESSION['meldung'] = [
        'typ'  => 'fehler',
        'text' => 'Du kannst dich nicht für deine eigene Ankündigung anmelden.',
    ];
    header('Location: index.php');
    exit;
}

// Ankündigung nicht mehr offen
if ($ankuendigung['status'] !== 'offen') {
    $_SESSION['meldung'] = [
        'typ'  => 'fehler',
        'text' => 'Diese Spielrunde ist bereits voll oder nicht mehr aktiv.',
    ];
    header('Location: index.php');
    exit;
}

// Flight bereits voll
$freie = countFreiePlaetze(
    (int) $ankuendigung['max_mitspieler'],
    (int) $ankuendigung['angemeldete']
);

if ($freie <= 0) {
    $_SESSION['meldung'] = [
        'typ'  => 'fehler',
        'text' => 'Dieser Flight ist leider bereits voll.',
    ];
    header('Location: index.php');
    exit;
}

// -------------------------------------------------------------
//  Bereits angemeldet? (Doppeleintrag verhindern)
//  Der UNIQUE-Constraint in der DB würde das ebenfalls
//  abfangen – wir prüfen hier trotzdem vorab für eine
//  benutzerfreundliche Fehlermeldung (Defense in Depth).
// -------------------------------------------------------------
$stmt = $pdo->prepare("
    SELECT id FROM teilnahmen
    WHERE  ankuendigung_id = :ankuendigung_id
    AND    mitglied_id     = :mitglied_id
    AND    status          = 'angemeldet'
    LIMIT  1
");
$stmt->execute([
    ':ankuendigung_id' => $ankuendigungId,
    ':mitglied_id'     => $meineMitgliedId,
]);

if ($stmt->fetch()) {
    $_SESSION['meldung'] = [
        'typ'  => 'fehler',
        'text' => 'Du bist für diese Runde bereits angemeldet.',
    ];
    header('Location: index.php');
    exit;
}

// -------------------------------------------------------------
//  Teilnahme eintragen + ggf. Flight auf "voll" setzen
//  Transaktion: beide Operationen zusammen oder gar nicht.
//
//  Warum Transaktion?
//  → Ohne Transaktion könnte der Flight als "offen" in der DB
//    stehen, obwohl er voll ist – wenn zwischen INSERT und
//    UPDATE ein Fehler auftritt.
// -------------------------------------------------------------
try {
    $pdo->beginTransaction();

    // Teilnahme eintragen — falls ein stornierter Eintrag existiert,
    // wird er reaktiviert (ON DUPLICATE KEY UPDATE).
    // Das respektiert den UNIQUE-Constraint auf (ankuendigung_id, mitglied_id).
    $stmt = $pdo->prepare("
        INSERT INTO teilnahmen (ankuendigung_id, mitglied_id, status)
        VALUES (:ankuendigung_id, :mitglied_id, 'angemeldet')
        ON DUPLICATE KEY UPDATE
            status        = 'angemeldet',
            angemeldet_am = CURRENT_TIMESTAMP
    ");
    $stmt->execute([
        ':ankuendigung_id' => $ankuendigungId,
        ':mitglied_id'     => $meineMitgliedId,
    ]);

    // War das der letzte freie Platz? → Status auf "voll" setzen
    if ($freie === 1) {
        $stmt = $pdo->prepare("
            UPDATE ankuendigungen
            SET    status = 'voll'
            WHERE  id     = :id
        ");
        $stmt->execute([':id' => $ankuendigungId]);
    }

    $pdo->commit();

    $_SESSION['meldung'] = [
        'typ'  => 'erfolg',
        'text' => 'Du bist jetzt für diese Spielrunde angemeldet. Viel Spaß! ⛳',
    ];

} catch (PDOException $e) {
    $pdo->rollBack();
    error_log('Teilnahme-Fehler: ' . $e->getMessage());

    $_SESSION['meldung'] = [
        'typ'  => 'fehler',
        'text' => 'Ein Fehler ist aufgetreten. Bitte erneut versuchen.',
    ];
}

header('Location: index.php');
exit;