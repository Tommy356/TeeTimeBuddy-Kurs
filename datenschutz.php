<?php
require_once 'init.php';
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy – Datenschutzerklärung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="assets/img/logo-icon-transparent.svg">
    <link href="css/styles.css?v=3" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    <?php require_once 'partials/navbar.php'; ?>

    <main class="container py-5" style="max-width:720px">

        <h1 class="mb-1">Datenschutzerklärung</h1>
        <p class="text-muted small mb-4">Stand: <?= date('d.m.Y') ?></p>

        <!-- 1. Verantwortlicher -->
        <h2 class="h5 mt-4">1. Verantwortlicher</h2>
        <p>
            Verantwortlicher im Sinne der Datenschutz-Grundverordnung (DSGVO) ist:<br><br>
            Thomas Krautter<br>
            TK IT-Consulting<br>
            Rahmer Straße 22G, 40489 Düsseldorf<br>
            E-Mail: <a href="mailto:info@teetimebuddy.de">info@teetimebuddy.de</a><br>
            Telefon: +49 203 55249 885
        </p>

        <!-- 2. Erhobene Daten -->
        <h2 class="h5 mt-4">2. Welche Daten werden erhoben?</h2>

        <h3 class="h6 mt-3">Registrierung und Profil</h3>
        <p>
            Bei der Registrierung erheben wir: Vorname, Nachname, E-Mail-Adresse, Passwort
            (gespeichert als bcrypt-Hash, niemals im Klartext), sowie den gewählten Golfclub.
            Optional können Sie in Ihrem Profil zusätzliche Angaben hinterlegen: Handicap,
            Spieltempo, Geschlecht, Eintrittsdatum, persönliche Bemerkungen sowie ein Profilbild.
        </p>

        <h3 class="h6 mt-3">Nutzungsdaten (Flights)</h3>
        <p>
            Erstellte Spielankündigungen (Flights) enthalten: gewählter Golfplatz, Datum,
            Startzeit, Anzahl Löcher, maximale Teilnehmerzahl und optionale Bemerkungen.
            Teilnahmen werden mit Zeitstempel erfasst.
        </p>

        <h3 class="h6 mt-3">Technische Daten (Session)</h3>
        <p>
            Zur Authentifizierung verwendet TeeTimeBuddy ein technisch notwendiges Session-Cookie
            (<code>PHPSESSID</code>). Dieses Cookie enthält keine personenbezogenen Daten,
            sondern lediglich eine zufällige Sitzungs-ID. Es wird beim Schließen des Browsers
            gelöscht und erfordert keine Einwilligung (§ 25 Abs. 2 Nr. 2 TDDDG).
        </p>

        <!-- 3. Zweck und Rechtsgrundlage -->
        <h2 class="h5 mt-4">3. Zweck und Rechtsgrundlage der Verarbeitung</h2>
        <p>
            Die Verarbeitung Ihrer Daten dient ausschließlich dem Betrieb der Plattform –
            der Koordination von Golfrunden innerhalb einer Clubgemeinschaft. Rechtsgrundlage
            ist Art. 6 Abs. 1 lit. b DSGVO (Vertragserfüllung bzw. vorvertragliche Maßnahmen).
            Für technisch notwendige Cookies gilt § 25 Abs. 2 Nr. 2 TDDDG.
        </p>

        <!-- 4. Speicherdauer -->
        <h2 class="h5 mt-4">4. Speicherdauer</h2>
        <p>
            Ihre Profildaten werden gespeichert, solange Ihr Konto aktiv ist. Nach Löschung
            Ihres Kontos werden personenbezogene Daten unverzüglich entfernt, sofern keine
            gesetzlichen Aufbewahrungspflichten entgegenstehen. Session-Cookies werden beim
            Abmelden oder beim Schließen des Browsers gelöscht.
        </p>

        <!-- 5. Weitergabe an Dritte -->
        <h2 class="h5 mt-4">5. Weitergabe an Dritte</h2>

        <h3 class="h6 mt-3">Hosting (IONOS)</h3>
        <p>
            Die Webseite wird bei der IONOS SE, Elgendorfer Str. 57, 56410 Montabaur,
            gehostet. IONOS verarbeitet als Auftragsverarbeiter technische Zugriffsdaten
            (Server-Logs inkl. IP-Adressen) gemäß Art. 28 DSGVO. Es besteht ein
            Auftragsverarbeitungsvertrag.
        </p>

        <h3 class="h6 mt-3">Bootstrap-CDN (jsDelivr)</h3>
        <p>
            Zur Darstellung der Benutzeroberfläche wird das Bootstrap-Framework über das
            Content Delivery Network jsDelivr (<a href="https://www.jsdelivr.com" target="_blank" rel="noopener">cdn.jsdelivr.net</a>,
            Prosus NV, Burg. s'Jacob Laan 92, 2252 BG, Niederlande) eingebunden. Beim
            Laden der Seite baut Ihr Browser eine direkte Verbindung zu jsDelivr auf,
            wobei Ihre IP-Adresse übertragen wird. Rechtsgrundlage ist Art. 6 Abs. 1
            lit. f DSGVO (berechtigtes Interesse an einer effizienten und zuverlässigen
            Darstellung der Webseite). Eine Datenübertragung in Drittländer findet nur
            im Rahmen der Standardvertragsklauseln der EU statt.
        </p>

        <p>
            Darüber hinaus werden Ihre Daten nicht an Dritte weitergegeben. Es gibt keine
            Einbindung von Werbenetzwerken, Analyse-Diensten oder sozialen Medien.
        </p>

        <!-- 6. Betroffenenrechte -->
        <h2 class="h5 mt-4">6. Ihre Rechte</h2>
        <p>Sie haben gegenüber dem Verantwortlichen folgende Rechte:</p>
        <ul>
            <li><strong>Auskunft</strong> über Ihre gespeicherten Daten (Art. 15 DSGVO)</li>
            <li><strong>Berichtigung</strong> unrichtiger Daten (Art. 16 DSGVO)</li>
            <li><strong>Löschung</strong> Ihrer Daten (Art. 17 DSGVO)</li>
            <li><strong>Einschränkung</strong> der Verarbeitung (Art. 18 DSGVO)</li>
            <li><strong>Datenübertragbarkeit</strong> (Art. 20 DSGVO)</li>
            <li><strong>Widerspruch</strong> gegen die Verarbeitung (Art. 21 DSGVO)</li>
        </ul>
        <p>
            Zur Ausübung Ihrer Rechte wenden Sie sich bitte an:
            <a href="mailto:info@teetimebuddy.de">info@teetimebuddy.de</a>
        </p>

        <!-- 7. Beschwerderecht -->
        <h2 class="h5 mt-4">7. Beschwerderecht bei der Aufsichtsbehörde</h2>
        <p>
            Sie haben das Recht, sich bei einer Datenschutz-Aufsichtsbehörde zu beschweren.
            Die zuständige Behörde für Nordrhein-Westfalen ist:
        </p>
        <p>
            Landesbeauftragte für Datenschutz und Informationsfreiheit NRW<br>
            Postfach 20 04 44, 40102 Düsseldorf<br>
            Telefon: 0211 38424-0<br>
            E-Mail: <a href="mailto:poststelle@ldi.nrw.de">poststelle@ldi.nrw.de</a>
        </p>

    </main>

    <?php require_once 'partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
