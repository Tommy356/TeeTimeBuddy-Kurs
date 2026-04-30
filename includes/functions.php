<?php
// =============================================================
//  TeeTimeBuddy – Hilfsfunktionen
//  Datei   : includes/functions.php
//  Zweck   : Wiederverwendbare Funktionen für die gesamte App.
//            Kein HTML, keine Datenbankzugriffe – nur reine
//            Logik (leicht testbar, leicht wartbar).
//  Aufruf  : require_once __DIR__ . '/../includes/functions.php';
// =============================================================


// =============================================================
//  ABSCHNITT A – Formatierung
//  Funktionen, die Rohdaten in lesbare Ausgaben umwandeln.
//  Alle Ausgaben mit htmlspecialchars() gesichert (XSS-Schutz).
// =============================================================

/**
 * Formatiert ein Handicap-Wert für die Anzeige.
 * DGV-Konvention: Plus-Handicaps mit führendem "+", Rest normal.
 *
 * Beispiele:
 *   formatHandicap(18.4)  → "18,4"
 *   formatHandicap(0.0)   → "0,0"
 *   formatHandicap(-2.3)  → "+2,3"  (Plus-HCP ist negativ in der DB)
 *
 * @param  float  $handicap  Handicap-Wert aus der Datenbank
 * @return string            Formatierter Handicap-String
 */
function formatHandicap(float $handicap): string
{
    if ($handicap < 0) {
        // Negatives Vorzeichen → Plus-Handicap (besser als Scratch)
        return '+' . number_format(abs($handicap), 1, ',', '');
    }
    return number_format($handicap, 1, ',', '');
}


/**
 * Formatiert ein Datenbankdatum (YYYY-MM-DD) in deutsches Format.
 *
 * Beispiele:
 *   formatDatum('2025-06-15')          → "So., 15.06.2025"
 *   formatDatum('2025-06-15', false)   → "15.06.2025"
 *
 * @param  string $datum       Datum im Format YYYY-MM-DD
 * @param  bool   $mitWochentag  Wochentag voranstellen?
 * @return string              Formatiertes Datum
 */
function formatDatum(string $datum, bool $mitWochentag = true): string
{
    $ts = strtotime($datum);
    if ($ts === false) {
        return htmlspecialchars($datum, ENT_QUOTES, 'UTF-8');
    }

    $wochentage = ['So.', 'Mo.', 'Di.', 'Mi.', 'Do.', 'Fr.', 'Sa.'];
    $tag        = $wochentage[(int) date('w', $ts)];
    $formatiert = date('d.m.Y', $ts);

    return $mitWochentag
        ? htmlspecialchars("$tag, $formatiert", ENT_QUOTES, 'UTF-8')
        : htmlspecialchars($formatiert, ENT_QUOTES, 'UTF-8');
}


/**
 * Formatiert eine Datenbankzeit (HH:MM:SS) als "HH:MM Uhr".
 *
 * Beispiel:
 *   formatZeit('09:00:00')  → "09:00 Uhr"
 *
 * @param  string $zeit  Zeit im Format HH:MM:SS
 * @return string        Formatierte Zeit
 */
function formatZeit(string $zeit): string
{
    $ts = strtotime($zeit);
    if ($ts === false) {
        return htmlspecialchars($zeit, ENT_QUOTES, 'UTF-8');
    }
    return date('H:i', $ts) . ' Uhr';
}


/**
 * Gibt den deutschen Label für einen Platz-ENUM-Wert zurück.
 *
 * Beispiele:
 *   formatPlatz('nord')       → "Platz Nord"
 *   formatPlatz('kurzplatz')  → "Kurzplatz"
 *
 * @param  string $platz  Enum-Wert: 'nord' | 'sued' | 'kurzplatz'
 * @return string         Lesbarer Platzname
 */
function formatPlatz(string $platz): string
{
    $labels = [
        'nord'      => 'Platz Nord',
        'sued'      => 'Platz Süd',
        'kurzplatz' => 'Kurzplatz',
    ];
    $label = $labels[$platz] ?? ucfirst($platz);
    return htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
}


