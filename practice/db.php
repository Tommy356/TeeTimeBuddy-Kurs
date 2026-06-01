<?php
define ('DB_HOST', '127.0.0.1');
define ('DB_NAME', 'teetimebuddy');
define ('DB_USER', 'root');
define ('DB_PASS', '');

// PDO (PHP Data Objects) ist eine PHP-Erweiterung, die eine einheitliche Schnittstelle 
// für den Zugriff auf verschiedene Datenbanken bietet.
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER, DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Fehlerbehandlung: Verbindung zur Datenbank fehlgeschlagen
    // die() gibt eine Fehlermeldung aus und beendet das Skript
    die('DB-Fehler: ' . $e->getMessage());
}
