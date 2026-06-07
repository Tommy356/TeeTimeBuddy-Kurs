<?php
// =============================================================================
// TeeTimeBuddy · Seed-UI
// Datei   : seed/index.php
//
// Zweck   : Entwickler-Werkzeug zum Befüllen der Datenbank mit Testdaten.
//           Darf nur von eingeloggten Mitgliedern mit 'seed'-Berechtigung
//           aufgerufen werden.
//
// ACHTUNG : Diese Seite löscht und überschreibt ALLE Daten in der Datenbank.
//           Nur in der Entwicklungsumgebung (XAMPP) verwenden —
//           niemals auf einem Produktivsystem!
//
// =============================================================================
// Seitenablauf (GET/POST-Weiche)
// =============================================================================
//
//   GET  → Bestätigungsseite
//          Zeigt einen Warnhinweis und ein Formular mit Pflicht-Checkbox.
//          Der Seed läuft noch nicht — der User muss aktiv bestätigen.
//
//   POST ohne Checkbox  → Fehlermeldung
//          Tritt auf, wenn jemand das HTML-required-Attribut der Checkbox
//          im Browser umgeht (z. B. via DevTools oder direktem POST-Request).
//          Serverseitige Absicherung: isset($_POST['bestaetigt']) prüfen.
//
//   POST mit Checkbox   → Seed ausführen, Ergebnis anzeigen
//          seed_datenbank() aus seed.php wird aufgerufen, gibt ein Log-Array
//          zurück. Jeder Eintrag hat 'status' (ok/fehler) und 'meldung'.
//
// =============================================================================
// Warum zwei Sicherheitsstufen für die Checkbox?
// =============================================================================
//
//   1. HTML  required-Attribut am <input type="checkbox">
//      → Browser verhindert das Absenden ohne Haken (clientseitig).
//        Schnell und benutzerfreundlich, aber leicht zu umgehen.
//
//   2. isset($_POST['bestaetigt']) im PHP
//      → Server prüft unabhängig vom Browser, ob die Checkbox gesendet wurde.
//        Greift auch bei direkten HTTP-Requests (z. B. curl, Postman).
//        Pflicht — clientseitige Validierung allein ist keine Sicherheit.
//
// =============================================================================

require_once __DIR__ . '/../init.php';

// ------------------------------------------------------------
//  Seitenschutz: nur für Mitglieder mit 'seed'-Berechtigung
//
//  nurMitBerechtigung() prüft zuerst ob der User überhaupt
//  eingeloggt ist (via nurEingeloggt()), dann ob 'seed' in
//  $_SESSION['berechtigungen'] enthalten ist. Bei fehlender
//  Berechtigung: Flash-Meldung setzen + Redirect zu error.php.
//  'admin' gilt als Wildcard und hat immer Zugriff.
// ------------------------------------------------------------
nurMitBerechtigung('seed');

require_once __DIR__ . '/seed.php';

// ------------------------------------------------------------
//  GET/POST-Weiche
//
//  $istPost ist true wenn das Formular abgeschickt wurde.
//  Der Seed selbst läuft nur wenn zusätzlich die Checkbox
//  gesetzt war — isset($_POST['bestaetigt']) prüft das.
// ------------------------------------------------------------
$istPost = ($_SERVER['REQUEST_METHOD'] === 'POST');

