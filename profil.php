<?php
require_once 'init.php';
nurEingeloggt();

$mid          = (int)$_SESSION['mitglied_id'];
$fehler_profil = [];
$fehler_pw     = [];
$aktive_form   = null;   // merkt welches Formular Fehler hatte (für Sticky)

const ERLAUBTE_TYPEN = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
const MAX_GROESSE    = 2 * 1024 * 1024; // 2 MB

// ── POST-Verarbeitung ─────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aktion = $_POST['aktion'] ?? '';

    // ── Profildaten speichern ─────────────────────────────────────────────────
    if ($aktion === 'profil') {
        $aktive_form = 'profil';
        $vorname    = trim($_POST['vorname']    ?? '');
        $nachname   = trim($_POST['nachname']   ?? '');
        $handicap   = $_POST['handicap']        ?? '';
        $spieltempo = $_POST['spieltempo']      ?? '';
        $bemerkung  = trim($_POST['bemerkung']  ?? '');

        if (empty($vorname))
            $fehler_profil['vorname']   = 'Vorname darf nicht leer sein.';
        if (empty($nachname))
            $fehler_profil['nachname']  = 'Nachname darf nicht leer sein.';
        if (!is_numeric($handicap) || $handicap < -10.0 || $handicap > 54.0)
            $fehler_profil['handicap']  = 'Handicap muss zwischen −10,0 und 54,0 liegen.';
        if (!in_array($spieltempo, ['entspannt', 'normal', 'zuegig']))
            $fehler_profil['spieltempo'] = 'Ungültiges Spieltempo.';

        if (empty($fehler_profil)) {
            $stmt = $pdo->prepare(
                'UPDATE mitglieder
                    SET vorname = :v, nachname = :n, handicap = :h,
                        spieltempo = :s, bemerkung = :b
                  WHERE id = :id'
            );
            $stmt->execute([
                ':v'  => $vorname,
                ':n'  => $nachname,
                ':h'  => (float)$handicap,
                ':s'  => $spieltempo,
                ':b'  => $bemerkung,
                ':id' => $mid,
            ]);
            $_SESSION['vorname']     = $vorname;
            $_SESSION['nachname']    = $nachname;
            $_SESSION['meldung']     = 'Profil gespeichert.';
            $_SESSION['meldung_typ'] = 'success';
            header('Location: profil.php');
            exit;
        }

    // ── Passwort ändern ───────────────────────────────────────────────────────
    } elseif ($aktion === 'passwort') {
        $aktive_form    = 'passwort';
        $aktuell        = $_POST['passwort_aktuell']      ?? '';
        $neu            = $_POST['passwort_neu']          ?? '';
        $bestaetigung   = $_POST['passwort_bestaetigung'] ?? '';

        $stmt = $pdo->prepare('SELECT passwort_hash FROM mitglieder WHERE id = :id');
        $stmt->execute([':id' => $mid]);
        $hash = $stmt->fetchColumn();

        if (!password_verify($aktuell, $hash))
            $fehler_pw['passwort_aktuell']      = 'Aktuelles Passwort ist falsch.';
        if (strlen($neu) < 8)
            $fehler_pw['passwort_neu']           = 'Neues Passwort muss mindestens 8 Zeichen haben.';
        if ($neu !== $bestaetigung)
            $fehler_pw['passwort_bestaetigung']  = 'Passwörter stimmen nicht überein.';

        if (empty($fehler_pw)) {
            $stmt = $pdo->prepare(
                'UPDATE mitglieder SET passwort_hash = :hash WHERE id = :id'
            );
            $stmt->execute([
                ':hash' => password_hash($neu, PASSWORD_DEFAULT),
                ':id'   => $mid,
            ]);
            $_SESSION['meldung']     = 'Passwort erfolgreich geändert.';
            $_SESSION['meldung_typ'] = 'success';
            header('Location: profil.php');
            exit;
        }

    // ── Profilbild — Dummy (folgt Tag 8) ─────────────────────────────────────
    } elseif ($aktion === 'bild') {
        $meldung     = '';
        $fehler      = false;
        $bild_pfad   = null;

        // Zielverzeichnis — relativ zu diesem Script
        $ziel_verzeichnis = $ziel_verzeichnis = __DIR__ . '/uploads/profil_datei/';

        // Verzeichnis anlegen falls nicht vorhanden (nur für Werkbank)
        if (!is_dir($ziel_verzeichnis)) {
            mkdir($ziel_verzeichnis, 0755, true);
        }

        // Schritt 1: Fehlercode
        $error_code = $_FILES['bild']['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error_code !== UPLOAD_ERR_OK) {
            $meldung = 'Upload-Fehler (Code ' . $error_code . ').';
            $fehler  = true;
        }

        // Schritt 2: Dateigröße
        if (!$fehler && $_FILES['bild']['size'] > MAX_GROESSE) {
            $meldung = 'Datei zu groß (max. 2 MB).';
            $fehler  = true;
        }

        // Schritt 3: MIME-Typ
        if (!$fehler) {
            $tmp      = $_FILES['bild']['tmp_name'];
            $finfo    = finfo_open(FILEINFO_MIME_TYPE);
            $mime_typ = finfo_file($finfo, $tmp);
            finfo_close($finfo);

            if (!array_key_exists($mime_typ, ERLAUBTE_TYPEN)) {
                $meldung = 'Nicht erlaubter Dateityp: ' . htmlspecialchars($mime_typ);
                $fehler  = true;
            }
        }

        // Schritt 4: Datei speichern
        if (!$fehler) {
            // Sicherer Dateiname: uniqid() + korrekter Extension aus MIME-Typ
            $extension   = ERLAUBTE_TYPEN[$mime_typ];
            $dateiname   = uniqid('upload_', true) . '.' . $extension;
            $ziel_pfad   = $ziel_verzeichnis . $dateiname;
    
            if (move_uploaded_file($tmp, $ziel_pfad)) {
                $_SESSION['meldung']     = 'Profilbild gespeichert.';
                $_SESSION['meldung_typ'] = 'success';
            } else {
                $_SESSION['meldung']     = 'Fehler beim Speichern der Datei.';
                $_SESSION['meldung_typ'] = 'danger';
            }
        } else {
            $_SESSION['meldung_typ'] = 'danger';
        }
    
        header('Location: profil.php');
        exit;
    }
}
        // ── Profildaten laden ─────────────────────────────────────────────────────────
        $stmt = $pdo->prepare(
            'SELECT m.*, g.name AS clubname
            FROM mitglieder m
            JOIN golfclubs  g ON g.id = m.club_id
            WHERE m.id = :id'
        );
        $stmt->execute([':id' => $mid]);
        $mitglied = $stmt->fetch();

        $bild = $mitglied['profilbild_pfad'] ?? 'uploads/profile_pics/default.png';

        // Sticky-Werte für Profil-Formular: bei Fehler aus $_POST, sonst aus DB
        $p = ($aktive_form === 'profil' && !empty($fehler_profil)) ? $_POST : $mitglied;

        $tempos = [
            'entspannt' => 'Entspannt',
            'normal'    => 'Normal',
            'zuegig'    => 'Zügig',
        ];
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mein Profil – TeeTimeBuddy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css?v=2" rel="stylesheet">
</head>
<body>

