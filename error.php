<?php
// =============================================================================
// TeeTimeBuddy · Fehlerseite (fehlende Berechtigung)
// Datei   : error.php
//
// Zweck   : Wird angezeigt, wenn ein eingeloggtes Mitglied eine Seite aufruft,
//           für die es keine ausreichende Berechtigung hat.
//           nurMitBerechtigung() setzt vor dem Redirect eine Flash-Meldung in
//           die Session und leitet dann hierher weiter.
//
// Ablauf  :
//   1. nurEingeloggt() stellt sicher, dass nur eingeloggte User diese Seite
//      sehen — nicht eingeloggte Besucher haben hier nichts zu suchen und
//      werden direkt zu login.php weitergeleitet.
//   2. $hat_flash merkt sich VOR dem Einbinden von flash.php, ob eine
//      Flash-Meldung vorhanden ist. flash.php löscht die Session-Variable
//      nach der Ausgabe — danach wäre die Prüfung immer false.
//   3. flash.php zeigt die Meldung aus $_SESSION['meldung'] als Bootstrap-Alert
//      an (Typ kommt aus $_SESSION['meldung_typ'], hier typischerweise 'danger').
//   4. Falls keine Flash-Meldung vorhanden ist (direkter Aufruf der Seite ohne
//      vorherigen Redirect), erscheint ein generischer Fallback-Text.
//   5. Der „← Zum Dashboard"-Button ist immer sichtbar und gibt dem User
//      einen sicheren Ausweg zurück zur Startseite.
// =============================================================================

require_once 'init.php';

// ------------------------------------------------------------
//  Seitenschutz: nur für eingeloggte Mitglieder
//
//  error.php ist ausschließlich für User gedacht, die eingeloggt
//  sind, aber nicht die nötige Berechtigung haben. Wer gar nicht
//  eingeloggt ist, wird von nurEingeloggt() sofort zu login.php
//  umgeleitet — error.php wird dann nie erreicht.
// ------------------------------------------------------------
nurEingeloggt();

// ------------------------------------------------------------
//  Flash-Prüfung VOR flash.php einbinden
//
//  flash.php liest $_SESSION['meldung'] aus und löscht sie danach
//  mit unset(). Würden wir erst flash.php einbinden und dann prüfen,
//  ob eine Meldung vorhanden war, kämen wir immer zu dem Ergebnis
//  "keine Meldung" — die Variable ist dann schon weg.
//
//  Reihenfolge ist also wichtig:
//    1. prüfen  → $hat_flash merken
//    2. ausgeben → flash.php einbinden
//    3. Fallback → nur anzeigen wenn $hat_flash false war
// ------------------------------------------------------------
$hat_flash = !empty($_SESSION['meldung']);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy — Kein Zugriff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="assets/img/logo-icon-transparent.svg">
    <link href="css/styles.css?v=3" rel="stylesheet">
</head>
<body>

    <?php require_once 'partials/navbar.php'; ?>

    <div class="container py-5" style="max-width:600px">

        <?php
        // ------------------------------------------------------------
        //  Flash-Meldung ausgeben
        //
        //  Normalfall: nurMitBerechtigung() hat $_SESSION['meldung']
        //  auf 'Du hast keine Berechtigung für diese Seite.' gesetzt
        //  und $_SESSION['meldung_typ'] auf 'danger'. flash.php liest
        //  beides aus, gibt den Bootstrap-Alert aus und ruft danach
        //  unset() auf — die Session ist danach sauber.
        // ------------------------------------------------------------
        require_once 'partials/flash.php';
        ?>

        <?php if (!$hat_flash): ?>
            <!-- ------------------------------------------------------------
                 Fallback: kein Flash vorhanden

                 Tritt auf, wenn error.php direkt im Browser aufgerufen wird,
                 ohne dass vorher ein Redirect mit Flash stattgefunden hat.
                 Zeigt eine generische Fehlermeldung statt einer leeren Seite.
            ------------------------------------------------------------ -->
            <div class="alert alert-danger">
                Ein Fehler ist aufgetreten. Du hast möglicherweise keine Berechtigung für die angeforderte Seite.
            </div>
        <?php endif; ?>

        <!-- Immer sichtbar: sicherer Ausweg zurück zum Dashboard -->
        <a href="index.php" class="btn btn-secondary mt-2">← Zum Dashboard</a>

    </div>

    <?php require_once 'partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
