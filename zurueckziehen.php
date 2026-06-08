<?php
// =============================================================================
// TeeTimeBuddy · Zurückziehen-Handler
// Datei   : zurueckziehen.php
//
// Reiner POST-Handler — kein eigenes HTML-Layout.
// Für Mitspieler (nicht Ersteller): setzt eigene Teilnahme auf 'abgesagt'.
// War die Ankündigung 'voll', wird sie bei nun freiem Platz auf 'offen' zurückgesetzt.
// =============================================================================
require_once 'init.php';
nurEingeloggt();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/angebote.php');
    exit;
}

$ankuendigung_id = (int)($_POST['ankuendigung_id'] ?? 0);
if ($ankuendigung_id === 0) {
    header('Location: ' . BASE_URL . '/angebote.php');
    exit;
}

$herkunft = $_POST['herkunft'] ?? BASE_URL . '/angebote.php';

// Aktuellen Status der Ankündigung und max_mitspieler merken (für Rücksetz-Logik)
$stmt = $pdo->prepare('SELECT status, max_mitspieler FROM ankuendigungen WHERE id = :id');
$stmt->execute([':id' => $ankuendigung_id]);
$angebot = $stmt->fetch();

if (!$angebot) {
    $_SESSION['meldung']     = 'Diese Ankündigung wurde nicht gefunden.';
    $_SESSION['meldung_typ'] = 'danger';
    header('Location: ' . $herkunft);
    exit;
}

// Teilnahme auf 'abgesagt' setzen
$stmt = $pdo->prepare(
    'UPDATE teilnahmen SET status = \'abgesagt\'
      WHERE ankuendigung_id = :aid AND mitglied_id = :mid'
);
$stmt->execute([
    ':aid' => $ankuendigung_id,
    ':mid' => $_SESSION['mitglied_id'],
]);

if ($stmt->rowCount() === 0) {
    $_SESSION['meldung']     = 'Du warst für diese Ankündigung nicht angemeldet.';
    $_SESSION['meldung_typ'] = 'warning';
    header('Location: ' . $herkunft);
    exit;
}

// War die Ankündigung 'voll'? Neuen COUNT prüfen und ggf. auf 'offen' zurücksetzen.
if ($angebot['status'] === 'voll') {
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM teilnahmen
          WHERE ankuendigung_id = :id AND status = \'angemeldet\''
    );
    $stmt->execute([':id' => $ankuendigung_id]);
    $anzahl = (int)$stmt->fetchColumn();

    if ($anzahl < $angebot['max_mitspieler']) {
        $pdo->prepare('UPDATE ankuendigungen SET status = \'offen\' WHERE id = :id')
            ->execute([':id' => $ankuendigung_id]);
    }
}

$_SESSION['meldung']     = 'Deine Teilnahme wurde zurückgezogen.';
$_SESSION['meldung_typ'] = 'success';
header('Location: ' . $herkunft);
exit;
