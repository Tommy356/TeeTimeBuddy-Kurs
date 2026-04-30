<?php
// =============================================================
//  TeeTimeBuddy – Spielankündigung erstellen
//  Datei   : ankuendigung_erstellen.php
//  Zweck   : Formular zum Anlegen einer neuen Spielankündigung.
//            Validiert Eingaben, speichert in DB und leitet
//            zur Startseite weiter.
//
//  Lernziele (Kursplan):
//    Tag 4  – HTML-Formular, POST, Validierung, Fehleranzeige
//    Tag 5  – Seitenschutz: nur für eingeloggte Mitglieder
//    Tag 7  – INSERT mit PDO Prepared Statements
//    Tag 8  – Eingabevalidierung, XSS-Schutz
// =============================================================

session_start();

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Seite nur für eingeloggte Mitglieder
nurEingeloggt();

$meineMitgliedId = eingeloggteMitgliedId();

// -------------------------------------------------------------
//  Fehlerliste und Formularwerte initialisieren
//  Werte werden bei fehlgeschlagener Validierung wieder
//  ins Formular eingesetzt (Sticky Form).
// -------------------------------------------------------------
$fehler = [];
$werte  = [
    'datum'           => post('datum', date('Y-m-d', strtotime('+1 day'))),
    'startzeit'       => post('startzeit', '09:00'),
    'platz'           => post('platz', 'nord'),
    'loch_anzahl'     => post('loch_anzahl', '18'),
    'max_mitspieler'  => post('max_mitspieler', '3'),
    'bemerkung'       => post('bemerkung'),
];

