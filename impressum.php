<?php
require_once 'init.php';
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy – Impressum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="assets/img/logo-icon-transparent.svg">
    <link href="css/styles.css?v=3" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    <?php require_once 'partials/navbar.php'; ?>

    <main class="container py-5" style="max-width:720px">

        <h1 class="mb-4">Impressum</h1>

        <h2 class="h5 mt-4">Angaben gemäß § 5 TMG</h2>
        <p>
            Thomas Krautter<br>
            TK IT-Consulting<br>
            Rahmer Straße 22G<br>
            40489 Düsseldorf
        </p>

        <h2 class="h5 mt-4">Kontakt</h2>
        <p>
            Telefon: +49 203 55249 885<br>
            E-Mail: <a href="mailto:info@teetimebuddy.de">info@teetimebuddy.de</a>
        </p>

        <h2 class="h5 mt-4">Umsatzsteuer-ID</h2>
        <p>
            Umsatzsteuer-Identifikationsnummer gemäß § 27a UStG:<br>
            DE404663219
        </p>

        <h2 class="h5 mt-4">Verantwortlich für den Inhalt nach § 18 Abs. 2 MStV</h2>
        <p>
            Thomas Krautter<br>
            Rahmer Straße 22G<br>
            40489 Düsseldorf
        </p>

        <hr class="my-4">

        <h2 class="h5">Haftungsausschluss</h2>
        <p>
            Die Inhalte dieser Seite wurden mit größter Sorgfalt erstellt. Für die Richtigkeit,
            Vollständigkeit und Aktualität der Inhalte kann jedoch keine Gewähr übernommen werden.
            Als Diensteanbieter sind wir für eigene Inhalte auf diesen Seiten nach den allgemeinen
            Gesetzen verantwortlich (§ 7 Abs. 1 TMG). Nach §§ 8 bis 10 TMG sind wir als
            Diensteanbieter jedoch nicht verpflichtet, übermittelte oder gespeicherte fremde
            Informationen zu überwachen.
        </p>

    </main>

    <?php require_once 'partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
