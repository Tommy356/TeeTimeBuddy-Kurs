<?php
// =============================================================
//  TeeTimeBuddy · Werkbank · Tag 4
//  Datei   : practice/post_demo.php
//  Zweck   : POST-Formular demonstrieren — wie Formulardaten
//            NICHT in der URL landen, wie PHP sie ausliest,
//            und warum POST für schreibende Aktionen verwendet
//            wird.
//
//  WERKBANK-DATEI — gehört nicht ins Projektverzeichnis.
//  Nur zum Verstehen und Ausprobieren.
//
//  Direkter Vergleich mit get_demo.php:
//    GET  → Werte sichtbar in der URL   → für Filter, Suche
//    POST → Werte im HTTP-Body versteckt → für Formulare,
//            die Daten ändern (Registrierung, Login, ...)
//
//  Aufruf: http://localhost/teetimebuddy/practice/post_demo.php
// =============================================================

// ------------------------------------------------------------
//  Schritt 1: Wurde das Formular per POST abgeschickt?
//
//  $_SERVER['REQUEST_METHOD'] enthält die HTTP-Methode des
//  aktuellen Requests: 'GET' beim normalen Seitenaufruf,
//  'POST' nach dem Absenden eines POST-Formulars.
//
//  Das ist die Standard-Weiche für POST-Seiten:
//    - Erster Aufruf      → REQUEST_METHOD = 'GET' → Formular zeigen
//    - Nach dem Absenden  → REQUEST_METHOD = 'POST' → Daten verarbeiten
// ------------------------------------------------------------
$istPost = ($_SERVER['REQUEST_METHOD'] === 'POST');

// ------------------------------------------------------------
//  Schritt 2: POST-Daten lesen (nur wenn Formular abgeschickt)
//
//  $_POST funktioniert genau wie $_GET — assoziatives Array,
//  Null-Koaleszenz-Operator für fehlende Felder.
//  Der Unterschied: die Werte stehen NICHT in der URL.
// ------------------------------------------------------------
$vorname  = '';
$nachname = '';
$email    = '';

if ($istPost) {
    $vorname  = $_POST['vorname']  ?? '';
    $nachname = $_POST['nachname'] ?? '';
    $email    = $_POST['email']    ?? '';
}

// ------------------------------------------------------------
//  Schritt 3: Einfache Validierung — reines Demonstrationsbeispiel
//
//  Ausführliche Validierung kommt bei registrierung.php.
//  Hier nur das Grundprinzip: Fehler sammeln, dann prüfen.
// ------------------------------------------------------------
$fehler = [];

if ($istPost) {
    if (empty(trim($vorname))) {
        $fehler[] = 'Vorname darf nicht leer sein.';
    }
    if (empty(trim($nachname))) {
        $fehler[] = 'Nachname darf nicht leer sein.';
    }
    if (empty(trim($email)) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // filter_var() mit FILTER_VALIDATE_EMAIL prüft das E-Mail-Format.
        // Gibt false zurück wenn ungültig, den Wert selbst wenn gültig.
        $fehler[] = 'Bitte eine gültige E-Mail-Adresse eingeben.';
    }
}

$erfolg = $istPost && empty($fehler);

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Werkbank · POST-Demo · Tag 4</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="py-5">
<div class="container" style="max-width: 700px;">

<h1 class="h5 border-bottom border-primary pb-2 mb-4">Werkbank · POST-Formular · Tag 4</h1>

<!-- ===========================================================
     FEHLERMELDUNGEN — nur anzeigen wenn Fehler vorliegen
     Kommen VOR dem Formular, damit der Nutzer sie sofort sieht.
     =========================================================== -->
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

<!-- ===========================================================
     DAS FORMULAR — nur anzeigen wenn kein Erfolg
     Nach erfolgreichem Absenden würden wir in der Praxis
     mit header('Location: ...') weiterleiten (→ B7 in der
     Feature-Liste). Hier zeigen wir stattdessen die Erfolgs-Box.
     =========================================================== -->
<?php if (!$erfolg): ?>

