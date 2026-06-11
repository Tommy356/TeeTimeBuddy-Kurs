<?php
// ============================================================
//  Werkbank Tag 9 · Stufe 1 · $_FILES kennenlernen
//  Ziel: Upload-Formular bauen und $_FILES ausgeben
//
//  Was neu ist:
//    enctype="multipart/form-data"  → ohne das kommt keine Datei an
//    $_FILES                        → Superglobal für Uploads
//
//  Aufruf: http://localhost/TeeTimeBuddy/practice/01_upload_demo.php
// ============================================================

$datei_info = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // $_FILES enthält alle Infos zur hochgeladenen Datei
    $datei_info = $_FILES['bild'] ?? null;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Upload Demo 1 – \$_FILES ausgeben</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; }
        pre  { background: #f2f2f2; padding: 16px; border-radius: 4px; }
        .box { background: #e8f0eb; border-left: 4px solid #1f5c2e;
               padding: 12px 16px; margin: 16px 0; border-radius: 4px; }
    </style>
</head>
<body>

<h2>Stufe 1 – \$_FILES ausgeben</h2>

<div class="box">
    <strong>Beobachtungsaufgabe:</strong> Lade eine Datei hoch und schau Dir
    die Ausgabe von <code>\$_FILES</code> an. Was steckt drin?
</div>

<!-- WICHTIG: enctype="multipart/form-data" ist Pflicht für Datei-Uploads -->
<form method="post" enctype="multipart/form-data">
    <label for="bild">Datei auswählen:</label><br><br>
    <input type="file" id="bild" name="bild"><br><br>
    <button type="submit">Hochladen</button>
</form>

<?php if ($datei_info !== null): ?>
    <h3>\$_FILES['bild'] enthält:</h3>
    <pre><?php print_r($datei_info); ?></pre>

    <h3>Die einzelnen Felder:</h3>
    <table border="1" cellpadding="6" style="border-collapse:collapse;">
        <tr>
            <th>Schlüssel</th>
            <th>Wert</th>
            <th>Bedeutung</th>
        </tr>
        <tr>
            <td><code>name</code></td>
            <td><?= htmlspecialchars($datei_info['name']) ?></td>
            <td>Originaldateiname (vom Client geliefert – NICHT vertrauen!)</td>
        </tr>
        <tr>
            <td><code>type</code></td>
            <td><?= htmlspecialchars($datei_info['type']) ?></td>
            <td>MIME-Typ (vom Browser geliefert – NICHT vertrauen!)</td>
        </tr>
        <tr>
            <td><code>tmp_name</code></td>
            <td><?= htmlspecialchars($datei_info['tmp_name']) ?></td>
            <td>Temporärer Speicherpfad auf dem Server</td>
        </tr>
        <tr>
            <td><code>error</code></td>
            <td><?= $datei_info['error'] ?></td>
            <td>Fehlercode (0 = kein Fehler)</td>
        </tr>
        <tr>
            <td><code>size</code></td>
            <td><?= $datei_info['size'] ?> Bytes</td>
            <td>Dateigröße in Bytes</td>
        </tr>
    </table>

    <?php if ($datei_info['error'] === 0): ?>
        <p style="color:green;">✓ Upload erfolgreich empfangen (noch nicht gespeichert)</p>
    <?php else: ?>
        <p style="color:red;">✗ Fehlercode: <?= $datei_info['error'] ?></p>
    <?php endif; ?>

<?php endif; ?>

<hr>
<p><small>
    <strong>Merke:</strong> <code>enctype="multipart/form-data"</code> am
    <code>&lt;form&gt;</code>-Tag ist Pflicht – ohne ihn ist <code>\$_FILES</code>
    immer leer.
</small></p>

</body>
</html>
