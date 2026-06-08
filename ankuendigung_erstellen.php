<?php
// =============================================================================
// TeeTimeBuddy · Ankündigung erstellen
// Datei   : ankuendigung_erstellen.php
//
// Aktuell : Platzhalter — zeigt dummy.php mit Verfügbarkeitshinweis.
// Tag 6   : Inhalt von ankuendigung_erstellen_06.php hierher übernehmen:
//           Platz-Dropdown aus DB, Formular mit Sticky Form, Validierung,
//           INSERT in ankuendigungen + teilnahmen, Flash + Redirect.
// =============================================================================
require_once 'init.php';
nurMitBerechtigung('post');

$seite = 'Ankündigung erstellen';
$ab    = 'Tag 6';
require 'dummy.php';
