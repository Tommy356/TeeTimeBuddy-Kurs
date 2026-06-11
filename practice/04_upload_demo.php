<?php
// ============================================================
//  Werkbank Tag 9 · Stufe 4 · Datei speichern
//  Ziel: Geprüfte Datei mit sicherem Namen ins Zielverzeichnis verschieben
//
//  Was neu ist:
//    move_uploaded_file()  → verschiebt tmp-Datei ins Zielverzeichnis
//    uniqid()              → eindeutiger, sicherer Dateiname
//    Zielverzeichnis       → muss existieren und beschreibbar sein
//
//  Warum NICHT den Originalnamen verwenden?
//    $_FILES['name'] ist vom Client kontrolliert — ein Angreifer
//    könnte z.B. "../../config.php" hochladen und Dateien überschreiben.
//
//  Aufruf: http://localhost/TeeTimeBuddy/practice/04_upload_demo.php
// ============================================================

$meldung     = '';
$fehler      = false;
$bild_pfad   = null;

const ERLAUBTE_TYPEN = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
const MAX_GROESSE    = 2 * 1024 * 1024; // 2 MB

// Zielverzeichnis — relativ zu diesem Script
$ziel_verzeichnis = __DIR__ . '/uploads/';

// Verzeichnis anlegen falls nicht vorhanden (nur für Werkbank)
if (!is_dir($ziel_verzeichnis)) {
    mkdir($ziel_verzeichnis, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Schritt 1: Fehlercode
    $error_code = $_FILES['bild']['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error_code !== UPLOAD_ERR_OK) {
        $meldung = 'Upload-Fehler (Code ' . $error_code . ').';
        $fehler  = true;
    }

    // Schritt 2: Dateigröße
    if (!$fehler && $_FILES['bild']['size'] > MAX_GROESSE) {
        $meldung = 'Datei zu groß (max. 2 MB).';
        $fehler  = true;
    }

    // Schritt 3: MIME-Typ
    if (!$fehler) {
        $tmp      = $_FILES['bild']['tmp_name'];
        $finfo    = finfo_open(FILEINFO_MIME_TYPE);
        $mime_typ = finfo_file($finfo, $tmp);
        finfo_close($finfo);

        if (!array_key_exists($mime_typ, ERLAUBTE_TYPEN)) {
            $meldung = 'Nicht erlaubter Dateityp: ' . htmlspecialchars($mime_typ);
            $fehler  = true;
        }
    }

    // Schritt 4: Datei speichern
    if (!$fehler) {
        // Sicherer Dateiname: uniqid() + korrekter Extension aus MIME-Typ
        $extension   = ERLAUBTE_TYPEN[$mime_typ];
        $dateiname   = uniqid('upload_', true) . '.' . $extension;
        $ziel_pfad   = $ziel_verzeichnis . $dateiname;

        if (move_uploaded_file($tmp, $ziel_pfad)) {
            $_SESSION['meldung']     = 'Profilbild gespeichert.';
            $_SESSION['meldung_typ'] = 'success';
        } else {
            $_SESSION['meldung']     = 'Fehler beim Speichern der Datei.';
            $_SESSION['meldung_typ'] = 'danger';
        }
    } else {
        $_SESSION['meldung_typ'] = 'danger';
    }

    header('Location: profil.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Upload Demo 4 – Datei speichern</title>
    <style>
        body    { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; }
        .ok     { background: #d4edda; border-left: 4px solid #28a745;
                  padding: 10px 16px; border-radius: 4px; margin: 12px 0; }
        .fehler { background: #f8d7da; border-left: 4px solid #dc3545;
                  padding: 10px 16px; border-radius: 4px; margin: 12px 0; }
        .box    { background: #e8f0eb; border-left: 4px solid #1f5c2e;
                  padding: 12px 16px; margin: 16px 0; border-radius: 4px; }
        pre     { background: #f2f2f2; padding: 14px; border-radius: 4px; font-size: 13px; }
        img     { max-width: 300px; margin-top: 12px; border: 1px solid #ccc;
                  border-radius: 4px; display: block; }
    </style>
</head>
<body>

<h2>Stufe 4 – Datei speichern mit <code>move_uploaded_file()</code></h2>

<div class="box">
    <strong>Neu gegenüber Stufe 3:</strong>
    <ul>
        <li><code>move_uploaded_file()</code> verschiebt die tmp-Datei ins Zielverzeichnis</li>
        <li><code>uniqid()</code> erzeugt einen eindeutigen, sicheren Dateinamen</li>
        <li>Der Originalname vom Client wird <strong>nie</strong> verwendet</li>
    </ul>
    Das Zielverzeichnis für diese Demo: <code>practice/uploads/</code>
</div>

<form method="post" enctype="multipart/form-data">
    <label for="bild">Bild auswählen (JPG oder PNG, max. 2 MB):</label><br><br>
    <input type="file" id="bild" name="bild" accept="image/jpeg,image/png"><br><br>
    <button type="submit">Hochladen &amp; speichern</button>
</form>

<?php if ($meldung): ?>
    <div class="<?= $fehler ? 'fehler' : 'ok' ?>">
        <?= $meldung ?>
    </div>
<?php endif; ?>

<?php if ($bild_pfad): ?>
    <p>Vorschau:</p>
    <img src="<?= htmlspecialchars($bild_pfad) ?>" alt="Hochgeladenes Bild">
<?php endif; ?>

<h3>Der Kern — Schritt 4:</h3>
<pre>
// Sicherer Dateiname: uniqid() + Extension aus MIME-Typ (nicht aus Dateiname!)
$extension = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$mime_typ];
$dateiname = uniqid('upload_', true) . '.' . $extension;
$ziel_pfad = __DIR__ . '/uploads/' . $dateiname;

if (move_uploaded_file($tmp, $ziel_pfad)) {
    // Erfolg — Pfad in DB speichern
    $pfad_fuer_db = 'uploads/' . $dateiname;
} else {
    // Fehler — Verzeichnis beschreibbar?
}
</pre>

<p><small>
    <strong>Warum <code>move_uploaded_file()</code> und nicht <code>rename()</code>?</strong><br>
    <code>move_uploaded_file()</code> prüft intern, ob die Datei wirklich per
    HTTP-Upload kam — verhindert so bestimmte Angriffe. Außerdem löscht es die
    tmp-Datei automatisch.
</small></p>

<p><small>
    <strong>Im Projekt</strong> ersetzen wir <code>uniqid()</code> durch die
    Mitglieds-ID: <code>$_SESSION['mitglied_id'] . '.jpg'</code> — so
    überschreibt ein neues Upload automatisch das alte Profilbild.
</small></p>

</body>
</html>
