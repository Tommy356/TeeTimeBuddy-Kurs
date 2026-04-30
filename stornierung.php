<?php
// =============================================================
//  TeeTimeBuddy – Anmeldung stornieren
//  Datei   : stornierung.php
//  Zweck   : Setzt eine Teilnahme auf status='abgesagt' und
//            öffnet die Ankündigung ggf. wieder auf 'offen'.
//            Kein eigenes HTML – nur Logik und Weiterleitung.
// =============================================================

session_start();

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

nurEingeloggt();

$meineMitgliedId = eingeloggteMitgliedId();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$ankuendigungId = isset($_POST['ankuendigung_id'])
    ? (int) $_POST['ankuendigung_id']
    : 0;

if ($ankuendigungId <= 0) {
    $_SESSION['meldung'] = ['typ' => 'fehler', 'text' => 'Ungültige Anfrage.'];
    header('Location: index.php');
    exit;
}

// Teilnahme-Eintrag prüfen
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
$teilnahme = $stmt->fetch();

if (!$teilnahme) {
    $_SESSION['meldung'] = [
        'typ'  => 'fehler',
        'text' => 'Keine aktive Anmeldung für diese Runde gefunden.',
    ];
    header('Location: index.php');
    exit;
}

// -------------------------------------------------------------
//  Stornierung + Ankündigung ggf. wieder auf 'offen' setzen
//  Transaktion: beide Operationen zusammen oder gar nicht.
// -------------------------------------------------------------
try {
    $pdo->beginTransaction();

    // Teilnahme auf 'abgesagt' setzen
    $stmt = $pdo->prepare("
        UPDATE teilnahmen
        SET    status = 'abgesagt'
        WHERE  id     = :id
    ");
    $stmt->execute([':id' => $teilnahme['id']]);

    // Ankündigung wieder auf 'offen' setzen falls sie 'voll' war
    $stmt = $pdo->prepare("
        UPDATE ankuendigungen
        SET    status = 'offen'
        WHERE  id     = :id
        AND    status = 'voll'
    ");
    $stmt->execute([':id' => $ankuendigungId]);

    $pdo->commit();

    $_SESSION['meldung'] = [
        'typ'  => 'erfolg',
        'text' => 'Deine Anmeldung wurde storniert.',
    ];

} catch (PDOException $e) {
    $pdo->rollBack();
    error_log('Stornierung-Fehler: ' . $e->getMessage());
    $_SESSION['meldung'] = [
        'typ'  => 'fehler',
        'text' => 'Ein Fehler ist aufgetreten. Bitte erneut versuchen.',
    ];
}

header('Location: index.php');
exit;