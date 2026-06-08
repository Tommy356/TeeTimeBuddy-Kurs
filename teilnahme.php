<?php
// =============================================================================
// TeeTimeBuddy · Teilnahme-Handler
// Datei   : teilnahme.php
//
// Reiner POST-Handler — kein eigenes HTML-Layout.
// Verarbeitet die Anmeldung eines Mitglieds zu einer Ankündigung und leitet
// danach per Flash-Redirect zur Herkunftsseite zurück.
// =============================================================================
require_once 'init.php';
nurEingeloggt();

// Nur POST akzeptieren — direkter Aufruf via GET ist nicht vorgesehen
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/angebote.php');
    exit;
}

$ankuendigung_id = (int)($_POST['ankuendigung_id'] ?? 0);
if ($ankuendigung_id === 0) {
    header('Location: ' . BASE_URL . '/angebote.php');
    exit;
}

// Herkunft für Rücksprung merken — kommt als Hidden-Field aus dem Formular
$herkunft = $_POST['herkunft'] ?? BASE_URL . '/angebote.php';

// ── Vorbedingungen prüfen ─────────────────────────────────────────────────────
// Eine einzige Abfrage liefert Status, max_mitspieler und aktuellen COUNT —
// so wird sichergestellt, dass alle Bedingungen auf demselben DB-Stand basieren.
$stmt = $pdo->prepare(
    'SELECT a.status,
            a.max_mitspieler,
            (SELECT COUNT(*)
               FROM teilnahmen t
              WHERE t.ankuendigung_id = :id
                AND t.status = \'angemeldet\') AS anzahl
       FROM ankuendigungen a
      WHERE a.id = :id'
);
$stmt->execute([':id' => $ankuendigung_id]);
$angebot = $stmt->fetch();

if (!$angebot) {
    $_SESSION['meldung']     = 'Diese Ankündigung wurde nicht gefunden.';
    $_SESSION['meldung_typ'] = 'danger';
    header('Location: ' . $herkunft);
    exit;
}

if ($angebot['status'] !== 'offen') {
    $_SESSION['meldung']     = 'Diese Ankündigung ist nicht mehr offen.';
    $_SESSION['meldung_typ'] = 'danger';
    header('Location: ' . $herkunft);
    exit;
}

if ($angebot['anzahl'] >= $angebot['max_mitspieler']) {
    $_SESSION['meldung']     = 'Dieser Flight ist leider voll.';
    $_SESSION['meldung_typ'] = 'danger';
    header('Location: ' . $herkunft);
    exit;
}

// ── Teilnahme eintragen ───────────────────────────────────────────────────────
// ON DUPLICATE KEY UPDATE verhindert einen Fehler wenn das Mitglied bereits
// einen Eintrag hat (z. B. zuvor abgesagt) — setzt den Status dann auf 'angemeldet'.
$stmt = $pdo->prepare(
    'INSERT INTO teilnahmen (ankuendigung_id, mitglied_id, status)
     VALUES (:aid, :mid, \'angemeldet\')
     ON DUPLICATE KEY UPDATE status = \'angemeldet\''
);
$stmt->execute([
    ':aid' => $ankuendigung_id,
    ':mid' => $_SESSION['mitglied_id'],
]);

// ── Status auf 'voll' setzen wenn nötig ──────────────────────────────────────
// Neuen COUNT nach dem INSERT abfragen — erst jetzt ist der aktuelle Stand bekannt.
$stmt = $pdo->prepare(
    'SELECT COUNT(*)
       FROM teilnahmen
      WHERE ankuendigung_id = :id
        AND status = \'angemeldet\''
);
$stmt->execute([':id' => $ankuendigung_id]);
$anzahl_angemeldet = (int)$stmt->fetchColumn();

if ($anzahl_angemeldet >= $angebot['max_mitspieler']) {
    $pdo->prepare('UPDATE ankuendigungen SET status = \'voll\' WHERE id = :id')
        ->execute([':id' => $ankuendigung_id]);
}

// ── Erfolg ────────────────────────────────────────────────────────────────────
$_SESSION['meldung']     = 'Du bist angemeldet!';
$_SESSION['meldung_typ'] = 'success';
header('Location: ' . $herkunft);
exit;
