<?php
// =============================================================================
// TeeTimeBuddy · Zentrale Konfiguration
// Datei   : config.php
// Zweck   : Einzige Stelle für DB-Zugangsdaten und Seed-Parameter.
//           Wird von db/db.php, practice/db.php und seed/seed.php eingebunden.
// =============================================================================

// Datenbankverbindung
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'teetimebuddy');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP-Standard: kein Passwort

// Debug-Modus (true = Entwicklung, false = Produktion)
define('DEBUG_MODE', true);     

// Basis-URL des Projekts (z. B. "/TeeTimeBuddy") — wird automatisch ermittelt
define('BASE_URL', str_replace(
    str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']),
    '',
    str_replace('\\', '/', __DIR__)
));

// Standard-Startseite für Seitenschutz-Fallback
define('STANDARD_STARTSEITE', BASE_URL . '/index.php');

// Seed-Konfiguration
define('SEED_PASSWORT',              'test1234');
define('SEED_ANZAHL_MITGLIEDER',     500);
define('SEED_ANTEIL_NEUMITGLIEDER',  0.3);
define('SEED_ANZAHL_ANKUENDIGUNGEN', 50);
define('SEED_TAGE_ZEITRAUM',         14);
