<?php
//require_once 'bootstrap.php';
// Funktion zum Formatieren von Datumsangaben
// Sie nimmt ein Datum als String entgegen und gibt es im Format "Tag.Monat.Jahr" zurück
function formatDatum(string $datum): string {
    return date('d.m.Y', strtotime($datum));
}
// Funktion zum sicheren Ausgeben von Platznamen
// Sie verhindert XSS-Angriffe, indem sie Sonderzeichen in HTML-Entities umwandelt
function formatPlatz(string $platz): string {
    return htmlspecialchars($platz, ENT_QUOTES, 'UTF-8');
}
// Funktion zum Erstellen eines Badges für die Anzahl der freien Plätze
function badgePlaetze(int $plaetze): string {
    if ($plaetze > 0) {
        return '<span class="badge bg-success">' . $plaetze . ' Plätze frei</span>';
    }
    return '<span class="badge bg-danger">Flight voll</span>';
}
?>