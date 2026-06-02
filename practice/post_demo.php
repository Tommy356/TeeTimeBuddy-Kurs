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
    <title>Werkbank · POST-Demo · Tag 4</title>
    <style>
        /* ---- Layout (identisch zu get_demo.php) ---- */
        body        { font-family: sans-serif; max-width: 700px;
                      margin: 40px auto; padding: 0 20px; }
        h1          { font-size: 1.3rem; border-bottom: 2px solid #1e3a5f;
                      padding-bottom: 8px; }
        label       { display: block; margin-top: 14px;
                      font-weight: bold; font-size: 0.9rem; }
        input       { width: 100%; padding: 7px 10px;
                      margin-top: 4px; font-size: 1rem;
                      border: 1px solid #ccc; border-radius: 4px;
                      box-sizing: border-box; }
        input.fehler { border-color: #dc2626; background: #fef2f2; }
        button      { margin-top: 18px; padding: 9px 24px;
                      background: #1e3a5f; color: white;
                      border: none; border-radius: 4px;
                      font-size: 1rem; cursor: pointer; }
        button:hover { background: #0f2240; }

        /* ---- Fehlermeldungen ---- */
        .fehler-liste { background: #fef2f2; border-left: 4px solid #dc2626;
                        padding: 12px 16px; border-radius: 4px;
                        margin-top: 16px; font-size: 0.9rem; color: #991b1b; }
        .fehler-liste ul { margin: 6px 0 0; padding-left: 18px; }

        /* ---- Erfolgs-Box ---- */
        .erfolg     { background: #f0fdf4; border-left: 4px solid #16a34a;
                      padding: 16px 20px; border-radius: 4px; margin-top: 24px; }
        .erfolg h2  { margin: 0 0 12px; font-size: 1rem; color: #16a34a; }

        /* ---- Debug / Ergebnis ---- */
        pre         { background: #1e293b; color: #e2e8f0;
                      padding: 14px; border-radius: 4px;
                      overflow-x: auto; font-size: 0.85rem;
                      line-height: 1.6; margin: 8px 0 0; }

        /* ---- Erklär-Box ---- */
        .erklaerung { background: #eff6ff; border-left: 4px solid #3b82f6;
                      padding: 14px 18px; border-radius: 4px;
                      margin-top: 24px; font-size: 0.9rem; }
        .erklaerung code { background: #bfdbfe; padding: 1px 5px;
                           border-radius: 3px; font-size: 0.85rem; }
        .vergleich  { display: grid; grid-template-columns: 1fr 1fr;
                      gap: 12px; margin-top: 12px; }
        .vergleich div { padding: 10px 12px; border-radius: 4px;
                         font-size: 0.85rem; }
        .get-box    { background: #fef9c3; border: 1px solid #fde047; }
        .post-box   { background: #dbeafe; border: 1px solid #93c5fd; }
        .vergleich strong { display: block; margin-bottom: 4px; }
    </style>
</head>
<body>

<h1>Werkbank · POST-Formular · Tag 4</h1>

<!-- ===========================================================
     FEHLERMELDUNGEN — nur anzeigen wenn Fehler vorliegen
     Kommen VOR dem Formular, damit der Nutzer sie sofort sieht.
     =========================================================== -->
<?php if ($istPost && !empty($fehler)): ?>
    <div class="fehler-liste">
        <strong>Bitte folgende Fehler korrigieren:</strong>
        <ul>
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

    <label for="vorname">Vorname *</label>
    <input type="text"
           id="vorname"
           name="vorname"
           placeholder="z.B. Anna"
           class="<?= (!empty($fehler) && empty(trim($vorname))) ? 'fehler' : '' ?>"
           value="<?= htmlspecialchars($vorname) ?>">
    <!--
        Sticky Form: $vorname enthält den zuletzt eingetippten Wert.
        Bei GET würde dieser aus $_GET kommen — bei POST aus $_POST,
        den wir oben in $vorname gespeichert haben.

        class="fehler" setzt einen roten Rahmen wenn das Feld
        leer war und ein Fehler vorliegt.
    -->

    <label for="nachname">Nachname *</label>
    <input type="text"
           id="nachname"
           name="nachname"
           placeholder="z.B. Müller"
           class="<?= (!empty($fehler) && empty(trim($nachname))) ? 'fehler' : '' ?>"
           value="<?= htmlspecialchars($nachname) ?>">

    <label for="email">E-Mail-Adresse *</label>
    <input type="email"
           id="email"
           name="email"
           placeholder="z.B. anna@golfclub.de"
           class="<?= (!empty($fehler) && !filter_var($email, FILTER_VALIDATE_EMAIL)) ? 'fehler' : '' ?>"
           value="<?= htmlspecialchars($email) ?>">
    <!--
        type="email" aktiviert die Browser-eigene Validierung —
        zusätzlich prüfen wir serverseitig mit filter_var().
        Warum beides? Browser-Validierung kann umgangen werden
        (z.B. Curl, Postman) — serverseitig ist Pflicht.
    -->

    <p style="font-size: 0.8rem; color: #666; margin-top: 8px;">* Pflichtfelder</p>

    <button type="submit">Absenden</button>
</form>

<?php else: ?>
<!-- ===========================================================
     ERFOLGS-BOX
     In der Praxis: header('Location: index.php') statt dieser Box.
     Das verhindert, dass F5 das Formular erneut abschickt
     (Post-Redirect-Get-Pattern — kommt bei registrierung.php).
     =========================================================== -->
    <div class="erfolg">
        <h2>✅ Formular erfolgreich verarbeitet</h2>
        <p>PHP hat folgende Daten empfangen:</p>
        <pre><?= htmlspecialchars(print_r([
            'vorname'  => $vorname,
            'nachname' => $nachname,
            'email'    => $email,
        ], true)) ?></pre>
        <p style="margin-top:12px; font-size:0.9rem; color:#166534;">
            In <code>registrierung.php</code> würde hier der INSERT in die
            Datenbank folgen — und danach ein Redirect auf index.php.
        </p>
    </div>

    <div style="margin-top: 12px;">
        <a href="post_demo.php">← Zurück zum Formular</a>
    </div>

<?php endif; ?>

<!-- ===========================================================
     ERKLÄR-BOX — GET vs. POST Vergleich
     =========================================================== -->
<div class="erklaerung">
    <strong>GET vs. POST — der entscheidende Unterschied</strong>

    <div class="vergleich">
        <div class="get-box">
            <strong>GET (get_demo.php)</strong>
            Werte sichtbar in der URL<br>
            <code>?name=Anna&loch=18</code><br><br>
            ✓ Lesezeichen möglich<br>
            ✓ Zurück-Button funktioniert<br>
            ✗ Nicht für Passwörter
        </div>
        <div class="post-box">
            <strong>POST (diese Datei)</strong>
            Werte im HTTP-Body<br>
            URL bleibt unverändert<br><br>
            ✓ Für Passwörter geeignet<br>
            ✓ Größere Datenmengen<br>
            ✗ F5 = erneutes Absenden
        </div>
    </div>

    <br>
    <strong>Faustregel:</strong><br>
    <code>GET</code> = Daten <em>lesen</em> / filtern (index.php, angebote.php)<br>
    <code>POST</code> = Daten <em>schreiben</em> (registrierung.php, login.php, ...)

    <?php if ($istPost): ?>
    <br><br>
    <strong>Schau in die Browser-Entwicklertools:</strong><br>
    Network-Tab → diese Anfrage anklicken → "Request" oder "Payload" —
    dort siehst du die POST-Daten im HTTP-Body. In der URL steht nichts.
    <?php endif; ?>
</div>

</body>
</html>
