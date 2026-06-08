<?php
// =============================================================================
// TeeTimeBuddy · Stornierung-Handler
// Datei   : stornierung.php
//
// Reiner POST-Handler — kein eigenes HTML-Layout.
// Nur für den Ersteller der Ankündigung: setzt status auf 'archiviert'.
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

// Ersteller-Prüfung
$stmt = $pdo->prepare('SELECT ersteller_id FROM ankuendigungen WHERE id = :id');
$stmt->execute([':id' => $ankuendigung_id]);
$angebot = $stmt->fetch();

if (!$angebot) {
    $_SESSION['meldung']     = 'Diese Ankündigung wurde nicht gefunden.';
    $_SESSION['meldung_typ'] = 'danger';
    header('Location: ' . $herkunft);
    exit;
}

if ((int)$angebot['ersteller_id'] !== (int)$_SESSION['mitglied_id']) {
    $_SESSION['meldung']     = 'Du hast keine Berechtigung, diese Ankündigung zu stornieren.';
    $_SESSION['meldung_typ'] = 'danger';
    header('Location: ' . $herkunft);
    exit;
}

$stmt = $pdo->prepare(
    'UPDATE ankuendigungen SET status = \'archiviert\' WHERE id = :id AND ersteller_id = :mid'
);
$stmt->execute([
    ':id'  => $ankuendigung_id,
    ':mid' => $_SESSION['mitglied_id'],
]);

$_SESSION['meldung']     = 'Ankündigung wurde storniert.';
$_SESSION['meldung_typ'] = 'success';
header('Location: ' . BASE_URL . '/angebote.php');
exit;
