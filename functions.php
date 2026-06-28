<?php
//require_once 'bootstrap.php';

// Wandelt ein ISO-Datum (z. B. "2026-06-15") in das deutsche Format "15.06.2026" um.
function formatDatum(string $datum): string {
    return date('d.m.Y', strtotime($datum));
}

// Wandelt eine Zeitangabe (z. B. "09:00") in "09:00 Uhr" um.
function formatZeit(string $zeit): string {
    return date('H:i', strtotime($zeit)) . ' Uhr';
}

// Gibt den Platznamen sicher aus – verhindert XSS durch Umwandlung von Sonderzeichen.
function formatPlatz(string $platz): string {
    return htmlspecialchars($platz, ENT_QUOTES, 'UTF-8');
}

// Gibt einen farbigen Bootstrap-Badge zurück, der die freien Plätze anzeigt.
// match(true) prüft die Bedingungen der Reihe nach und führt den ersten
// zutreffenden Zweig aus – ähnlich wie if/elseif/else, aber als Ausdruck.
function badgePlaetze(int $plaetze): string {
    $badge = match(true) {
        $plaetze > 3 => '<span class="badge bg-primary">' . $plaetze . ' Plätze frei</span>',  // grün: viel Platz
        $plaetze > 0 => '<span class="badge bg-warning text-dark">' . $plaetze . ' Plätze frei</span>',  // gelb: wenig Platz
        default      => '<span class="badge bg-danger">Flight voll</span>',  // rot: kein Platz mehr
    };
    return $badge;
}

// Gibt true zurück, wenn keine freien Plätze mehr vorhanden sind.
function istVoll(int $plaetze): bool {
    return $plaetze <= 0;
}

// Kurzform für htmlspecialchars() — XSS-Schutz bei jeder Ausgabe.
function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Prüft, ob der Benutzer eingeloggt ist – wenn nicht, wird er zur Login-Seite weitergeleitet.
function nurEingeloggt(): void {
    if (!isset($_SESSION['mitglied_id'])) {
        $_SESSION['meldung']     = 'Bitte melde dich an.';
        $_SESSION['meldung_typ'] = 'warning';
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

// Prüft, ob der Benutzer die angegebene Berechtigung hat – wenn nicht, wird er zurückgeleitet.
// $rueckfall kann eine URL sein, zu der der Benutzer zurückgeleitet wird, wenn er nicht die Berechtigung hat.
// Falls $rueckfall nicht angegeben ist, wird zuerst die HTTP_REFERER geprüft, und wenn die auch nicht vorhanden 
// ist, wird zur STANDARD_STARTSEITE weitergeleitet.
function nurMitBerechtigung(string $berechtigung, string $rueckfall = ''): void {
    nurEingeloggt(); // Schritt 1: erst Login prüfen

    // Schritt 2: Berechtigung prüfen
    $berechtigungen = explode(',', $_SESSION['berechtigungen'] ?? '');

    if (!in_array($berechtigung, $berechtigungen)
     && !in_array('admin', $berechtigungen)) { // admin = Wildcard

        $_SESSION['meldung']     = 'Du hast keine Berechtigung für diese Seite.';
        $_SESSION['meldung_typ'] = 'danger';

        // Explizites Ziel oder immer error.php — nur Seiten, die flash.php einbinden
        $ziel = $rueckfall ?: BASE_URL . '/error.php';

        header('Location: ' . $ziel);
        exit;
    }
}

?>