<form method="post" action="">
    <!--
        method="post" → Daten gehen als HTTP-Body, NICHT in die URL.
        action=""     → sendet an dieselbe Datei.

        Wichtig: Es gibt kein "sticky" über die URL wie bei GET.
        Sticky Forms bei POST funktionieren über PHP-Variablen
        in den value-Attributen — genau wie hier unten.
    -->

    <div class="mb-3">
        <label for="vorname" class="form-label fw-bold">Vorname *</label>
        <input type="text"
               class="form-control <?= (!empty($fehler) && empty(trim($vorname))) ? 'is-invalid' : '' ?>"
               id="vorname"
               name="vorname"
               placeholder="z.B. Anna"
               value="<?= htmlspecialchars($vorname) ?>">
        <!--
            Sticky Form: $vorname enthält den zuletzt eingetippten Wert.
            Bei GET würde dieser aus $_GET kommen — bei POST aus $_POST,
            den wir oben in $vorname gespeichert haben.

            is-invalid setzt einen roten Rahmen wenn das Feld
            leer war und ein Fehler vorliegt.
        -->
    </div>

    <div class="mb-3">
        <label for="nachname" class="form-label fw-bold">Nachname *</label>
        <input type="text"
               class="form-control <?= (!empty($fehler) && empty(trim($nachname))) ? 'is-invalid' : '' ?>"
               id="nachname"
               name="nachname"
               placeholder="z.B. Müller"
               value="<?= htmlspecialchars($nachname) ?>">
    </div>

    <div class="mb-3">
        <label for="email" class="form-label fw-bold">E-Mail-Adresse *</label>
        <input type="email"
               class="form-control <?= (!empty($fehler) && !filter_var($email, FILTER_VALIDATE_EMAIL)) ? 'is-invalid' : '' ?>"
               id="email"
               name="email"
               placeholder="z.B. anna@golfclub.de"
               value="<?= htmlspecialchars($email) ?>">
        <!--
            type="email" aktiviert die Browser-eigene Validierung —
            zusätzlich prüfen wir serverseitig mit filter_var().
            Warum beides? Browser-Validierung kann umgangen werden
            (z.B. Curl, Postman) — serverseitig ist Pflicht.
        -->
    </div>

    <p class="small text-muted">* Pflichtfelder</p>

    <button type="submit" class="btn btn-primary">Absenden</button>
</form>

<?php else: ?>
<!-- ===========================================================
     ERFOLGS-BOX
     In der Praxis: header('Location: index.php') statt dieser Box.
     Das verhindert, dass F5 das Formular erneut abschickt
     (Post-Redirect-Get-Pattern — kommt bei registrierung.php).
     =========================================================== -->
    <div class="alert alert-success mt-3">
        <h2 class="h6 alert-heading">✅ Formular erfolgreich verarbeitet</h2>
        <p>PHP hat folgende Daten empfangen:</p>
        <pre class="bg-dark text-light p-3 rounded small"><?= htmlspecialchars(print_r([
            'vorname'  => $vorname,
            'nachname' => $nachname,
            'email'    => $email,
        ], true)) ?></pre>
        <p class="mt-2 mb-0 small">
            In <code>registrierung.php</code> würde hier der INSERT in die
            Datenbank folgen — und danach ein Redirect auf index.php.
        </p>
    </div>

    <a href="post_demo.php" class="btn btn-outline-secondary btn-sm mt-2">← Zurück zum Formular</a>

<?php endif; ?>

<!-- ===========================================================
     ERKLÄR-BOX — GET vs. POST Vergleich
     =========================================================== -->
<div class="alert alert-info mt-4">
    <strong>GET vs. POST — der entscheidende Unterschied</strong>

    <div class="row g-3 mt-1">
        <div class="col">
            <div class="bg-warning-subtle border border-warning rounded p-3 small h-100">
                <strong class="d-block mb-2">GET (get_demo.php)</strong>
                Werte sichtbar in der URL<br>
                <code>?name=Anna&loch=18</code><br><br>
                ✓ Lesezeichen möglich<br>
                ✓ Zurück-Button funktioniert<br>
                ✗ Nicht für Passwörter
            </div>
        </div>
        <div class="col">
            <div class="bg-primary-subtle border border-primary rounded p-3 small h-100">
                <strong class="d-block mb-2">POST (diese Datei)</strong>
                Werte im HTTP-Body<br>
                URL bleibt unverändert<br><br>
                ✓ Für Passwörter geeignet<br>
                ✓ Größere Datenmengen<br>
                ✗ F5 = erneutes Absenden
            </div>
        </div>
    </div>

    <p class="mt-3 mb-0">
        <strong>Faustregel:</strong><br>
        <code>GET</code> = Daten <em>lesen</em> / filtern (index.php, angebote.php)<br>
        <code>POST</code> = Daten <em>schreiben</em> (registrierung.php, login.php, ...)
    </p>

    <?php if ($istPost): ?>
    <p class="mt-3 mb-0">
        <strong>Schau in die Browser-Entwicklertools:</strong><br>
        Network-Tab → diese Anfrage anklicken → „Request" oder „Payload" —
        dort siehst du die POST-Daten im HTTP-Body. In der URL steht nichts.
    </p>
    <?php endif; ?>
</div>

</div>
</body>
</html>