/**
 * Gibt den deutschen Label für ein Spieltempo zurück.
 *
 * @param  string $tempo  Enum-Wert: 'entspannt' | 'normal' | 'zuegig'
 * @return string         Lesbares Tempo-Label
 */
function formatSpieltempo(string $tempo): string
{
    $labels = [
        'entspannt' => 'Entspannt',
        'normal'    => 'Normal',
        'zuegig'    => 'Zügig',
    ];
    $label = $labels[$tempo] ?? ucfirst($tempo);
    return htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
}


// =============================================================
//  ABSCHNITT B – Berechnungen
//  Funktionen, die aus Datenbankwerten neue Werte ableiten.
// =============================================================

/**
 * Berechnet die Anzahl freier Plätze in einem Flight.
 * Berücksichtigt nur aktive Teilnahmen (status = 'angemeldet').
 *
 * Beispiel:
 *   max_mitspieler = 3, angemeldete = 2  → 1 freier Platz
 *   max_mitspieler = 2, angemeldete = 2  → 0 freie Plätze
 *
 * @param  int $maxMitspieler   Maximale Mitspieler laut Ankündigung
 * @param  int $angemeldete     Anzahl aktiver Teilnahmen
 * @return int                  Freie Plätze (min. 0)
 */
function countFreiePlaetze(int $maxMitspieler, int $angemeldete): int
{
    return max(0, $maxMitspieler - $angemeldete);
}


/**
 * Gibt ein Profilbild-HTML-Element zurück —
 * entweder als <img> (wenn Bild vorhanden) oder als Initialen-Kreis.
 *
 * @param  string|null $pfad      Profilbild-Pfad aus der DB
 * @param  string      $vorname   Vorname für Initiale und Alt-Text
 * @param  string      $nachname  Nachname für Alt-Text
 * @param  int         $groesse   Durchmesser in Pixel (Standard: 38)
 * @return string                 HTML-String
 */
function profilbildHtml(?string $pfad, string $vorname, string $nachname, int $groesse = 38): string
{
    $initiale  = h(mb_substr($vorname, 0, 1));
    $altText   = h($vorname . ' ' . $nachname);
    $stilBase  = "width:{$groesse}px; height:{$groesse}px; border-radius:50%; flex-shrink:0;";
    $fontSize  = round($groesse * 0.45);

    if (!empty($pfad)) {
        return sprintf(
            '<img src="%s" alt="%s" style="%s object-fit:cover; border:2px solid var(--farbe-gruen-blass);">',
            h($pfad),
            $altText,
            $stilBase
        );
    }

    return sprintf(
        '<div style="%s background:var(--farbe-gruen-blass); color:var(--farbe-gruen);
                     display:flex; align-items:center; justify-content:center;
                     font-size:%dpx; font-weight:700;">%s</div>',
        $stilBase,
        $fontSize,
        $initiale
    );
}

/**
 * Prüft, ob ein Mitglied als "Neumitglied" gilt.
 * Definition: Eintrittsdatum liegt weniger als 2 Jahre zurück.
 *
 * Warum hier statt in SQL? Für Anzeige-Logik in PHP
 * (z.B. Badge "Neumitglied" im Profil).
 * Für DB-Filterung besser direkt in der SQL-WHERE-Klausel.
 *
 * @param  string|null $eintrittsdatum  Datum im Format YYYY-MM-DD
 * @return bool                         true = Neumitglied
 */
function istNeumiglied(?string $eintrittsdatum): bool
{
    if ($eintrittsdatum === null) {
        return false;
    }
    $grenze = strtotime('-2 years');
    return strtotime($eintrittsdatum) > $grenze;
}