<?php require_once 'partials/navbar.php'; ?>

<div class="container mt-4" style="max-width:720px">

    <?php require_once 'partials/flash.php'; ?>

    <!-- Profilkopf -->
    <div class="d-flex align-items-center gap-4 mb-4">
        <img src="<?= h($bild) ?>"
             alt="Profilbild"
             class="rounded-circle border"
             style="width:80px;height:80px;object-fit:cover">
        <div>
            <h1 class="mb-0"><?= h($mitglied['vorname'] . ' ' . $mitglied['nachname']) ?></h1>
            <p class="text-muted mb-0">
                <?= h($mitglied['clubname']) ?>
                &nbsp;·&nbsp;
                <?= h($mitglied['email']) ?>
            </p>
        </div>
    </div>

    <!-- Karte 1: Profildaten -->
    <div class="card mb-4">
        <div class="card-header fw-bold">Profildaten bearbeiten</div>
        <div class="card-body">
            <form method="post" novalidate>
                <input type="hidden" name="aktion" value="profil">

                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label">Vorname</label>
                        <input type="text" name="vorname"
                               class="form-control <?= isset($fehler_profil['vorname']) ? 'is-invalid' : '' ?>"
                               value="<?= h($p['vorname'] ?? '') ?>">
                        <?php if (isset($fehler_profil['vorname'])): ?>
                            <div class="invalid-feedback"><?= h($fehler_profil['vorname']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Nachname</label>
                        <input type="text" name="nachname"
                               class="form-control <?= isset($fehler_profil['nachname']) ? 'is-invalid' : '' ?>"
                               value="<?= h($p['nachname'] ?? '') ?>">
                        <?php if (isset($fehler_profil['nachname'])): ?>
                            <div class="invalid-feedback"><?= h($fehler_profil['nachname']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label">Handicap</label>
                        <input type="number" name="handicap" step="0.1" min="-10" max="54"
                               class="form-control <?= isset($fehler_profil['handicap']) ? 'is-invalid' : '' ?>"
                               value="<?= h($p['handicap'] ?? '') ?>">
                        <?php if (isset($fehler_profil['handicap'])): ?>
                            <div class="invalid-feedback"><?= h($fehler_profil['handicap']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label">Spieltempo</label>
                        <select name="spieltempo"
                                class="form-select <?= isset($fehler_profil['spieltempo']) ? 'is-invalid' : '' ?>">
                            <?php foreach ($tempos as $wert => $label): ?>
                                <option value="<?= $wert ?>"
                                    <?= ($p['spieltempo'] ?? '') === $wert ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Bemerkung <span class="text-muted small">(optional)</span></label>
                        <textarea name="bemerkung" class="form-control" rows="2"><?= h($p['bemerkung'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-success">Speichern</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Karte 2: Passwort ändern -->
    <div class="card mb-4">
        <div class="card-header fw-bold">Passwort ändern</div>
        <div class="card-body">
            <form method="post" novalidate>
                <input type="hidden" name="aktion" value="passwort">

                <div class="mb-3">
                    <label class="form-label">Aktuelles Passwort</label>
                    <input type="password" name="passwort_aktuell"
                           class="form-control <?= isset($fehler_pw['passwort_aktuell']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($fehler_pw['passwort_aktuell'])): ?>
                        <div class="invalid-feedback"><?= h($fehler_pw['passwort_aktuell']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Neues Passwort
                        <span class="text-muted small">(min. 8 Zeichen)</span>
                    </label>
                    <input type="password" name="passwort_neu"
                           class="form-control <?= isset($fehler_pw['passwort_neu']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($fehler_pw['passwort_neu'])): ?>
                        <div class="invalid-feedback"><?= h($fehler_pw['passwort_neu']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Neues Passwort bestätigen</label>
                    <input type="password" name="passwort_bestaetigung"
                           class="form-control <?= isset($fehler_pw['passwort_bestaetigung']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($fehler_pw['passwort_bestaetigung'])): ?>
                        <div class="invalid-feedback"><?= h($fehler_pw['passwort_bestaetigung']) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-warning">Passwort ändern</button>
            </form>
        </div>
    </div>

    <!-- Karte 3: Profilbild (Dummy) -->
    <div class="card mb-4 border-secondary">
        <div class="card-header fw-bold text-muted">Profilbild hochladen</div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="aktion" value="bild">
                <div class="mb-3">
                    <input type="file" name="bild" class="form-control"
                           accept="image/jpeg,image/png">
                    <div class="form-text">JPG oder PNG, max. 2 MB.</div>
                </div>
                <button type="submit" class="btn btn-secondary">Hochladen</button>
            </form>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
