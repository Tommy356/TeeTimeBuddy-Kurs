<?php
// =============================================================================
// TeeTimeBuddy · Datenbankverbindung (Werkbank)
// Datei   : practice/db.php
// Zweck   : Stellt $pdo bereit — wird von allen practice/-Dateien eingebunden.
//
// =============================================================================

require_once __DIR__ . '/../config.php';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('<p style="color:red;font-family:monospace;">DB-Fehler: '
        . htmlspecialchars($e->getMessage()) . '</p>');
}
