<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

// =============================================================
//  TeeTimeBuddy – Datenbankverbindung
//  Datei   : includes/db.php
//  Zweck   : Stellt eine PDO-Verbindung bereit.
//            Wird per require_once in jeder Seite eingebunden,
//            die auf die Datenbank zugreift.
//  Aufruf  : require_once __DIR__ . '/../includes/db.php';
//            Danach steht $pdo als globale Variable zur Verfügung.
// =============================================================

// -------------------------------------------------------------
//  Konfiguration
//  Im echten Betrieb: Zugangsdaten aus einer .env-Datei lesen,
//  die NICHT im Web-Root liegt und NICHT in Git eingecheckt ist.
//  Für XAMPP/Unterricht sind diese Standardwerte korrekt.
// -------------------------------------------------------------
define('DB_HOST', 'localhost');
define('DB_NAME', 'teetimebuddy');
define('DB_USER', 'root');       // XAMPP-Standard
define('DB_PASS', '');           // XAMPP-Standard: kein Passwort
define('DB_CHARSET', 'utf8mb4');

// -------------------------------------------------------------
//  PDO-Verbindung aufbauen
//  Warum PDO statt mysqli?
//  - Datenbankunabhängig (lehrreicher)
//  - Prepared Statements als Standard-Workflow
//  - Einheitliche Fehlerbehandlung via Exceptions
// -------------------------------------------------------------
$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=%s',
    DB_HOST,
    DB_NAME,
    DB_CHARSET
);

$optionen = [
    // Exceptions statt stiller Fehler – Pflicht für sauberes Error-Handling
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,

    // Ergebnisse als assoziative Arrays (statt nummerierter Indizes)
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

    // Emulierte Prepared Statements deaktivieren:
    // → Echter Schutz vor SQL-Injection auf DB-Ebene (Tag 8)
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $optionen);
} catch (PDOException $e) {
    // Fehlermeldung NIEMALS mit Zugangsdaten an den Browser ausgeben!
    // Im Unterricht: Fehlermeldung in PHP-Log schreiben lassen.
    error_log('Datenbankfehler: ' . $e->getMessage());

    // Benutzerfreundliche Fehlermeldung (ohne technische Details)
    http_response_code(503);
    die('Die Datenbank ist momentan nicht erreichbar. Bitte später erneut versuchen.');
}
