<?php
// ============================================================
//  Werkbank Tag 9 · Stufe 2 · Fehlerbehandlung mit UPLOAD_ERR_*
//  Ziel: Fehlercode aus $_FILES['bild']['error'] auswerten
//
//  Was neu ist:
//    UPLOAD_ERR_OK        (0) → alles gut
//    UPLOAD_ERR_INI_SIZE  (1) → Datei > upload_max_filesize in php.ini
//    UPLOAD_ERR_FORM_SIZE (2) → Datei > MAX_FILE_SIZE im Formular
//    UPLOAD_ERR_PARTIAL   (3) → nur teilweise hochgeladen
//    UPLOAD_ERR_NO_FILE   (4) → keine Datei ausgewählt
//
//  Aufruf: http://localhost/TeeTimeBuddy/practice/02_upload_demo.php
// ============================================================

$meldung  = '';
$fehler   = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $error_code = $_FILES['bild']['error'] ?? UPLOAD_ERR_NO_FILE;

    // Fehlercode auswerten – immer als erstes prüfen
    if ($error_code !== UPLOAD_ERR_OK) {

        $fehler_texte = [
            UPLOAD_ERR_INI_SIZE   => 'Datei überschreitet upload_max_filesize in php.ini.',
            UPLOAD_ERR_FORM_SIZE  => 'Datei überschreitet MAX_FILE_SIZE im Formular.',
            UPLOAD_ERR_PARTIAL    => 'Datei wurde nur teilweise hochgeladen.',
            UPLOAD_ERR_NO_FILE    => 'Keine Datei ausgewählt.',
            UPLOAD_ERR_NO_TMP_DIR => 'Kein temporäres Verzeichnis verfügbar.',
            UPLOAD_ERR_CANT_WRITE => 'Datei konnte nicht auf Disk geschrieben werden.',
            UPLOAD_ERR_EXTENSION  => 'Upload durch PHP-Extension abgebrochen.',
        ];

        $meldung = $fehler_texte[$error_code] ?? 'Unbekannter Fehler (Code ' . $error_code . ').';
        $fehler  = true;

    } else {
        // Upload erfolgreich empfangen
        $name  = $_FILES['bild']['name'];
        $size  = $_FILES['bild']['size'];
        $tmp   = $_FILES['bild']['tmp_name'];

        $meldung = sprintf(
            '✓ Datei "%s" empfangen (%s Bytes) · tmp: %s',
            htmlspecialchars($name),
            number_format($size, 0, ',', '.'),
            htmlspecialchars($tmp)
        );
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Upload Demo 2 – Fehlerbehandlung</title>
    <style>
        body    { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; }
        .ok     { background: #d4edda; border-left: 4px solid #28a745;
                  padding: 10px 16px; border-radius: 4px; margin: 12px 0; }
        .fehler { background: #f8d7da; border-left: 4px solid #dc3545;
                  padding: 10px 16px; border-radius: 4px; margin: 12px 0; }
        .box    { background: #e8f0eb; border-left: 4px solid #1f5c2e;
                  padding: 12px 16px; margin: 16px 0; border-radius: 4px; }
        table   { border-collapse: collapse; width: 100%; margin: 16px 0; }
        th, td  { border: 1px solid #ccc; padding: 6px 10px; text-align: left; }
        th      { background: #f2f2f2; }
    </style>
</head>
<body>

<h2>Stufe 2 – Fehlerbehandlung mit UPLOAD_ERR_*</h2>

<div class="box">
    <strong>Neu gegenüber Stufe 1:</strong> Der Fehlercode wird ausgewertet,
    bevor wir irgendetwas mit der Datei machen. Das ist immer der erste Schritt.
</div>

<form method="post" enctype="multipart/form-data">
    <label for="bild">Datei auswählen:</label><br><br>
    <input type="file" id="bild" name="bild"><br><br>
    <button type="submit">Hochladen</button>
</form>

<?php if ($meldung): ?>
    <div class="<?= $fehler ? 'fehler' : 'ok' ?>">
        <?= $meldung ?>
    </div>
<?php endif; ?>

<h3>Alle UPLOAD_ERR_* Konstanten:</h3>
<table>
    <tr><th>Konstante</th><th>Wert</th><th>Bedeutung</th></tr>
    <tr><td><code>UPLOAD_ERR_OK</code></td>        <td>0</td><td>Kein Fehler</td></tr>
    <tr><td><code>UPLOAD_ERR_INI_SIZE</code></td>  <td>1</td><td>Datei > upload_max_filesize (php.ini)</td></tr>
    <tr><td><code>UPLOAD_ERR_FORM_SIZE</code></td> <td>2</td><td>Datei > MAX_FILE_SIZE (Formular)</td></tr>
    <tr><td><code>UPLOAD_ERR_PARTIAL</code></td>   <td>3</td><td>Nur teilweise hochgeladen</td></tr>
    <tr><td><code>UPLOAD_ERR_NO_FILE</code></td>   <td>4</td><td>Keine Datei ausgewählt</td></tr>
    <tr><td><code>UPLOAD_ERR_NO_TMP_DIR</code></td><td>6</td><td>Kein temp-Verzeichnis</td></tr>
    <tr><td><code>UPLOAD_ERR_CANT_WRITE</code></td><td>7</td><td>Schreibfehler auf Disk</td></tr>
    <tr><td><code>UPLOAD_ERR_EXTENSION</code></td> <td>8</td><td>Abbruch durch Extension</td></tr>
</table>

</body>
</html>