// -------------------------------------------------------------
//  Formularverarbeitung (nur bei POST)
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- Validierung -----------------------------------------

    // Datum: Pflichtfeld, gültiges Format, nicht in Vergangenheit
    if ($werte['datum'] === '') {
        $fehler['datum'] = 'Bitte ein Datum angeben.';
    } elseif (!istZukuenftigesDatum($werte['datum'])) {
        $fehler['datum'] = 'Das Datum muss heute oder in der Zukunft liegen.';
    }

    // Startzeit: Pflichtfeld, Format HH:MM
    if ($werte['startzeit'] === '') {
        $fehler['startzeit'] = 'Bitte eine Startzeit angeben.';
    } elseif (!preg_match('/^\d{2}:\d{2}$/', $werte['startzeit'])) {
        $fehler['startzeit'] = 'Bitte eine gültige Uhrzeit eingeben (HH:MM).';
    }

    // Platz: nur erlaubte Werte
    if (!in_array($werte['platz'], ['nord', 'sued', 'kurzplatz'], true)) {
        $fehler['platz'] = 'Bitte einen gültigen Platz auswählen.';
    }

    // Lochanzahl: nur 9 oder 18
    if (!in_array($werte['loch_anzahl'], ['9', '18'], true)) {
        $fehler['loch_anzahl'] = 'Bitte 9 oder 18 Loch auswählen.';
    }

    // Mitspieler: nur 1, 2 oder 3 (entspricht CHECK-Constraint in DB)
    if (!in_array($werte['max_mitspieler'], ['1', '2', '3'], true)) {
        $fehler['max_mitspieler'] = 'Bitte 1, 2 oder 3 Mitspieler auswählen.';
    }

    // Bemerkung: optional, aber Längenbegrenzung
    if (mb_strlen($werte['bemerkung']) > 200) {
        $fehler['bemerkung'] = 'Die Bemerkung darf maximal 200 Zeichen lang sein.';
    }

    // --- Speichern (nur wenn keine Fehler) -------------------
    if (empty($fehler)) {

        $stmt = $pdo->prepare("
            INSERT INTO ankuendigungen
                (ersteller_id, datum, startzeit, platz,
                 loch_anzahl, max_mitspieler, bemerkung, status)
            VALUES
                (:ersteller_id, :datum, :startzeit, :platz,
                 :loch_anzahl, :max_mitspieler, :bemerkung, 'offen')
        ");

        $stmt->execute([
            ':ersteller_id'   => $meineMitgliedId,
            ':datum'          => $werte['datum'],
            ':startzeit'      => $werte['startzeit'] . ':00', // HH:MM → HH:MM:SS
            ':platz'          => $werte['platz'],
            ':loch_anzahl'    => (int) $werte['loch_anzahl'],
            ':max_mitspieler' => (int) $werte['max_mitspieler'],
            ':bemerkung'      => $werte['bemerkung'] !== '' ? $werte['bemerkung'] : null,
        ]);

        // Flash-Meldung setzen, dann zur Startseite
        $_SESSION['meldung'] = [
            'typ'  => 'erfolg',
            'text' => 'Deine Spielankündigung wurde erfolgreich eingetragen.',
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
    <title>TeeTimeBuddy – Ankündigung erstellen</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="logo">Tee<span>Time</span>Buddy ⛳</div>
    <nav class="site-nav">
        <a href="index.php">Spielliste</a>
        <a href="ankuendigung_erstellen.php" class="aktiv">+ Ankündigung</a>
        <a href="profil.php">Mein Profil</a>
        <a href="logout.php">Abmelden</a>
    </nav>
</header>

<main class="container">

    <h1 class="seiten-titel">Spielrunde ankündigen</h1>

    <?php if (!empty($fehler)): ?>
        <div class="meldung meldung-fehler">
            Bitte die markierten Felder korrigieren.
        </div>
    <?php endif; ?>

    <form method="post" action="ankuendigung_erstellen.php" class="formular">

        <!-- Datum -->
        <div class="form-gruppe">
            <label for="datum">Datum *</label>
            <input
                type="date"
                id="datum"
                name="datum"
                value="<?= h($werte['datum']) ?>"
                min="<?= date('Y-m-d') ?>"
                required
            >
            <?php if (isset($fehler['datum'])): ?>
                <div class="feld-fehler"><?= h($fehler['datum']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Startzeit -->
        <div class="form-gruppe">
            <label for="startzeit">Startzeit *</label>
            <input
                type="time"
                id="startzeit"
                name="startzeit"
                value="<?= h($werte['startzeit']) ?>"
                min="06:00"
                max="19:00"
                required
            >
            <?php if (isset($fehler['startzeit'])): ?>
                <div class="feld-fehler"><?= h($fehler['startzeit']) ?></div>
            <?php endif; ?>
            <div class="form-hinweis">Frühester Abschlag: 06:00 Uhr</div>
        </div>

        <!-- Platz -->
        <div class="form-gruppe">
            <label for="platz">Platz *</label>
            <select id="platz" name="platz" required>
                <option value="nord"      <?= $werte['platz'] === 'nord'      ? 'selected' : '' ?>>Platz Nord</option>
                <option value="sued"      <?= $werte['platz'] === 'sued'      ? 'selected' : '' ?>>Platz Süd</option>
                <option value="kurzplatz" <?= $werte['platz'] === 'kurzplatz' ? 'selected' : '' ?>>Kurzplatz</option>
            </select>
            <?php if (isset($fehler['platz'])): ?>
                <div class="feld-fehler"><?= h($fehler['platz']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Lochanzahl -->
        <div class="form-gruppe">
            <label for="loch_anzahl">Lochanzahl *</label>
            <select id="loch_anzahl" name="loch_anzahl" required>
                <option value="18" <?= $werte['loch_anzahl'] === '18' ? 'selected' : '' ?>>18 Loch</option>
                <option value="9"  <?= $werte['loch_anzahl'] === '9'  ? 'selected' : '' ?>>9 Loch</option>
            </select>
            <?php if (isset($fehler['loch_anzahl'])): ?>
                <div class="feld-fehler"><?= h($fehler['loch_anzahl']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Mitspieler -->
        <div class="form-gruppe">
            <label for="max_mitspieler">Gesuchte Mitspieler *</label>
            <select id="max_mitspieler" name="max_mitspieler" required>
                <option value="1" <?= $werte['max_mitspieler'] === '1' ? 'selected' : '' ?>>1 Mitspieler</option>
                <option value="2" <?= $werte['max_mitspieler'] === '2' ? 'selected' : '' ?>>2 Mitspieler</option>
                <option value="3" <?= $werte['max_mitspieler'] === '3' ? 'selected' : '' ?>>3 Mitspieler</option>
            </select>
            <?php if (isset($fehler['max_mitspieler'])): ?>
                <div class="feld-fehler"><?= h($fehler['max_mitspieler']) ?></div>
            <?php endif; ?>
            <div class="form-hinweis">Maximale Flightgröße: 4 Personen (du + Mitspieler)</div>
        </div>

        <!-- Bemerkung -->
        <div class="form-gruppe">
            <label for="bemerkung">Bemerkung <span class="text-leise">(optional)</span></label>
            <textarea
                id="bemerkung"
                name="bemerkung"
                maxlength="200"
                placeholder="z.B. „Entspannte Runde", „Trainingsrunde", „Neumitglieder willkommen" …"
            ><?= h($werte['bemerkung']) ?></textarea>
            <?php if (isset($fehler['bemerkung'])): ?>
                <div class="feld-fehler"><?= h($fehler['bemerkung']) ?></div>
            <?php endif; ?>
            <div class="form-hinweis">Maximal 200 Zeichen</div>
        </div>

        <!-- Buttons -->
        <div class="d-flex gap-s mt-m">
            <button type="submit" class="btn btn-primaer">Ankündigung erstellen</button>
            <a href="index.php" class="btn btn-sekundaer">Abbrechen</a>
        </div>

    </form>

</main>

<footer class="site-footer">
    TeeTimeBuddy &middot; <?= date('Y') ?> &middot; Golfclub Hösel e.V.
</footer>

</body>
</html>