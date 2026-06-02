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
    <title>Werkbank · GET-Demo · Tag 4</title>
    <style>
        /* ---- Minimales Layout, kein Framework ---- */
        body        { font-family: sans-serif; max-width: 700px;
                      margin: 40px auto; padding: 0 20px; }
        h1          { font-size: 1.3rem; border-bottom: 2px solid #2d6a4f;
                      padding-bottom: 8px; }
        label       { display: block; margin-top: 14px;
                      font-weight: bold; font-size: 0.9rem; }
        input, select { width: 100%; padding: 7px 10px;
                        margin-top: 4px; font-size: 1rem;
                        border: 1px solid #ccc; border-radius: 4px;
                        box-sizing: border-box; }
        button      { margin-top: 18px; padding: 9px 24px;
                      background: #2d6a4f; color: white;
                      border: none; border-radius: 4px;
                      font-size: 1rem; cursor: pointer; }
        button:hover { background: #1b4332; }

        /* ---- Ergebnis-Box ---- */
        .ergebnis   { margin-top: 30px; background: #f0f4f8;
                      border-left: 4px solid #2d6a4f;
                      padding: 16px 20px; border-radius: 4px; }
        .ergebnis h2 { margin: 0 0 12px; font-size: 1rem; color: #2d6a4f; }
        pre         { background: #1e293b; color: #e2e8f0;
                      padding: 14px; border-radius: 4px;
                      overflow-x: auto; font-size: 0.85rem;
                      line-height: 1.6; margin: 8px 0 0; }

        /* ---- Erklär-Box ---- */
        .erklaerung { background: #fff8e1; border-left: 4px solid #f59e0b;
                      padding: 14px 18px; border-radius: 4px;
                      margin-top: 24px; font-size: 0.9rem; }
        .erklaerung code { background: #fde68a; padding: 1px 5px;
                           border-radius: 3px; font-size: 0.85rem; }
        .url-zeige  { font-family: monospace; background: #e0f2fe;
                      padding: 8px 12px; border-radius: 4px;
                      margin-top: 10px; word-break: break-all;
                      font-size: 0.9rem; }
    </style>
</head>
<body>

<h1>🔍 Werkbank · GET-Formular · Tag 4</h1>

<!-- ===========================================================
     DAS FORMULAR
     method="get"  → Werte landen als URL-Parameter
     action=""     → sendet an dieselbe Datei (leerer String
                     ist gleichbedeutend mit der aktuellen URL)
     =========================================================== -->
<form method="get" action="">

    <label for="name">Dein Name</label>
    <!-- value="..." macht das Formular "sticky":
         Nach dem Absenden steht der eingegebene Wert
         wieder im Feld. htmlspecialchars() schützt vor
         versehentlichem Einschleusen von HTML (Vorschau Tag 8). -->
    <input type="text"
           id="name"
           name="name"
           placeholder="z.B. Anna Müller"
           value="<?= htmlspecialchars($name) ?>">

    <label for="loch">Lochanzahl</label>
    <!-- Bei <select> wird das passende <option>-Element
         mit dem selected-Attribut markiert — das ist das
         Äquivalent zu value="" beim <input>. -->
    <select id="loch" name="loch">
        <option value="">-- bitte wählen --</option>
        <option value="9"  <?= $loch === '9'  ? 'selected' : '' ?>>9 Löcher</option>
        <option value="18" <?= $loch === '18' ? 'selected' : '' ?>>18 Löcher</option>
    </select>

    <label for="datum">Datum</label>
    <input type="date"
           id="datum"
           name="datum"
           value="<?= htmlspecialchars($datum) ?>">

    <button type="submit">Absenden</button>

    <!-- Zurücksetzen = einfach die Seite ohne Parameter laden -->
    <?php if ($formularAbgeschickt): ?>
        <a href="get_demo.php" style="margin-left:14px; font-size:0.9rem;">
            ✕ Zurücksetzen
        </a>
    <?php endif; ?>

</form>

<!-- ===========================================================
     ERGEBNIS — nur anzeigen wenn Formular abgeschickt wurde
     =========================================================== -->
<?php if ($formularAbgeschickt): ?>

    <div class="ergebnis">
        <h2>Was PHP empfangen hat — <code>$_GET</code></h2>

        <!-- print_r() gibt die komplette Array-Struktur aus.
             In der Produktion würde man das nie zeigen —
             hier dient es nur der Demonstration. -->
        <pre><?= htmlspecialchars(print_r($_GET, true)) ?></pre>

        <p style="margin: 12px 0 4px; font-size: 0.9rem;">
            Einzelne Werte direkt lesen:
        </p>
        <pre>$_GET['name']  = "<?= htmlspecialchars($name)  ?>"
$_GET['loch']  = "<?= htmlspecialchars($loch)  ?>"
$_GET['datum'] = "<?= htmlspecialchars($datum) ?>"</pre>
    </div>

    <div class="erklaerung">
        <strong>Was ist gerade passiert?</strong><br><br>
        Schau in die Adresszeile deines Browsers — die URL sieht
        jetzt ungefähr so aus:
        <div class="url-zeige">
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

    <div class="erklaerung">
        <strong>Wie es funktioniert:</strong><br><br>
        Füll das Formular aus und klick auf <em>Absenden</em>.
        Beobachte dabei die Adresszeile des Browsers — die Werte
        erscheinen dort als URL-Parameter.<br><br>
        PHP liest sie über <code>$_GET['feldname']</code> aus.
    </div>

<?php endif; ?>

</body>
</html>
