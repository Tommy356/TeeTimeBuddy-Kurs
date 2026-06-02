<?php
// =============================================================================
// TeeTimeBuddy · Registrierung
// Datei   : register.php
// =============================================================================

require_once 'config.php';
require_once 'db/db.php';

// ── Clubs für Dropdown laden ──────────────────────────────────────────────────
$clubs = $pdo->query('SELECT id, name FROM golfclubs ORDER BY name')->fetchAll();

// ── POST-Weiche ───────────────────────────────────────────────────────────────
$istPost = ($_SERVER['REQUEST_METHOD'] === 'POST');

// Sticky-Form-Variablen (Passwort-Felder nie sticky)
$vorname   = '';
$nachname  = '';
$email     = '';
$fehler    = [];

if ($istPost) {
    $vorname  = trim($_POST['vorname']  ?? '');
    $nachname = trim($_POST['nachname'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $passwort = $_POST['passwort']      ?? '';
    $passwort_wdh = $_POST['passwort_wdh'] ?? '';

    // ── Validierung ───────────────────────────────────────────────────────────
    if ($vorname === '') {
        $fehler['vorname'] = 'Vorname darf nicht leer sein.';
    }
    if ($nachname === '') {
        $fehler['nachname'] = 'Nachname darf nicht leer sein.';
    }
    if ($email === '') {
        $fehler['email'] = 'E-Mail-Adresse darf nicht leer sein.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fehler['email'] = 'Bitte eine gültige E-Mail-Adresse eingeben.';
    } else {
        // Prüfen ob E-Mail bereits vergeben
        $check = $pdo->prepare('SELECT id FROM mitglieder WHERE email = :email');
        $check->execute([':email' => $email]);
        if ($check->fetch()) {
            $fehler['email'] = 'Diese E-Mail-Adresse ist bereits registriert.';
        }
    }
    if (strlen($passwort) < 8) {
        $fehler['passwort'] = 'Passwort muss mindestens 8 Zeichen lang sein.';
    }
    if ($passwort !== $passwort_wdh) {
        $fehler['passwort_wdh'] = 'Passwörter stimmen nicht überein.';
    }

    // ── Speichern wenn keine Fehler ───────────────────────────────────────────
    // kommt später - für jetzt einfach zur login-seite umleiten ...
    if (empty($fehler)) {
        header('Location: login.php');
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
    <link href="css/styles.css?v=2" rel="stylesheet">
</head>

<body>

    <?php require_once 'partials/navbar.php'; ?>

    <div class="container mt-4" style="max-width: 540px;">
        <h1 class="h4 mb-4">Registrierung</h1>

        <?php if ($istPost && !empty($fehler)): ?>
            <div class="alert alert-danger">
                <strong>Bitte folgende Fehler korrigieren:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach ($fehler as $f): ?>
                        <li><?= htmlspecialchars($f) ?></li>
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
                        value="<?= htmlspecialchars($vorname) ?>"
                        placeholder="z.B. Anna">
                </div>
                <div class="col">
                    <label for="nachname" class="form-label fw-bold">Nachname *</label>
                    <input type="text"
                        class="form-control <?= isset($fehler['nachname']) ? 'is-invalid' : '' ?>"
                        id="nachname" name="nachname"
                        value="<?= htmlspecialchars($nachname) ?>"
                        placeholder="z.B. Müller">
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-bold">E-Mail-Adresse *</label>
                <input type="email"
                    class="form-control <?= isset($fehler['email']) ? 'is-invalid' : '' ?>"
                    id="email" name="email"
                    value="<?= htmlspecialchars($email) ?>"
                    placeholder="z.B. anna@golfclub.de">
            </div>

            <div class="mb-3">
                <label for="passwort" class="form-label fw-bold">Passwort * <span class="text-muted fw-normal">(mind. 8 Zeichen)</span></label>
                <input type="password"
                    class="form-control <?= isset($fehler['passwort']) ? 'is-invalid' : '' ?>"
                    id="passwort" name="passwort">
            </div>

            <div class="mb-4">
                <label for="passwort_wdh" class="form-label fw-bold">Passwort wiederholen *</label>
                <input type="password"
                    class="form-control <?= isset($fehler['passwort_wdh']) ? 'is-invalid' : '' ?>"
                    id="passwort_wdh" name="passwort_wdh">
            </div>

            <p class="small text-muted">* Pflichtfelder</p>

            <button type="submit" class="btn btn-success w-100">Registrieren</button>

            <p class="text-center mt-3 small">
                Bereits Mitglied? <a href="login.php">Zum Login</a>
            </p>

        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>