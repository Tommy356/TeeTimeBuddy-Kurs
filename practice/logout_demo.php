<?php
// practice/logout_demo.php — TeeTimeBuddy · Tag 5 · Werkbank
// Session sauber beenden — Redirect zu 05_login_demo.php

session_start(); // auch beim Logout nötig!

$_SESSION = [];        // Schritt 1: Array leeren
session_destroy();     // Schritt 2: Session-Datei auf Server löschen

header('Location: 05_login_demo.php');
exit;
