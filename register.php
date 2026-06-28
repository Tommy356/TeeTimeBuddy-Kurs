<?php
require_once 'init.php';

// ── Clubs für Dropdown laden ──────────────────────────────────────────────────
$clubs = $pdo->query('SELECT id, name FROM golfclubs ORDER BY name')->fetchAll();

// ── POST-Weiche ───────────────────────────────────────────────────────────────
$istPost = ($_SERVER['REQUEST_METHOD'] === 'POST');

$vorname  = '';
$nachname = '';
$email    = '';
$club_id  = '';
$fehler   = [];

if ($istPost) {
    $vorname      = trim($_POST['vorname']      ?? '');
    $nachname     = trim($_POST['nachname']     ?? '');
    $email        = trim($_POST['email']        ?? '');
    $club_id      = $_POST['club_id']           ?? '';
    $passwort     = $_POST['passwort']          ?? '';   // kein trim() bei Passwörtern!
    $passwort_wdh = $_POST['passwort_wdh']      ?? '';

    // ── Validierung ───────────────────────────────────────────────────────────
    if ($vorname === '')
        $fehler['vorname']  = 'Vorname darf nicht leer sein.';

    if ($nachname === '')
        $fehler['nachname'] = 'Nachname darf nicht leer sein.';

    if ($email === '') {
        $fehler['email'] = 'E-Mail-Adresse darf nicht leer sein.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fehler['email'] = 'Bitte eine gültige E-Mail-Adresse eingeben.';
    } else {
        $check = $pdo->prepare('SELECT id FROM mitglieder WHERE email = :email');
        $check->execute([':email' => $email]);
        if ($check->fetch())
            $fehler['email'] = 'Diese E-Mail-Adresse kann nicht verwendet werden.';
    }

    $bekannte_ids = array_column($clubs, 'id');
    if ($club_id === '') {
        $fehler['club_id'] = 'Bitte einen Golfclub auswählen.';
    } elseif (!in_array((int)$club_id, $bekannte_ids)) {
        $fehler['club_id'] = 'Ungültiger Club.';
    }

    if (strlen($passwort) < 8)
        $fehler['passwort']     = 'Passwort muss mindestens 8 Zeichen lang sein.';

    if ($passwort !== $passwort_wdh)
        $fehler['passwort_wdh'] = 'Passwörter stimmen nicht überein.';

    // ── Speichern wenn keine Fehler ───────────────────────────────────────────
    if (empty($fehler)) {
        $stmt = $pdo->prepare(
            'INSERT INTO mitglieder
                (club_id, vorname, nachname, email, passwort_hash,
                 handicap, spieltempo, berechtigungen)
             VALUES
                (:club_id, :vorname, :nachname, :email, :passwort_hash,
                 0, :spieltempo, :berechtigungen)'
        );
        $stmt->execute([
            ':club_id'        => (int)$club_id,
            ':vorname'        => $vorname,
            ':nachname'       => $nachname,
            ':email'          => $email,
            ':passwort_hash'  => password_hash($passwort, PASSWORD_DEFAULT),
            ':spieltempo'     => 'normal',
            ':berechtigungen' => 'join,post',
        ]);

        $_SESSION['meldung']     = 'Registrierung erfolgreich — bitte anmelden.';
        $_SESSION['meldung_typ'] = 'success';
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy — Registrierung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="assets/img/logo-icon-transparent.svg">
    <link href="css/styles.css?v=2" rel="stylesheet">
</head>
<body>

<?php require_once 'partials/navbar.php'; ?>

<div class="container mt-4" style="max-width:540px">
    <h1 class="h4 mb-4">Registrierung</h1>

    <?php require_once 'partials/flash.php'; ?>

    <?php if ($istPost && !empty($fehler)): ?>
        <div class="alert alert-danger">
            <strong>Bitte folgende Fehler korrigieren:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($fehler as $f): ?>
                    <li><?= h($f) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="">

        <div class="row g-3 mb-3">
            <div class="col">
                <label for="vorname" class="form-label fw-bold">Vorname *</label>
                <input type="text"
                       class="form-control <?= isset($fehler['vorname']) ? 'is-invalid' : '' ?>"
                       id="vorname" name="vorname"
                       value="<?= h($vorname) ?>"
                       placeholder="z.B. Anna">
                <?php if (isset($fehler['vorname'])): ?>
                    <div class="invalid-feedback"><?= h($fehler['vorname']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col">
                <label for="nachname" class="form-label fw-bold">Nachname *</label>
                <input type="text"
                       class="form-control <?= isset($fehler['nachname']) ? 'is-invalid' : '' ?>"
                       id="nachname" name="nachname"
                       value="<?= h($nachname) ?>"
                       placeholder="z.B. Müller">
                <?php if (isset($fehler['nachname'])): ?>
                    <div class="invalid-feedback"><?= h($fehler['nachname']) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-bold">E-Mail-Adresse *</label>
            <input type="email"
                   class="form-control <?= isset($fehler['email']) ? 'is-invalid' : '' ?>"
                   id="email" name="email"
                   value="<?= h($email) ?>"
                   placeholder="z.B. anna@golfclub.de">
            <?php if (isset($fehler['email'])): ?>
                <div class="invalid-feedback"><?= h($fehler['email']) ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="club_id" class="form-label fw-bold">Golfclub *</label>
            <select class="form-select <?= isset($fehler['club_id']) ? 'is-invalid' : '' ?>"
                    id="club_id" name="club_id">
                <option value="">— bitte wählen —</option>
                <?php foreach ($clubs as $club): ?>
                    <option value="<?= $club['id'] ?>"
                        <?= $club_id == $club['id'] ? 'selected' : '' ?>>
                        <?= h($club['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($fehler['club_id'])): ?>
                <div class="invalid-feedback"><?= h($fehler['club_id']) ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="passwort" class="form-label fw-bold">
                Passwort * <span class="text-muted fw-normal">(mind. 8 Zeichen)</span>
            </label>
            <input type="password"
                   class="form-control <?= isset($fehler['passwort']) ? 'is-invalid' : '' ?>"
                   id="passwort" name="passwort">
            <?php if (isset($fehler['passwort'])): ?>
                <div class="invalid-feedback"><?= h($fehler['passwort']) ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-4">
            <label for="passwort_wdh" class="form-label fw-bold">Passwort wiederholen *</label>
            <input type="password"
                   class="form-control <?= isset($fehler['passwort_wdh']) ? 'is-invalid' : '' ?>"
                   id="passwort_wdh" name="passwort_wdh">
            <?php if (isset($fehler['passwort_wdh'])): ?>
                <div class="invalid-feedback"><?= h($fehler['passwort_wdh']) ?></div>
            <?php endif; ?>
        </div>

        <p class="small text-muted">* Pflichtfelder</p>

        <p class="small text-muted">
            Mit der Registrierung bestätigst du, unsere
            <a href="<?= BASE_URL ?>/datenschutz.php">Datenschutzerklärung</a> gelesen zu haben.
        </p>

        <button type="submit" class="btn btn-primary w-100">Registrieren</button>

        <p class="text-center mt-3 small">
            Bereits Mitglied? <a href="login.php">Zum Login</a>
        </p>

    </form>
</div>

<?php require_once 'partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
