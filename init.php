<?php
// init.php — einmal require_once, alles dabei
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db/db.php';
require_once __DIR__ . '/functions.php';
session_start(); // genau einmal im ganzen Projekt
