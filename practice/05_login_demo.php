<?php
// =============================================================
//  TeeTimeBuddy · Werkbank · Tag 5
//  Datei   : practice/login_demo/05_login_demo.php
//  Zweck   : B5 — Session befüllen + Redirect nach user_demo.php.
//            Die vollständige Login-Logik: Formular → DB →
//            password_verify() → $_SESSION → header(Location).
//
//  WERKBANK-DATEI — gehört nicht ins Projektverzeichnis.
//
//  Aufruf: http://localhost/teetimebuddy/practice/login_demo/05_login_demo.php
// =============================================================

session_start();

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
    header('Location: user_demo.php');
    exit;
}

require_once __DIR__ . '/../db/db.php';
require_once __DIR__ . '/../tools/debug.php';

$istPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$email   = '';
$fehler  = '';

if ($istPost) {
    $email    = $_POST['email']    ?? '';
    $passwort = $_POST['passwort'] ?? '';

    debug_table($_POST, '$_POST');

    $stmt = $pdo->prepare(
        'SELECT id, vorname, nachname, passwort_hash, berechtigungen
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
        $_SESSION['mitglied_id']    = $mitglied['id'];
        $_SESSION['vorname']        = $mitglied['vorname'];
        $_SESSION['nachname']       = $mitglied['nachname'];
        $_SESSION['berechtigungen'] = $mitglied['berechtigungen'];

        header('Location: user_demo.php');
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
    <title>Login-Demo · Werkbank Tag 5</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/styles.css?v=2">
</head>
<body>

<nav class="navbar navbar-dark" style="background-color:#1a4a35">
    <div class="container">
        <span class="navbar-brand">
            <span class="brand-teetime">TeeTime</span><span class="brand-buddy">Buddy</span>
        </span>
        <span class="text-white-50 small">Werkbank · Tag 5 · 05_login_demo.php</span>
    </div>
</nav>

<div class="container py-4" style="max-width:480px">

    <h4 class="mb-1">Login — B5: Session + Redirect</h4>
    <p class="text-muted small mb-4">
        Vollständiger Login: Bei Erfolg wird <code>$_SESSION</code> befüllt
        und auf <code>user_demo.php</code> weitergeleitet.
    </p>

    <?php if ($fehler): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($fehler) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">E-Mail</label>
            <input type="email" name="email" class="form-control"
                   placeholder="z.B. anna@golfclub.de"
                   value="<?= htmlspecialchars($email) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Passwort</label>
            <input type="password" name="passwort" class="form-control">
        </div>
        <button type="submit" class="btn btn-success w-100">Einloggen</button>
    </form>

</div>

<footer class="text-center text-muted small py-3 border-top">
    Interaktive Gestaltung von Webseiten mit Datenbankanbindung · Tag 5
</footer>

</body>
</html>
