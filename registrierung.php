<?php
// =============================================================
//  TeeTimeBuddy – Registrierung
//  Datei   : registrierung.php
//  Zweck   : Neues Mitglied anlegen. Offen für alle —
//            kein Einladungscode, kein Admin-Freischalten.
//            Nach erfolgreicher Registrierung direkt einloggen.
//
//  Lernziele (Kursplan):
//    Tag 4  – Formularverarbeitung mit POST, Validierung
//    Tag 5  – Session nach Registrierung befüllen
//    Tag 7  – INSERT mit PDO, Doppeleintrag-Prüfung
//    Tag 8  – password_hash(), E-Mail-Validierung
// =============================================================

session_start();

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Bereits eingeloggt? → Direkt zur Startseite
if (istEingeloggt()) {
    header('Location: index.php');
    exit;
}

// -------------------------------------------------------------
//  Formularwerte initialisieren (Sticky Form)
// -------------------------------------------------------------
$fehler = [];
$werte  = [
    'vorname'        => post('vorname'),
    'nachname'       => post('nachname'),
    'email'          => post('email'),
    'eintrittsdatum' => post('eintrittsdatum', date('Y-m-d')),
    'handicap'       => post('handicap', '54'),
    'spieltempo'     => post('spieltempo', 'normal'),
];