/**
 * Berechnet, wie viele Tage eine Ankündigung noch in der Zukunft liegt.
 * Negative Werte bedeuten: Ankündigung liegt in der Vergangenheit.
 *
 * Beispiele:
 *   tageBisAnkuendigung('2025-06-15')  → 3   (in 3 Tagen)
 *   tageBisAnkuendigung('2025-06-10')  → -2  (vor 2 Tagen)
 *
 * @param  string $datum  Datum im Format YYYY-MM-DD
 * @return int            Anzahl Tage (positiv = Zukunft)
 */
function tageBisAnkuendigung(string $datum): int
{
    $heute = strtotime(date('Y-m-d'));
    $ziel  = strtotime($datum);
    return (int) round(($ziel - $heute) / 86400);
}


// =============================================================
//  ABSCHNITT C – Sicherheit & Eingabeverarbeitung
//  Funktionen für sichere Verarbeitung von Benutzereingaben.
//  Ergänzt die Prepared Statements auf Ausgabe-Ebene.
// =============================================================

/**
 * Gibt einen POST-Wert bereinigt zurück.
 * Trimmt Whitespace und gibt einen Fallback zurück, falls leer.
 *
 * Beispiel:
 *   // $_POST['name'] = "  Lena  "
 *   post('name')         → "Lena"
 *   post('fehlt', 'x')  → "x"
 *
 * @param  string $key      Schlüssel in $_POST
 * @param  string $default  Fallback-Wert (Standard: leerer String)
 * @return string           Bereinigter Wert
 */
function post(string $key, string $default = ''): string
{
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
}


/**
 * Gibt einen GET-Wert bereinigt zurück.
 *
 * @param  string $key      Schlüssel in $_GET
 * @param  string $default  Fallback-Wert
 * @return string           Bereinigter Wert
 */
function get(string $key, string $default = ''): string
{
    return isset($_GET[$key]) ? trim((string) $_GET[$key]) : $default;
}


/**
 * Gibt einen Wert XSS-sicher für die HTML-Ausgabe aus.
 * Shorthand für htmlspecialchars() mit sinnvollen Defaults.
 *
 * Verwendung: echo h($variable);  (statt direktem echo)
 *
 * @param  string|null $wert  Zu escapender Wert
 * @return string             HTML-sicherer String
 */
function h(?string $wert): string
{
    if ($wert === null) {
        return '';
    }
    return htmlspecialchars($wert, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


/**
 * Prüft, ob ein String eine gültige E-Mail-Adresse ist.
 *
 * @param  string $email  Zu prüfende E-Mail
 * @return bool           true = gültig
 */
function istGueltigeEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}


/**
 * Prüft, ob ein Datum im Format YYYY-MM-DD gültig und
 * nicht in der Vergangenheit liegt.
 *
 * @param  string $datum  Datum im Format YYYY-MM-DD
 * @return bool           true = gültig und in der Zukunft
 */
function istZukuenftigesDatum(string $datum): bool
{
    $ts = strtotime($datum);
    if ($ts === false) {
        return false;
    }
    return $ts >= strtotime(date('Y-m-d'));
}


// =============================================================
//  ABSCHNITT D – Session & Authentifizierung
//  Hilfsfunktionen für das Login-System (Tag 5).
// =============================================================

/**
 * Gibt die ID des eingeloggten Mitglieds zurück.
 * Gibt null zurück, wenn niemand eingeloggt ist.
 *
 * @return int|null  Mitglieds-ID oder null
 */
function eingeloggteMitgliedId(): ?int
{
    return $_SESSION['mitglied_id'] ?? null;
}


/**
 * Prüft, ob ein Mitglied eingeloggt ist.
 *
 * @return bool  true = eingeloggt
 */
function istEingeloggt(): bool
{
    return eingeloggteMitgliedId() !== null;
}


/**
 * Schützt eine Seite: Leitet zur Login-Seite weiter,
 * wenn kein Mitglied eingeloggt ist.
 * In jeder geschützten Seite als erste Zeile aufrufen.
 *
 * Verwendung: nurEingeloggt();
 */
function nurEingeloggt(): void
{
    if (!istEingeloggt()) {
        header('Location: /teetimebuddy/login.php?hinweis=bitte_einloggen');
        exit;
    }
}