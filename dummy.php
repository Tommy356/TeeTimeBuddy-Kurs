<!-- 
    Dummy-Seite für TeeTimeBuddy
    Zeigt an, dass die Seite noch nicht implementiert ist.
    Verwendet Bootstrap 5 für das Styling.
    Der Seitenname und das Verfügbarkeitsdatum können über die Variablen $seite und $ab angepasst werden.
-->
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy — <?= $seite ?? 'Seite nicht gefunden' ?></title>

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
        <link rel="icon" type="image/svg+xml" href="assets/img/logo-icon-transparent.svg">
    <link href="css/styles.css?v=5" rel="stylesheet">
</head>

<body>

    <!-- Navigation -->
    <?php require_once 'partials/navbar.php'; ?>

    <!-- Hauptinhalt -->
    <div class="container mt-4">

        <h1><?= $seite ?? 'Unbekannte Seite' ?></h1>

        <div class="alert alert-warning mt-3" role="alert">
            <strong>Noch nicht implementiert.</strong>
            Diese Seite wird ab <?= $ab ?? 'einem späteren Tag' ?> ausgebaut.
        </div>

        <a href="index.php" class="btn btn-dark mt-2">← Zurück zur Startseite</a>

    </div>

    <!-- Bootstrap 5 JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>