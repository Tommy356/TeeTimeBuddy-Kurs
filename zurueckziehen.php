<?php
// =============================================================
//  TeeTimeBuddy – Ankündigung zurückziehen
//  Datei   : zurueckziehen.php
//  Zweck   : Erlaubt dem Ersteller, eine eigene Ankündigung
//            zurückzuziehen. Kein eigenes HTML – nur Logik
//            und Weiterleitung.
//
//  Regeln:
//    - Nur der Ersteller darf zurückziehen
//    - Niemand angemeldet → Ankündigung wird gelöscht
//    - Mitspieler angemeldet → Status wird 'archiviert'
//    - Bereits archivierte Ankündigungen: kein erneuter Zugriff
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

// -------------------------------------------------------------
//  Ankündigung laden + prüfen ob Eingeloggter der Ersteller ist
// -------------------------------------------------------------
$stmt = $pdo->prepare("
    SELECT a.id, a.ersteller_id, a.status, a.max_mitspieler,
           COUNT(t.id) AS angemeldete
    FROM   ankuendigungen a
    LEFT   JOIN teilnahmen t
           ON  t.ankuendigung_id = a.id
           AND t.status = 'angemeldet'
    WHERE  a.id = :id
    GROUP  BY a.id
");
$stmt->execute([':id' => $ankuendigungId]);
$ankuendigung = $stmt->fetch();

if (!$ankuendigung) {
    $_SESSION['meldung'] = ['typ' => 'fehler', 'text' => 'Ankündigung nicht gefunden.'];
    header('Location: index.php');
    exit;
}

// Nur der Ersteller darf zurückziehen
if ((int) $ankuendigung['ersteller_id'] !== $meineMitgliedId) {
    $_SESSION['meldung'] = ['typ' => 'fehler', 'text' => 'Du kannst nur deine eigenen Ankündigungen zurückziehen.'];
    header('Location: index.php');
    exit;
}

// Bereits archiviert?
if ($ankuendigung['status'] === 'archiviert') {
    $_SESSION['meldung'] = ['typ' => 'fehler', 'text' => 'Diese Ankündigung wurde bereits zurückgezogen.'];
    header('Location: index.php');
    exit;
}

// -------------------------------------------------------------
//  Zurückziehen: löschen oder Ersteller übertragen
// -------------------------------------------------------------
try {
    $pdo->beginTransaction();

    if ((int) $ankuendigung['angemeldete'] === 0) {
        // Niemand angemeldet → sauber löschen
        $stmt = $pdo->prepare("DELETE FROM ankuendigungen WHERE id = :id");
        $stmt->execute([':id' => $ankuendigungId]);

        $meldung = 'Deine Spielrunde wurde zurückgezogen und gelöscht.';

    } else {
        // Mitspieler angemeldet → ältesten Mitspieler als neuen Ersteller einsetzen

        // 1. Ersten angemeldeten Mitspieler ermitteln
        $stmt = $pdo->prepare("
            SELECT t.id AS teilnahme_id, t.mitglied_id,
                   m.vorname, m.nachname
            FROM   teilnahmen t
            JOIN   mitglieder m ON m.id = t.mitglied_id
            WHERE  t.ankuendigung_id = :id
            AND    t.status = 'angemeldet'
            ORDER  BY t.angemeldet_am ASC
            LIMIT  1
        ");
        $stmt->execute([':id' => $ankuendigungId]);
        $neuerErsteller = $stmt->fetch();

        // 2. Verbleibende Mitspieler zählen (nach Abzug des neuen Erstellers)
        //    neuer max_mitspieler = bisherige angemeldete - 1 (neuer Ersteller)
        //    mindestens 1 (damit die Ankündigung sinnvoll bleibt)
        $verbleibendeAngemeldete = (int) $ankuendigung['angemeldete'] - 1;
        $alteMaxMitspieler       = (int) $ankuendigung['max_mitspieler'];

        // max_mitspieler bleibt unverändert — die gewünschte Flightgröße
        // gehört zur Ankündigung, nicht zum Ersteller.
        $neuerMaxMitspieler = $alteMaxMitspieler;

        // Neuer Status: voll wenn keine freien Plätze mehr
        $freie       = $neuerMaxMitspieler - $verbleibendeAngemeldete;
        $neuerStatus = $freie <= 0 ? 'voll' : 'offen';

        // 3. Ankündigung aktualisieren: neuer Ersteller, angepasste Größe
        $stmt = $pdo->prepare("
            UPDATE ankuendigungen
            SET    ersteller_id    = :ersteller_id,
                   max_mitspieler  = :max_mitspieler,
                   status          = :status
            WHERE  id              = :id
        ");
        $stmt->execute([
            ':ersteller_id'   => $neuerErsteller['mitglied_id'],
            ':max_mitspieler' => $neuerMaxMitspieler,
            ':status'         => $neuerStatus,
            ':id'             => $ankuendigungId,
        ]);

        // 4. Teilnahme-Eintrag des neuen Erstellers löschen
        //    (er ist jetzt Ersteller, nicht mehr Mitspieler)
        $stmt = $pdo->prepare("
            DELETE FROM teilnahmen WHERE id = :id
        ");
        $stmt->execute([':id' => $neuerErsteller['teilnahme_id']]);

        $meldung = 'Deine Spielrunde wurde übertragen. '
                 . h($neuerErsteller['vorname']) . ' ' . h($neuerErsteller['nachname'])
                 . ' ist jetzt der neue Ankündiger.';
    }

    $pdo->commit();

    $_SESSION['meldung'] = ['typ' => 'erfolg', 'text' => $meldung];

} catch (PDOException $e) {
    $pdo->rollBack();
    error_log('Zurückziehen-Fehler: ' . $e->getMessage());
    $_SESSION['meldung'] = [
        'typ'  => 'fehler',
        'text' => 'Ein Fehler ist aufgetreten. Bitte erneut versuchen.',
    ];
}

header('Location: index.php');
exit;