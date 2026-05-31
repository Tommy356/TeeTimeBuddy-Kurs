<?php
// =============================================================================
// TeeTimeBuddy · Werkbank
// Datei   : practice/00_connect.php
// Stufe   : 0 — Verbindung prüfen
//
// Ziel: Zeigt ob die PDO-Verbindung zur Datenbank steht.
// Erwartete Ausgabe: "Verbindung OK!" + object(PDO)
//
// Diese Datei wird im Laufe von Tag 3 schrittweise erweitert.
// Jede Stufe baut auf der vorherigen auf.
//
//  Aufruf mit: localhost/teetimebuddy/practice/00_connect.php
//
// =============================================================================

require_once 'db.php';

echo '<h2>Stufe 0 — Verbindung</h2>';
echo '<p style="color:green;font-weight:bold;">Verbindung OK!</p>';

echo '<pre>';
var_dump($pdo);
echo '</pre>';