if ($istPost && isset($_POST['bestaetigt'])) {
    // --------------------------------------------------------
    //  Seed ausführen
    //
    //  seed_datenbank() (aus seed.php) spielt das Schema ein,
    //  liest data.json und befüllt alle Tabellen. Gibt ein
    //  Array von Log-Einträgen zurück:
    //    [['status' => 'ok',    'meldung' => '...'], ...]
    //    [['status' => 'fehler','meldung' => '...'], ...]
    //
    //  array_filter() isoliert alle Fehler-Einträge — so kann
    //  die Ergebnisanzeige gezielt darauf eingehen.
    // --------------------------------------------------------
    $log         = seed_datenbank();
    $fehler      = array_filter($log, fn($e) => $e['status'] === 'fehler');
    $erfolgreich = count($log) - count($fehler);
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TeeTimeBuddy · Datenbank-Seeder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body        { background: #f8f9fa; }
        .log-ok     { color: #198754; }
        .log-fehler { color: #dc3545; font-weight: 500; }
        code        { font-size: 0.85em; background: #f1f3f5; padding: 1px 5px; border-radius: 3px; }
    </style>
</head>
<body class="py-5">
<div class="container" style="max-width: 860px;">

    <h1 class="mb-1">🌱 TeeTimeBuddy &mdash; Datenbank-Seeder</h1>
    <p class="text-muted mb-4">
        Seed-Datei: <code>seed/seed.php</code> &nbsp;·&nbsp;
        Stammdaten: <code>seed/data.json</code>
    </p>

    <?php if (!$istPost): ?>

        <!-- ── Zustand 1: GET — Bestätigungsformular ────────────────────────
             Erster Aufruf der Seite. Der Seed läuft noch nicht.
             Der User sieht den Warnhinweis und muss aktiv bestätigen.
        ──────────────────────────────────────────────────────────────────── -->
        <div class="alert alert-warning">
            <h5 class="alert-heading">⚠ Achtung — Datenverlust!</h5>
            <p class="mb-0">
                Dieser Vorgang <strong>löscht alle vorhandenen Daten</strong> in der Datenbank
                und ersetzt sie durch die Testdaten aus <code>seed/data.json</code>.
                Alle manuell angelegten Mitglieder, Ankündigungen und Teilnahmen gehen verloren.
            </p>
        </div>

        <form method="post" class="card p-4">
            <div class="form-check mb-4">
                <!-- required verhindert clientseitig das Absenden ohne Haken.
                     Der Server prüft zusätzlich isset($_POST['bestaetigt']). -->
                <input class="form-check-input" type="checkbox" name="bestaetigt" id="bestaetigt" required>
                <label class="form-check-label" for="bestaetigt">
                    Ich verstehe, dass alle bestehenden Daten unwiderruflich gelöscht werden.
                </label>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger">Seed jetzt ausführen</button>
                <a href="../index.php" class="btn btn-outline-secondary">Abbrechen</a>
            </div>
        </form>

    <?php elseif ($istPost && !isset($_POST['bestaetigt'])): ?>

        <!-- ── Zustand 2: POST ohne Checkbox ────────────────────────────────
             Tritt nur auf wenn das HTML-required-Attribut umgangen wurde
             (z. B. via DevTools oder direktem HTTP-Request).
             Serverseitige Absicherung greift hier.
        ──────────────────────────────────────────────────────────────────── -->
        <div class="alert alert-danger">
            Bitte die Bestätigungs-Checkbox anhaken, bevor der Seed ausgeführt wird.
        </div>
        <a href="index.php" class="btn btn-outline-secondary">← Zurück</a>

    <?php else: ?>

        <!-- ── Zustand 3: POST mit Checkbox — Ergebnis ──────────────────────
             Seed wurde ausgeführt. $log, $fehler und $erfolgreich sind gesetzt.
             Zeigt Erfolgs- oder Fehlermeldung + vollständiges Ausführungsprotokoll.
        ──────────────────────────────────────────────────────────────────── -->
        <?php if (empty($fehler)): ?>
            <div class="alert alert-success">
                <strong>✓ Seed erfolgreich!</strong>
                <?= $erfolgreich ?> Schritte ohne Fehler abgeschlossen.
                <a href="../index.php" class="alert-link ms-2">→ Zur Startseite</a>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">
                <strong>⚠ Seed mit <?= count($fehler) ?> Fehler(n) abgeschlossen.</strong>
                Details siehe Log unten.
            </div>
        <?php endif; ?>

        <!-- Zugangsdaten-Übersicht -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">Test-Zugangsdaten</div>
            <div class="card-body">
                <p class="mb-1">Passwort für alle Accounts: <code><?= SEED_PASSWORT ?></code></p>
                <p class="mb-0 text-muted small">
                    E-Mail-Muster: <code>vorname.nachname<em>N</em>@teetimebuddy.test</code>
                    &nbsp;·&nbsp; z.B. <code>anna.berger1@teetimebuddy.test</code>
                </p>
            </div>
        </div>

        <!-- Log-Tabelle: ein Eintrag pro Seed-Schritt -->
        <h5 class="mb-2">Ausführungsprotokoll</h5>
        <table class="table table-sm table-bordered table-hover bg-white">
            <thead class="table-dark">
                <tr>
                    <th style="width: 40px">#</th>
                    <th style="width: 60px">Status</th>
                    <th>Meldung</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($log as $i => $eintrag): ?>
                <tr class="<?= $eintrag['status'] === 'fehler' ? 'table-danger' : '' ?>">
                    <td class="text-muted"><?= $i + 1 ?></td>
                    <td class="<?= $eintrag['status'] === 'ok' ? 'log-ok' : 'log-fehler' ?>">
                        <?= $eintrag['status'] === 'ok' ? '✓ ok' : '✗ Fehler' ?>
                    </td>
                    <td><?= htmlspecialchars($eintrag['meldung']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p class="text-muted small mt-3">
            ⚠ Diese Seite löscht und überschreibt alle Tabellendaten.
            Nur in der lokalen Entwicklungsumgebung (XAMPP) verwenden &mdash;
            niemals auf einem Produktivsystem!
        </p>

    <?php endif; ?>

</div>
</body>
</html>
