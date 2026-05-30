<?php
// =============================================================================
// TeeTimeBuddy · Seed-UI (Tag-3-Variante)
// Datei   : seed/index.php
//
// Tag 3  : Seed läuft direkt beim Seitenaufruf – noch kein Formular/POST.
//          Einfach aufrufen, Log lesen, fertig.
//
// TODO Tag 4 (Formulare):
//   · GET/POST-Logik einbauen
//   · Bestätigungs-Checkbox vor dem Seed verlangen
//
// TODO Tag 5 (Sessions):
//   · Flash-Meldung nach Redirect ergänzen
//   · Seitenschutz: nur für eingeloggte Admins
//
// ACHTUNG: Diese Seite löscht und überschreibt ALLE Daten in der Datenbank.
//          Nur in der Entwicklungsumgebung verwenden!
// =============================================================================

require_once __DIR__ . '/seed.php';

$log       = seed_datenbank();
$fehler    = array_filter($log, fn($e) => $e['status'] === 'fehler');
$erfolgreich = count($log) - count($fehler);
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

    <!-- Log-Tabelle -->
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

</div>
</body>
</html>
