<?php
// =============================================================
//  TeeTimeBuddy – Login
//  Datei   : login.php
//  Zweck   : Zeigt das Login-Formular und verarbeitet die
//            Anmeldung per E-Mail + Passwort.
//
//  Lernziele (Kursplan):
//    Tag 4  – Formularverarbeitung mit POST
//    Tag 5  – session_start(), $_SESSION, Weiterleitung
//    Tag 6  – SELECT-Abfrage mit PDO
//    Tag 8  – password_verify(), keine Klartextpasswörter
// =============================================================

session_start();

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// -------------------------------------------------------------
//  Bereits eingeloggt? → Direkt zur Startseite
// -------------------------------------------------------------
if (istEingeloggt()) {
    header('Location: index.php');
    exit;
}

// -------------------------------------------------------------
//  Hinweis aus URL auslesen (z.B. von nurEingeloggt())
//  Beispiel: login.php?hinweis=bitte_einloggen
// -------------------------------------------------------------
$hinweisTexte = [
    'bitte_einloggen' => 'Bitte zuerst anmelden.',
    'abgemeldet'      => 'Du wurdest erfolgreich abgemeldet.',
];
$hinweis = $hinweisTexte[get('hinweis')] ?? '';

// -------------------------------------------------------------
//  Formularverarbeitung (nur bei POST)
// -------------------------------------------------------------
$fehler = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = post('email');
    $passwort = post('passwort');

    // Basale Eingabeprüfung
    if ($email === '' || $passwort === '') {
        $fehler = 'Bitte E-Mail und Passwort eingeben.';

    } elseif (!istGueltigeEmail($email)) {
        $fehler = 'Bitte eine gültige E-Mail-Adresse eingeben.';

    } else {
        // -----------------------------------------------------
        //  Mitglied in der DB suchen
        //  Wichtig: Prepared Statement – nie direkt interpolieren!
        //  Wir laden den Hash und prüfen ihn mit password_verify().
        //  So erfährt ein Angreifer nicht, ob die E-Mail existiert
        //  (gleiche Fehlermeldung für falsche E-Mail UND falsches PW).
        // -----------------------------------------------------
        $stmt = $pdo->prepare("
            SELECT id, vorname, nachname, passwort_hash, handicap, spieltempo, profilbild_pfad
            FROM   mitglieder
            WHERE  email = :email
            LIMIT  1
        ");
        $stmt->execute([':email' => $email]);
        $mitglied = $stmt->fetch();

        if ($mitglied && password_verify($passwort, $mitglied['passwort_hash'])) {
            // -------------------------------------------------
            //  Login erfolgreich – Session befüllen
            //  Session-ID neu generieren: verhindert
            //  Session-Fixation-Angriffe (Tag 8).
            // -------------------------------------------------
            session_regenerate_id(true);

            $_SESSION['mitglied_id']    = (int) $mitglied['id'];
            $_SESSION['vorname']        = $mitglied['vorname'];
            $_SESSION['nachname']       = $mitglied['nachname'];
            $_SESSION['handicap']       = $mitglied['handicap'];
            $_SESSION['spieltempo']     = $mitglied['spieltempo'];
            $_SESSION['profilbild_pfad']= $mitglied['profilbild_pfad'];

            // Zur Startseite weiterleiten
            header('Location: index.php');
            exit;

        } else {
            // Bewusst vage: gibt nicht preis, ob E-Mail oder PW falsch
            $fehler = 'E-Mail oder Passwort ist nicht korrekt.';

            // Kurze Verzögerung erschwert Brute-Force-Angriffe
            // (im Unterricht erklären: kein Ersatz für Rate-Limiting)
            sleep(1);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy – Anmelden</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="logo">Tee<span>Time</span>Buddy ⛳</div>
    <nav class="site-nav">
        <a href="index.php">Spielliste</a>
        <a href="login.php" class="aktiv">Anmelden</a>
        <a href="registrierung.php">Registrieren</a>
    </nav>
</header>

<main class="container">

    <h1 class="seiten-titel">Anmelden</h1>

    <?php if ($hinweis !== ''): ?>
        <div class="meldung meldung-info"><?= h($hinweis) ?></div>
    <?php endif; ?>

    <?php if ($fehler !== ''): ?>
        <div class="meldung meldung-fehler"><?= h($fehler) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" class="formular">

        <div class="form-gruppe">
            <label for="email">E-Mail-Adresse</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= h(post('email')) ?>"
                autocomplete="email"
                required
                autofocus
            >
        </div>

        <div class="form-gruppe">
            <label for="passwort">Passwort</label>
            <input
                type="password"
                id="passwort"
                name="passwort"
                autocomplete="current-password"
                required
            >
        </div>

        <div class="mt-m">
            <button type="submit" class="btn btn-primaer">Anmelden</button>
        </div>

        <p class="mt-m text-klein text-leise">
            Noch kein Konto?
            <a href="registrierung.php">Jetzt registrieren</a>
        </p>

        <p class="mt-m text-klein text-leise">
            Testaccounts: alle Passwörter sind <strong>test1234</strong><br>
            z.B. <strong>lena.brinkmann@example.de</strong>
        </p>

    </form>

</main>

<footer class="site-footer">
    TeeTimeBuddy &middot; <?= date('Y') ?> &middot; Golfclub Hösel e.V.
</footer>

</body>
</html>