<?php
// ============================================================
//  Werkbank Tag 9 · Stufe 3 · MIME-Typ & Dateigröße prüfen
//  Ziel: Nur JPG/PNG, maximal 2 MB akzeptieren
//
//  Was neu ist:
//    finfo_file()   → liest echten MIME-Typ aus Dateiinhalt
//                     (sicherer als $_FILES['type'] vom Browser!)
//    $_FILES[]['size'] → Dateigröße in Bytes prüfen
//
//  Wichtig: $_FILES['bild']['type'] kommt vom Browser → NICHT vertrauen.
//           finfo_file() liest den Dateiinhalt selbst → sicher.
//
//  Aufruf: http://localhost/TeeTimeBuddy/practice/03_upload_demo.php
// ============================================================

$meldung = '';
$fehler  = false;

// Erlaubte MIME-Typen und maximale Dateigröße
const ERLAUBTE_TYPEN = ['image/jpeg', 'image/png'];
const MAX_GROESSE    = 2 * 1024 * 1024; // 2 MB in Bytes

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Schritt 1: Fehlercode prüfen
    $error_code = $_FILES['bild']['error'] ?? UPLOAD_ERR_NO_FILE;

    if ($error_code !== UPLOAD_ERR_OK) {
        $meldung = 'Upload-Fehler (Code ' . $error_code . ').';
        $fehler  = true;

    } else {

        $tmp  = $_FILES['bild']['tmp_name'];
        $size = $_FILES['bild']['size'];

        // Schritt 2: Dateigröße prüfen
        if ($size > MAX_GROESSE) {
            $meldung = sprintf(
                'Datei zu groß: %s Bytes (maximum: %s Bytes).',
                number_format($size, 0, ',', '.'),
                number_format(MAX_GROESSE, 0, ',', '.')
            );
            $fehler = true;

        } else {

            // Schritt 3: MIME-Typ aus Dateiinhalt lesen (NICHT $_FILES['type'] verwenden!)
            $finfo     = finfo_open(FILEINFO_MIME_TYPE);
            $mime_typ  = finfo_file($finfo, $tmp);
            finfo_close($finfo);

            if (!in_array($mime_typ, ERLAUBTE_TYPEN)) {
                $meldung = sprintf(
                    'Nicht erlaubter Dateityp: "%s". Erlaubt: JPG, PNG.',
                    htmlspecialchars($mime_typ)
                );
                $fehler = true;

            } else {
                // Alle Prüfungen bestanden
                $meldung = sprintf(
                    '✓ Datei "%s" ist gültig · Typ: %s · Größe: %s Bytes · (noch nicht gespeichert)',
                    htmlspecialchars($_FILES['bild']['name']),
                    $mime_typ,
                    number_format($size, 0, ',', '.')
                );
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Upload Demo 3 – MIME &amp; Größe prüfen</title>
    <style>
        body    { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; }
        .ok     { background: #d4edda; border-left: 4px solid #28a745;
                  padding: 10px 16px; border-radius: 4px; margin: 12px 0; }
        .fehler { background: #f8d7da; border-left: 4px solid #dc3545;
                  padding: 10px 16px; border-radius: 4px; margin: 12px 0; }
        .box    { background: #e8f0eb; border-left: 4px solid #1f5c2e;
                  padding: 12px 16px; margin: 16px 0; border-radius: 4px; }
        pre     { background: #f2f2f2; padding: 14px; border-radius: 4px; font-size: 13px; }
    </style>
</head>
<body>

<h2>Stufe 3 – MIME-Typ &amp; Dateigröße prüfen</h2>

<div class="box">
    <strong>Neu gegenüber Stufe 2:</strong>
    <ul>
        <li><code>finfo_file()</code> liest den echten MIME-Typ aus dem Dateiinhalt</li>
        <li>Dateigröße wird gegen das Limit geprüft</li>
        <li><code>$_FILES['type']</code> kommt vom Browser → wird ignoriert</li>
    </ul>
</div>

<form method="post" enctype="multipart/form-data">
    <label for="bild">Bild auswählen (JPG oder PNG, max. 2 MB):</label><br><br>
    <input type="file" id="bild" name="bild" accept="image/jpeg,image/png"><br><br>
    <button type="submit">Hochladen &amp; prüfen</button>
</form>

<?php if ($meldung): ?>
    <div class="<?= $fehler ? 'fehler' : 'ok' ?>">
        <?= $meldung ?>
    </div>
<?php endif; ?>

<h3>Der Prüf-Code:</h3>
<pre>
// Schritt 1: Fehlercode prüfen
if ($error_code !== UPLOAD_ERR_OK) { ... }

// Schritt 2: Dateigröße prüfen
if ($_FILES['bild']['size'] > 2 * 1024 * 1024) { ... }

// Schritt 3: MIME-Typ aus Dateiinhalt lesen
$finfo    = finfo_open(FILEINFO_MIME_TYPE);
$mime_typ = finfo_file($finfo, $_FILES['bild']['tmp_name']);
finfo_close($finfo);

if (!in_array($mime_typ, ['image/jpeg', 'image/png'])) { ... }
</pre>

<p><small>
    <strong>Warum nicht <code>$_FILES['type']</code>?</strong><br>
    Dieser Wert kommt direkt vom Browser des Clients — er kann beliebig
    manipuliert werden. <code>finfo_file()</code> analysiert dagegen den
    tatsächlichen Dateiinhalt auf dem Server.
</small></p>

</body>
</html>
