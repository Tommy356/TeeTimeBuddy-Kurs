<?php
// =============================================================
//  TeeTimeBuddy – Mein Profil
//  Datei   : profil.php
//  Zweck   : Zeigt das eigene Profil und erlaubt das Bearbeiten
//            von Spieltempo, Bemerkung und Profilbild.
//
//  Lernziele (Kursplan):
//    Tag 5  – Seitenschutz, Session auslesen
//    Tag 6  – SELECT mit PDO
//    Tag 7  – UPDATE mit Prepared Statements
//    Tag 8  – Eingabevalidierung, XSS-Schutz
//    Tag 9  – Datei-Upload (Profilbild) – kommt im nächsten Schritt
// =============================================================

session_start();

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

nurEingeloggt();

$meineMitgliedId = eingeloggteMitgliedId();

// -------------------------------------------------------------
//  Aktuelles Profil aus DB laden
//  Immer frisch aus der DB – nicht aus der Session –
//  damit Änderungen sofort sichtbar sind.
// -------------------------------------------------------------
$stmt = $pdo->prepare("
    SELECT m.*, g.name AS club_name
    FROM   mitglieder m
    JOIN   golfclubs  g ON g.id = m.club_id
    WHERE  m.id = :id
");
$stmt->execute([':id' => $meineMitgliedId]);
$profil = $stmt->fetch();

if (!$profil) {
    // Sollte nicht passieren – nur als Sicherheitsnetz
    session_destroy();
    header('Location: /teetimebuddy/login.php');
    exit;
}

// -------------------------------------------------------------
//  Formularwerte vorbelegen (Sticky Form bei Fehlern)
// -------------------------------------------------------------
$fehler = [];
$werte  = [
    'spieltempo' => post('spieltempo', $profil['spieltempo']),
    'bemerkung'  => post('bemerkung',  $profil['bemerkung'] ?? ''),
];

// -------------------------------------------------------------
//  Profilbild-Upload verarbeiten (nur bei POST mit Datei)
//  Läuft separat vor der Profilformular-Verarbeitung,
//  damit beide unabhängig voneinander funktionieren.
// -------------------------------------------------------------
$uploadFehler  = '';
$uploadErfolg  = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_FILES['profilbild'])
    && post('formular') === 'upload') {
    $datei = $_FILES['profilbild'];

    // Nur verarbeiten wenn tatsächlich eine Datei hochgeladen wurde
    if ($datei['error'] === UPLOAD_ERR_OK) {

        // Erlaubte MIME-Typen (Whitelist)
        $erlaubteMimeTypes = ['image/jpeg', 'image/png'];
        $tatsaechlicherTyp = mime_content_type($datei['tmp_name']);

        // Maximale Dateigröße: 2 MB
        $maxGroesse = 2 * 1024 * 1024;

        if (!in_array($tatsaechlicherTyp, $erlaubteMimeTypes, true)) {
            $uploadFehler = 'Nur JPG- und PNG-Dateien sind erlaubt.';

        } elseif ($datei['size'] > $maxGroesse) {
            $uploadFehler = 'Das Bild darf maximal 2 MB groß sein.';

        } else {
            // Sicherer Dateiname: ID + Erweiterung (kein Originalname!)
            // Verhindert Path-Traversal und überschreibt immer dasselbe Bild.
            $erweiterung = $tatsaechlicherTyp === 'image/png' ? 'png' : 'jpg';
            $dateiname   = $meineMitgliedId . '.' . $erweiterung;
            $zielPfad    = __DIR__ . '/uploads/profile_pics/' . $dateiname;
            $dbPfad      = 'uploads/profile_pics/' . $dateiname;

            if (move_uploaded_file($datei['tmp_name'], $zielPfad)) {
                // Pfad in DB speichern
                $stmt = $pdo->prepare("
                    UPDATE mitglieder
                    SET    profilbild_pfad = :pfad
                    WHERE  id = :id
                ");
                $stmt->execute([':pfad' => $dbPfad, ':id' => $meineMitgliedId]);

                // Profil neu laden damit Bild sofort erscheint
                $stmt = $pdo->prepare("
                    SELECT m.*, g.name AS club_name
                    FROM   mitglieder m
                    JOIN   golfclubs  g ON g.id = m.club_id
                    WHERE  m.id = :id
                ");
                $stmt->execute([':id' => $meineMitgliedId]);
                $profil = $stmt->fetch();

                $uploadErfolg = true;
                $_SESSION['meldung'] = [
                    'typ'  => 'erfolg',
                    'text' => 'Profilbild erfolgreich gespeichert.',
                ];
                header('Location: profil.php');
                exit;

            } else {
                $uploadFehler = 'Das Bild konnte nicht gespeichert werden. Bitte erneut versuchen.';
            }
        }

    } elseif ($datei['error'] !== UPLOAD_ERR_NO_FILE) {
        // UPLOAD_ERR_NO_FILE = kein Bild gewählt → kein Fehler
        // Alle anderen Fehler melden
        $uploadFehler = 'Fehler beim Upload (Code ' . $datei['error'] . '). Bitte erneut versuchen.';
    }
}

// -------------------------------------------------------------
//  Formularverarbeitung (nur bei POST)
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && post('formular') === 'profil') {

    // Spieltempo: nur erlaubte Werte
    if (!in_array($werte['spieltempo'], ['entspannt', 'normal', 'zuegig'], true)) {
        $fehler['spieltempo'] = 'Bitte ein gültiges Spieltempo auswählen.';
    }

    // Bemerkung: optional, max. 500 Zeichen (entspricht DB-Feld)
    if (mb_strlen($werte['bemerkung']) > 500) {
        $fehler['bemerkung'] = 'Die Bemerkung darf maximal 500 Zeichen lang sein.';
    }

    if (empty($fehler)) {
        $stmt = $pdo->prepare("
            UPDATE mitglieder
            SET    spieltempo = :spieltempo,
                   bemerkung  = :bemerkung
            WHERE  id         = :id
        ");
        $stmt->execute([
            ':spieltempo' => $werte['spieltempo'],
            ':bemerkung'  => $werte['bemerkung'] !== '' ? $werte['bemerkung'] : null,
            ':id'         => $meineMitgliedId,
        ]);

        // Session-Spieltempo aktualisieren
        $_SESSION['spieltempo'] = $werte['spieltempo'];
        // Profil neu laden damit Anzeige aktuell ist
        $stmt = $pdo->prepare("
            SELECT m.*, g.name AS club_name
            FROM   mitglieder m
            JOIN   golfclubs  g ON g.id = m.club_id
            WHERE  m.id = :id
        ");
        $stmt->execute([':id' => $meineMitgliedId]);
        $profil = $stmt->fetch();

        $_SESSION['meldung'] = [
            'typ'  => 'erfolg',
            'text' => 'Dein Profil wurde gespeichert.',
        ];

        header('Location: profil.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy – Mein Profil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="logo">Tee<span>Time</span>Buddy ⛳</div>
    <nav class="site-nav">
        <a href="index.php">Spielliste</a>
        <a href="ankuendigung_erstellen.php">+ Ankündigung</a>
        <a href="profil.php" class="aktiv">Mein Profil</a>
        <a href="logout.php">Abmelden</a>
    </nav>
</header>

<main class="container">

    <h1 class="seiten-titel">Mein Profil</h1>

    <?php if (!empty($_SESSION['meldung'])): ?>
        <div class="meldung meldung-<?= h($_SESSION['meldung']['typ']) ?>">
            <?= h($_SESSION['meldung']['text']) ?>
        </div>
        <?php unset($_SESSION['meldung']); ?>
    <?php endif; ?>

    <?php if (!empty($fehler)): ?>
        <div class="meldung meldung-fehler">Bitte die markierten Felder korrigieren.</div>
    <?php endif; ?>

    <!-- ----------------------------------------------------------
         PROFILKOPF: Bild + Stammdaten (schreibgeschützt)
    ---------------------------------------------------------- -->
    <div class="card">
        <div class="d-flex gap-s align-center" style="margin-bottom: var(--abstand-m);">

            <!-- Profilbild oder Initialen-Platzhalter -->
            <?php if (!empty($profil['profilbild_pfad'])): ?>
                <img
                    src="<?= h($profil['profilbild_pfad']) ?>"
                    alt="Profilbild"
                    class="profilbild"
                >
            <?php else: ?>
                <div class="profilbild-platzhalter">
                    <?= h(mb_substr($profil['vorname'], 0, 1)) ?>
                </div>
            <?php endif; ?>

            <div>
                <div style="font-size:1.3rem; font-weight:700;">
                    <?= h($profil['vorname']) ?> <?= h($profil['nachname']) ?>
                    <?php if (istNeumiglied($profil['eintrittsdatum'])): ?>
                        <span class="badge badge-neu" style="margin-left:.4rem;">Neumitglied</span>
                    <?php endif; ?>
                </div>
                <div class="text-leise text-klein" style="margin-top:.25rem;">
                    <?= h($profil['club_name']) ?>
                </div>
            </div>
        </div>

        <!-- Stammdaten (nicht bearbeitbar) -->
        <table style="width:100%; border-collapse:collapse; font-size:.95rem;">
            <tr>
                <td style="padding:.4rem 0; color:var(--farbe-text-leise); width:40%;">Handicap</td>
                <td style="padding:.4rem 0; font-weight:600;">
                    <?= formatHandicap((float) $profil['handicap']) ?>
                </td>
            </tr>
            <tr>
                <td style="padding:.4rem 0; color:var(--farbe-text-leise);">Mitglied seit</td>
                <td style="padding:.4rem 0;">
                    <?= $profil['eintrittsdatum']
                        ? formatDatum($profil['eintrittsdatum'], false)
                        : '–' ?>
                </td>
            </tr>
            <tr>
                <td style="padding:.4rem 0; color:var(--farbe-text-leise);">E-Mail</td>
                <td style="padding:.4rem 0;"><?= h($profil['email']) ?></td>
            </tr>
        </table>

        <p class="text-klein text-leise mt-s">
            Handicap und Name können nur vom Sekretariat geändert werden.
        </p>
    </div>

    <!-- ----------------------------------------------------------
         PROFILBILD-UPLOAD
    ---------------------------------------------------------- -->
    <h2 style="font-size:1.1rem; font-weight:700; margin: var(--abstand-m) 0 var(--abstand-s);">
        Profilbild
    </h2>

    <?php if ($uploadFehler !== ''): ?>
        <div class="meldung meldung-fehler"><?= h($uploadFehler) ?></div>
    <?php endif; ?>

    <form method="post" action="profil.php"
          enctype="multipart/form-data"
          class="formular" style="margin-bottom: var(--abstand-m);">

        <input type="hidden" name="formular" value="upload">

        <div class="form-gruppe">
            <label for="profilbild">Bild auswählen</label>
            <input
                type="file"
                id="profilbild"
                name="profilbild"
                accept="image/jpeg, image/png"
                onchange="var btn=document.getElementById('upload-btn'); btn.disabled=!this.files.length; btn.style.opacity=this.files.length?'1':'0.5';"
            >
            <div class="form-hinweis">Erlaubt: JPG, PNG &middot; Maximal 2 MB</div>
        </div>

        <div class="mt-m">
            <button type="submit" id="upload-btn" class="btn btn-sekundaer"
                    disabled style="opacity:0.5; cursor:not-allowed;">
                Bild hochladen
            </button>
        </div>

    </form>

    <!-- ----------------------------------------------------------
         BEARBEITBARES PROFIL
    ---------------------------------------------------------- -->
    <h2 style="font-size:1.1rem; font-weight:700; margin: var(--abstand-m) 0 var(--abstand-s);">
        Profilangaben bearbeiten
    </h2>

    <form method="post" action="profil.php" class="formular">

        <input type="hidden" name="formular" value="profil">

        <!-- Spieltempo -->
        <div class="form-gruppe">
            <label for="spieltempo">Spieltempo</label>
            <select id="spieltempo" name="spieltempo">
                <option value="entspannt" <?= $werte['spieltempo'] === 'entspannt' ? 'selected' : '' ?>>Entspannt</option>
                <option value="normal"    <?= $werte['spieltempo'] === 'normal'    ? 'selected' : '' ?>>Normal</option>
                <option value="zuegig"    <?= $werte['spieltempo'] === 'zuegig'    ? 'selected' : '' ?>>Zügig</option>
            </select>
            <?php if (isset($fehler['spieltempo'])): ?>
                <div class="feld-fehler"><?= h($fehler['spieltempo']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Bemerkung -->
        <div class="form-gruppe">
            <label for="bemerkung">Über mich <span class="text-leise">(optional)</span></label>
            <textarea
                id="bemerkung"
                name="bemerkung"
                maxlength="500"
                placeholder="z.B. „Spiele gerne mit Neumitgliedern", „Bevorzuge frühe Abschlagzeiten" …"
            ><?= h($werte['bemerkung']) ?></textarea>
            <?php if (isset($fehler['bemerkung'])): ?>
                <div class="feld-fehler"><?= h($fehler['bemerkung']) ?></div>
            <?php endif; ?>
            <div class="form-hinweis">Maximal 500 Zeichen</div>
        </div>

        <div class="mt-m">
            <button type="submit" class="btn btn-primaer">Speichern</button>
        </div>

    </form>

</main>

<footer class="site-footer">
    TeeTimeBuddy &middot; <?= date('Y') ?> &middot; Golfclub Hösel e.V.
</footer>

</body>
</html>