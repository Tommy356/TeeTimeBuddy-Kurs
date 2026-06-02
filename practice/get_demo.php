<?php
// =============================================================
//  TeeTimeBuddy · Werkbank · Tag 4
//  Datei   : practice/get_demo.php
//  Zweck   : GET-Formular demonstrieren — wie Formulardaten
//            in der URL landen und wie PHP sie ausliest.
//
//  WERKBANK-DATEI — gehört nicht ins Projektverzeichnis.
//  Nur zum Verstehen und Ausprobieren.
//
//  Aufruf: http://localhost/teetimebuddy/practice/get_demo.php
// =============================================================

// ------------------------------------------------------------
//  Schritt 1: Formulardaten aus der URL lesen
//
//  $_GET ist ein assoziatives Array, das PHP automatisch
//  befüllt, sobald URL-Parameter vorhanden sind.
//
//  Beispiel-URL nach dem Absenden:
//    get_demo.php?name=Anna&loch=18&datum=2026-06-15
//
//  Der Null-Koaleszenz-Operator ?? gibt einen Standardwert
//  zurück, falls der Schlüssel nicht existiert (= Seite
//  wird zum ersten Mal aufgerufen, noch kein Formular).
// ------------------------------------------------------------
$name  = $_GET['name']  ?? '';       // Texteingabe
$loch  = $_GET['loch']  ?? '';       // Auswahl: 9 / 18
$datum = $_GET['datum'] ?? '';       // Datumsfeld

// ------------------------------------------------------------
//  Schritt 2: Wurde das Formular bereits abgeschickt?
//
//  Wir prüfen, ob mindestens ein Wert ankam.
//  Bei GET reicht es, einen beliebigen Parameter zu prüfen —
//  isset() gibt true zurück wenn der Schlüssel existiert,
//  auch wenn der Wert leer ist.
// ------------------------------------------------------------
$formularAbgeschickt = isset($_GET['name']);

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Werkbank · GET-Demo · Tag 4</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="py-5">
<div class="container" style="max-width: 700px;">

<h1 class="h5 border-bottom border-success pb-2 mb-4">🔍 Werkbank · GET-Formular · Tag 4</h1>

<!-- ===========================================================
     DAS FORMULAR
     method="get"  → Werte landen als URL-Parameter
     action=""     → sendet an dieselbe Datei (leerer String
                     ist gleichbedeutend mit der aktuellen URL)
     =========================================================== -->
<form method="get" action="">

    <div class="mb-3">
        <label for="name" class="form-label fw-bold">Dein Name</label>
        <!-- value="..." macht das Formular "sticky":
             Nach dem Absenden steht der eingegebene Wert
             wieder im Feld. htmlspecialchars() schützt vor
             versehentlichem Einschleusen von HTML (Vorschau Tag 8). -->
        <input type="text"
               class="form-control"
               id="name"
               name="name"
               placeholder="z.B. Anna Müller"
               value="<?= htmlspecialchars($name) ?>">
    </div>

    <div class="mb-3">
        <label for="loch" class="form-label fw-bold">Lochanzahl</label>
        <!-- Bei <select> wird das passende <option>-Element
             mit dem selected-Attribut markiert — das ist das
             Äquivalent zu value="" beim <input>. -->
        <select class="form-select" id="loch" name="loch">
            <option value="">-- bitte wählen --</option>
            <option value="9"  <?= $loch === '9'  ? 'selected' : '' ?>>9 Löcher</option>
            <option value="18" <?= $loch === '18' ? 'selected' : '' ?>>18 Löcher</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="datum" class="form-label fw-bold">Datum</label>
        <input type="date"
               class="form-control"
               id="datum"
               name="datum"
               value="<?= htmlspecialchars($datum) ?>">
    </div>

    <button type="submit" class="btn btn-success">Absenden</button>

    <!-- Zurücksetzen = einfach die Seite ohne Parameter laden -->
    <?php if ($formularAbgeschickt): ?>
        <a href="get_demo.php" class="ms-3 small text-secondary text-decoration-none">
            ✕ Zurücksetzen
        </a>
    <?php endif; ?>

</form>

<!-- ===========================================================
     ERGEBNIS — nur anzeigen wenn Formular abgeschickt wurde
     =========================================================== -->
<?php if ($formularAbgeschickt): ?>

    <div class="card border-success mt-4">
        <div class="card-header text-success fw-bold">
            Was PHP empfangen hat — <code>$_GET</code>
        </div>
        <div class="card-body">
            <!-- print_r() gibt die komplette Array-Struktur aus.
                 In der Produktion würde man das nie zeigen —
                 hier dient es nur der Demonstration. -->
            <pre class="bg-dark text-light p-3 rounded small"><?= htmlspecialchars(print_r($_GET, true)) ?></pre>

            <p class="mt-3 mb-1 small">Einzelne Werte direkt lesen:</p>
            <pre class="bg-dark text-light p-3 rounded small">$_GET['name']  = "<?= htmlspecialchars($name)  ?>"
$_GET['loch']  = "<?= htmlspecialchars($loch)  ?>"
$_GET['datum'] = "<?= htmlspecialchars($datum) ?>"</pre>
        </div>
    </div>

    <div class="alert alert-warning mt-3">
        <strong>Was ist gerade passiert?</strong><br><br>
        Schau in die Adresszeile deines Browsers — die URL sieht
        jetzt ungefähr so aus:
        <div class="font-monospace bg-info-subtle border rounded p-2 mt-2 small text-break">
            get_demo.php?name=<?= urlencode($name) ?>&amp;loch=<?= urlencode($loch) ?>&amp;datum=<?= urlencode($datum) ?>
        </div>
        <br>
        Genau diese Parameter liest PHP in <code>$_GET</code> ein.<br>
        Du kannst die Werte direkt in der URL ändern und die Seite
        neu laden — das Formular aktualisiert sich automatisch.
        <br><br>
        <strong>Warum <code>?? ''</code>?</strong><br>
        Wenn die Seite ohne Parameter aufgerufen wird, existiert
        <code>$_GET['name']</code> nicht. Ohne <code>??</code> würde
        PHP eine Notice ausgeben. Mit <code>?? ''</code> bekommen
        wir stillschweigend einen leeren String.
    </div>

<?php else: ?>

    <div class="alert alert-warning mt-4">
        <strong>Wie es funktioniert:</strong><br><br>
        Füll das Formular aus und klick auf <em>Absenden</em>.
        Beobachte dabei die Adresszeile des Browsers — die Werte
        erscheinen dort als URL-Parameter.<br><br>
        PHP liest sie über <code>$_GET['feldname']</code> aus.
    </div>

<?php endif; ?>

</div>
</body>
</html>
