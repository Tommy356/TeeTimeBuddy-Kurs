<?php
// logout.php
require_once 'init.php'; // session_start() ist darin enthalten

$_SESSION = [];          // Schritt 1: Array leeren
session_destroy();       // Schritt 2: Session-Datei löschen

header('Location: login.php');
exit;