// -------------------------------------------------------------
//  Formularverarbeitung (nur bei POST)
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- Validierung -----------------------------------------

    if (trim($werte['vorname']) === '') {
        $fehler['vorname'] = 'Bitte Vornamen eingeben.';
    } elseif (mb_strlen($werte['vorname']) > 80) {
        $fehler['vorname'] = 'Vorname darf maximal 80 Zeichen lang sein.';
    }

    if (trim($werte['nachname']) === '') {
        $fehler['nachname'] = 'Bitte Nachnamen eingeben.';
    } elseif (mb_strlen($werte['nachname']) > 80) {
        $fehler['nachname'] = 'Nachname darf maximal 80 Zeichen lang sein.';
    }

    if ($werte['email'] === '') {
        $fehler['email'] = 'Bitte E-Mail-Adresse eingeben.';
    } elseif (!istGueltigeEmail($werte['email'])) {
        $fehler['email'] = 'Bitte eine gültige E-Mail-Adresse eingeben.';
    } else {
        // Doppelte E-Mail prüfen
        $stmt = $pdo->prepare("SELECT id FROM mitglieder WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $werte['email']]);
        if ($stmt->fetch()) {
            $fehler['email'] = 'Diese E-Mail-Adresse ist bereits registriert.';
        }
    }

    $passwort         = post('passwort');
    $passwortWiederh  = post('passwort_wiederholen');

    if ($passwort === '') {
        $fehler['passwort'] = 'Bitte ein Passwort eingeben.';
    } elseif (mb_strlen($passwort) < 8) {
        $fehler['passwort'] = 'Das Passwort muss mindestens 8 Zeichen lang sein.';
    } elseif ($passwort !== $passwortWiederh) {
        $fehler['passwort_wiederholen'] = 'Die Passwörter stimmen nicht überein.';
    }

    // Eintrittsdatum: optional, aber wenn angegeben kein Zukunftsdatum
    if ($werte['eintrittsdatum'] !== '') {
        $ts = strtotime($werte['eintrittsdatum']);
        if ($ts === false || $ts > strtotime(date('Y-m-d'))) {
            $fehler['eintrittsdatum'] = 'Das Eintrittsdatum darf nicht in der Zukunft liegen.';
        }
    }

    // Handicap: 54.0 bis -10.0
    $handicap = str_replace(',', '.', $werte['handicap']);
    if (!is_numeric($handicap) || (float)$handicap < -10 || (float)$handicap > 54) {
        $fehler['handicap'] = 'Bitte ein gültiges Handicap eingeben (−10 bis 54).';
    }

    // Spieltempo
    if (!in_array($werte['spieltempo'], ['entspannt', 'normal', 'zuegig'], true)) {
        $fehler['spieltempo'] = 'Bitte ein gültiges Spieltempo auswählen.';
    }

    // --- Speichern (nur wenn keine Fehler) -------------------
    if (empty($fehler)) {

        $passwortHash = password_hash($passwort, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO mitglieder
                (club_id, vorname, nachname, email, passwort_hash,
                 handicap, spieltempo, eintrittsdatum)
            VALUES
                (1, :vorname, :nachname, :email, :passwort_hash,
                 :handicap, :spieltempo, :eintrittsdatum)
        ");
        $stmt->execute([
            ':vorname'        => trim($werte['vorname']),
            ':nachname'       => trim($werte['nachname']),
            ':email'          => $werte['email'],
            ':passwort_hash'  => $passwortHash,
            ':handicap'       => (float) $handicap,
            ':spieltempo'     => $werte['spieltempo'],
            ':eintrittsdatum' => $werte['eintrittsdatum'] !== '' ? $werte['eintrittsdatum'] : null,
        ]);

        $neueId = (int) $pdo->lastInsertId();

        // Direkt einloggen nach Registrierung
        session_regenerate_id(true);
        $_SESSION['mitglied_id']     = $neueId;
        $_SESSION['vorname']         = trim($werte['vorname']);
        $_SESSION['nachname']        = trim($werte['nachname']);
        $_SESSION['handicap']        = (float) $handicap;
        $_SESSION['spieltempo']      = $werte['spieltempo'];
        $_SESSION['profilbild_pfad'] = null;

        $_SESSION['meldung'] = [
            'typ'  => 'erfolg',
            'text' => 'Willkommen bei TeeTimeBuddy, ' . trim($werte['vorname']) . '! '
                    . 'Dein Account wurde erfolgreich angelegt.',
        ];

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy – Registrierung</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="logo">Tee<span>Time</span>Buddy ⛳</div>
    <nav class="site-nav">
        <a href="login.php">Anmelden</a>
        <a href="registrierung.php" class="aktiv">Registrieren</a>
    </nav>
</header>

<main class="container">

    <h1 class="seiten-titel">Neues Konto erstellen</h1>

    <?php if (!empty($fehler)): ?>
        <div class="meldung meldung-fehler">
            Bitte die markierten Felder korrigieren.
        </div>
    <?php endif; ?>

    <form method="post" action="registrierung.php" class="formular">

        <!-- Vorname -->
        <div class="form-gruppe">
            <label for="vorname">Vorname *</label>
            <input
                type="text"
                id="vorname"
                name="vorname"
                value="<?= h($werte['vorname']) ?>"
                maxlength="80"
                required
                autofocus
            >
            <?php if (isset($fehler['vorname'])): ?>
                <div class="feld-fehler"><?= h($fehler['vorname']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Nachname -->
        <div class="form-gruppe">
            <label for="nachname">Nachname *</label>
            <input
                type="text"
                id="nachname"
                name="nachname"
                value="<?= h($werte['nachname']) ?>"
                maxlength="80"
                required
            >
            <?php if (isset($fehler['nachname'])): ?>
                <div class="feld-fehler"><?= h($fehler['nachname']) ?></div>
            <?php endif; ?>
        </div>

        <!-- E-Mail -->
        <div class="form-gruppe">
            <label for="email">E-Mail-Adresse *</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= h($werte['email']) ?>"
                maxlength="120"
                autocomplete="email"
                required
            >
            <?php if (isset($fehler['email'])): ?>
                <div class="feld-fehler"><?= h($fehler['email']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Passwort -->
        <div class="form-gruppe">
            <label for="passwort">Passwort *</label>
            <input
                type="password"
                id="passwort"
                name="passwort"
                autocomplete="new-password"
                required
            >
            <?php if (isset($fehler['passwort'])): ?>
                <div class="feld-fehler"><?= h($fehler['passwort']) ?></div>
            <?php endif; ?>
            <div class="form-hinweis">Mindestens 8 Zeichen</div>
        </div>

        <!-- Passwort wiederholen -->
        <div class="form-gruppe">
            <label for="passwort_wiederholen">Passwort wiederholen *</label>
            <input
                type="password"
                id="passwort_wiederholen"
                name="passwort_wiederholen"
                autocomplete="new-password"
                required
            >
            <?php if (isset($fehler['passwort_wiederholen'])): ?>
                <div class="feld-fehler"><?= h($fehler['passwort_wiederholen']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Trennlinie -->
        <div style="border-top: 1px solid var(--farbe-rahmen); margin: var(--abstand-m) 0;">
        </div>
        <p class="text-klein text-leise" style="margin-bottom: var(--abstand-m);">
            Optionale Angaben — können jederzeit im Profil geändert werden.
        </p>

        <!-- Eintrittsdatum -->
        <div class="form-gruppe">
            <label for="eintrittsdatum">Eintrittsdatum</label>
            <input
                type="date"
                id="eintrittsdatum"
                name="eintrittsdatum"
                value="<?= h($werte['eintrittsdatum']) ?>"
                max="<?= date('Y-m-d') ?>"
            >
            <?php if (isset($fehler['eintrittsdatum'])): ?>
                <div class="feld-fehler"><?= h($fehler['eintrittsdatum']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Handicap -->
        <div class="form-gruppe">
            <label for="handicap">Handicap</label>
            <input
                type="number"
                id="handicap"
                name="handicap"
                value="<?= h($werte['handicap']) ?>"
                min="-10"
                max="54"
                step="0.1"
            >
            <?php if (isset($fehler['handicap'])): ?>
                <div class="feld-fehler"><?= h($fehler['handicap']) ?></div>
            <?php endif; ?>
            <div class="form-hinweis">−10 (Profi) bis 54 (Einsteiger)</div>
        </div>

        <!-- Spieltempo -->
        <div class="form-gruppe">
            <label for="spieltempo">Spieltempo</label>
            <select id="spieltempo" name="spieltempo">
                <option value="entspannt" <?= $werte['spieltempo'] === 'entspannt' ? 'selected' : '' ?>>Entspannt</option>
                <option value="normal"    <?= $werte['spieltempo'] === 'normal'    ? 'selected' : '' ?>>Normal</option>
                <option value="zuegig"    <?= $werte['spieltempo'] === 'zuegig'    ? 'selected' : '' ?>>Zügig</option>
            </select>
        </div>

        <!-- Submit -->
        <div class="mt-m">
            <button type="submit" class="btn btn-primaer">Konto erstellen</button>
        </div>

        <p class="mt-m text-klein text-leise">
            Bereits registriert?
            <a href="login.php">Jetzt anmelden</a>
        </p>

    </form>

</main>

<footer class="site-footer">
    TeeTimeBuddy &middot; <?= date('Y') ?> &middot; Golfclub Hösel e.V.
</footer>

</body>
</html>