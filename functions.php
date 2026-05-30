<?php
//require_once 'bootstrap.php';
function formatDatum(string $datum): string {
    return date('d.m.Y', strtotime($datum));
}

function formatZeit(string $zeit): string {
    return date('H:i', strtotime($zeit)) . ' Uhr';
}

function formatPlatz(string $platz): string {
    return htmlspecialchars($platz, ENT_QUOTES, 'UTF-8');
}

function badgePlaetze(int $plaetze): string {
    $badge = match(true) {
        $plaetze > 3 => '<span class="badge bg-success">' . $plaetze . ' Plätze frei</span>',
        $plaetze > 0 => '<span class="badge bg-warning text-dark">' . $plaetze . ' Plätze frei</span>',
        default      => '<span class="badge bg-danger">Flight voll</span>',
    };
    return $badge;
}

function istVoll(int $plaetze): bool {
    return $plaetze <= 0;
}
?>