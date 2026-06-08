<?php
// =============================================================================
// TeeTimeBuddy · Ankündigung erstellen — Stufe 01: Seitenabsicherung
// =============================================================================

// Schritt 1: Zentrales Bootstrap — lädt config, db, functions, startet Session
require_once 'init.php';

// Schritt 1: Seite nur für Mitglieder mit 'post'-Berechtigung zugänglich.
//            Bei fehlender Berechtigung → Flash-Meldung + Redirect zu error.php
nurMitBerechtigung('post');
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy — Ankündigung erstellen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css?v=2" rel="stylesheet">
</head>

<body>

    <?php require_once 'partials/navbar.php'; ?>

    <div class="container mt-4">
        <h1>Ankündigung erstellen</h1>

        <!-- Platzhalter — Formular folgt in den nächsten Stufen -->
        <p class="text-muted">Seite ist gesichert. Formular folgt in Stufe 02.</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
