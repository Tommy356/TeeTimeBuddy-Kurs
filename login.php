<?php
// login.php — aus /practice/05_login_demo.php übernommen
require_once 'init.php';
require_once __DIR__ . '/tools/debug.php';

// ------------------------------------------------------------
//  Guard Clause: bereits eingeloggt?
//
//  Wenn $_SESSION['mitglied_id'] bereits gesetzt ist, wurde
//  die Session in einem früheren Request befüllt — der Benutzer
//  ist schon eingeloggt. Direkt weiterleiten, Formular nicht
//  erneut anzeigen.
//
//  Diese Prüfung gehört an den Anfang jeder Login-Seite —
//  vor dem Laden von DB oder sonstigen Ressourcen.
// ------------------------------------------------------------
if (isset($_SESSION['mitglied_id'])) {
    header('Location: index.php');
    exit;
}

$istPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$email   = '';
$fehler  = '';

if ($istPost) {
    $email    = $_POST['email']    ?? '';
    $passwort = $_POST['passwort'] ?? '';

    debug_table($_POST, '$_POST');

    $stmt = $pdo->prepare(
        'SELECT id, vorname, nachname, passwort_hash, club_id, berechtigungen, profilbild_pfad
           FROM mitglieder
          WHERE email = :email'
    );
    $stmt->execute([':email' => $email]);
    $mitglied = $stmt->fetch();

    if ($mitglied && password_verify($passwort, $mitglied['passwort_hash'])) {

        // ------------------------------------------------------------
        //  Session befüllen — nur das Nötigste
        //
        //  Faustregel: Nur Werte in die Session, die auf jeder Seite
        //  gebraucht werden — z.B. für die Navbar oder Zugriffsprüfungen.
        //  Alles andere bei Bedarf frisch aus der DB lesen.
        //
        //  Niemals das Passwort oder den Hash in die Session schreiben!
        //  ============================================================
        //
        //  Nach dem Befüllen: header('Location: ...') + exit.
        //  Das ist das PRG-Pattern (Post → Redirect → Get):
        //    - Verhindert, dass F5 den Login-POST wiederholt
        //    - Die Zielseite bekommt einen sauberen GET-Request
        //    - exit ist Pflicht — ohne exit läuft der Code weiter,
        //      auch wenn der Browser bereits umgeleitet wird
        // ------------------------------------------------------------

        session_regenerate_id(true); // Session-Fixation verhindern

        $_SESSION['mitglied_id']      = $mitglied['id'];
        $_SESSION['club_id']          = $mitglied['club_id'];
        $_SESSION['vorname']          = $mitglied['vorname'];
        $_SESSION['nachname']         = $mitglied['nachname'];
        $_SESSION['berechtigungen']   = $mitglied['berechtigungen'];
        $_SESSION['profilbild_pfad']  = $mitglied['profilbild_pfad'];

        header('Location: index.php');
        exit;
    } else {
        $fehler = 'E-Mail oder Passwort falsch.'; // bewusst vage!
    }
}
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy - Login</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="assets/img/logo-icon-transparent.svg">
    <link href="css/styles.css?v=3" rel="stylesheet">
</head>

<body>

    <!-- Navigation -->
    <?php require_once 'partials/navbar.php'; ?>

    <div class="container py-4" style="max-width:480px">

        <div class="text-center mb-4">
            <img src="assets/img/logo-stacked-transparent.svg"
                 alt="TeeTimeBuddy"
                 style="max-width:180px; width:100%; height:auto;">
        </div>

        <h4 class="mb-1">Login — Bitte anmelden</h4>
        <p class="text-muted small mb-4">
            Bitte mit eMail und Passwort anmelden, um Zugriff auf die geschützten Bereiche zu erhalten.
        </p>

        <?php require_once 'partials/flash.php'; ?>

        <?php if ($fehler): ?>
            <div class="alert alert-danger"><?= h($fehler) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">E-Mail</label>
                <input type="email" name="email" class="form-control"
                    placeholder="z.B. anna@golfclub.de"
                    value="<?= h($email) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Passwort</label>
                <input type="password" name="passwort" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary w-100">Einloggen</button>
        </form>

    </div>

    <?php require_once 'partials/footer.php'; ?>
</body>

</html>