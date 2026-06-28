<?php
/**
 * Upload-Diagnose-Skript — NUR temporär auf dem Server verwenden, danach löschen!
 * Aufruf: https://www.teetimebuddy.de/tools/upload_check.php?token=ttb-debug
 *
 * Das Token verhindert, dass Suchmaschinen oder Fremde die Seite aufrufen.
 */

if (($_GET['token'] ?? '') !== 'ttb-debug') {
    http_response_code(403);
    exit('Zugriff verweigert.');
}

header('Content-Type: text/html; charset=utf-8');

function check(string $label, bool $ok, string $detail = ''): void {
    $icon = $ok ? '✅' : '❌';
    echo "<tr><td>$icon</td><td><strong>$label</strong></td><td>" . htmlspecialchars($detail) . "</td></tr>\n";
}

$base = dirname(__DIR__);
$dirs = [
    'uploads/profile_pics' => $base . '/uploads/profile_pics',
    'uploads/club_logos'   => $base . '/uploads/club_logos',
];
?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<title>TeeTimeBuddy — Upload-Diagnose</title>
<style>
  body { font-family: monospace; padding: 2rem; max-width: 800px; }
  table { border-collapse: collapse; width: 100%; }
  td { padding: 6px 10px; border-bottom: 1px solid #eee; vertical-align: top; }
  h2 { margin-top: 2rem; color: #0760A4; }
</style>
</head>
<body>
<h1>Upload-Diagnose</h1>
<p>Zeitstempel: <?= date('Y-m-d H:i:s') ?> | PHP <?= PHP_VERSION ?></p>

<h2>PHP-Upload-Einstellungen</h2>
<table>
<?php
check('file_uploads aktiviert',
    ini_get('file_uploads') == '1',
    ini_get('file_uploads') ? 'On' : 'Off (Uploads komplett deaktiviert!)'
);
check('upload_max_filesize',
    true,
    ini_get('upload_max_filesize') . ' (Code prüft auf 2 MB — Server-Limit muss ≥ 2M sein)'
);
check('post_max_size',
    true,
    ini_get('post_max_size') . ' (muss größer als upload_max_filesize sein)'
);
check('max_file_uploads',
    true,
    ini_get('max_file_uploads') . ' gleichzeitige Dateien erlaubt'
);
check('upload_tmp_dir',
    true,
    (ini_get('upload_tmp_dir') ?: 'System-Default (' . sys_get_temp_dir() . ')')
);
$tmp = sys_get_temp_dir();
check('Temp-Verzeichnis beschreibbar',
    is_writable($tmp),
    $tmp
);
?>
</table>

<h2>Upload-Verzeichnisse</h2>
<table>
<?php foreach ($dirs as $rel => $abs): ?>
<?php
    $exists   = is_dir($abs);
    $writable = $exists && is_writable($abs);
    $perms    = $exists ? substr(sprintf('%o', fileperms($abs)), -4) : '—';
    $owner    = $exists && function_exists('posix_getpwuid') ? (posix_getpwuid(fileowner($abs))['name'] ?? fileowner($abs)) : '(posix n/v)';

    check("$rel existiert", $exists, $abs);
    check("$rel beschreibbar", $writable, "Rechte: $perms | Eigentümer: $owner");

    // Schreibtest
    if ($writable) {
        $testfile = $abs . '/.write_test_' . time();
        $wrote = @file_put_contents($testfile, 'ok');
        if ($wrote !== false) { @unlink($testfile); }
        check("$rel Schreibtest", $wrote !== false, $wrote !== false ? 'Datei angelegt und wieder gelöscht' : 'file_put_contents schlug fehl');
    }
?>
<?php endforeach; ?>
</table>

<h2>open_basedir / Einschränkungen</h2>
<table>
<?php
$obd = ini_get('open_basedir');
check('open_basedir', $obd === '' || $obd === false,
    $obd ?: 'Nicht gesetzt (kein Problem)'
);
check('disable_functions relevante Funktionen',
    strpos(ini_get('disable_functions'), 'move_uploaded_file') === false,
    'move_uploaded_file ' . (strpos(ini_get('disable_functions'), 'move_uploaded_file') !== false ? '❌ DEAKTIVIERT' : '✅ verfügbar')
);
?>
</table>

<h2>Webserver-Info</h2>
<table>
<?php
check('Server-Software', true, $_SERVER['SERVER_SOFTWARE'] ?? '(unbekannt)');
check('Script läuft als User', true, function_exists('posix_getpwuid') ? (posix_getpwuid(posix_geteuid())['name'] ?? posix_geteuid()) : '(posix nicht verfügbar — Windows/shared?)');
check('Dokument-Root', true, $_SERVER['DOCUMENT_ROOT'] ?? '(unbekannt)');
check('__DIR__ dieses Skripts', true, __DIR__);
check('Erwartetes uploads/-Verzeichnis', true, $base . '/uploads');
?>
</table>

<hr>
<p style="color:#c00"><strong>⚠️ Diese Datei nach dem Debugging sofort vom Server löschen!</strong></p>
</body>
</html>
