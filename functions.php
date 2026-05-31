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
        $plaetze > 3 => '<span class="badge bg-success">' . $plaetze . ' Plätze frei</span>',  // grün: viel Platz
        $plaetze > 0 => '<span class="badge bg-warning text-dark">' . $plaetze . ' Plätze frei</span>',  // gelb: wenig Platz
        default      => '<span class="badge bg-danger">Flight voll</span>',  // rot: kein Platz mehr
    };
    return $badge;
}

// Gibt true zurück, wenn keine freien Plätze mehr vorhanden sind.
function istVoll(int $plaetze): bool {
    return $plaetze <= 0;
}
?>