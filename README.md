# TeeTimeBuddy — Tag 3

## Änderungen und Ergänzungen zu Tag 2:

* **functions.php** um `istVoll(int $plaetze): bool` ergänzt — gibt `true` zurück, wenn keine freien Plätze mehr vorhanden sind.
* **functions.php** um `formatZeit(string $zeit): string` ergänzt — gibt die Uhrzeit im Format `HH:MM Uhr` aus.
* `badgePlaetze()` in **functions.php** von `if/else` auf `match(true)` umgebaut — drei Fälle: grün (> 3 Plätze), gelb (1–3 Plätze), rot (voll).
* `$ankuendigungen`-Array in **index.php** auf 8 Einträge erweitert; alle Golfclubs stammen aus `seed/data.json`, Spielernamen aus der Mitgliederliste.
* Kartenlayout in **index.php** auf `col-md-4` umgestellt (3 Karten pro Zeile); Uhrzeit und „Flight voll"-Hinweis werden jetzt angezeigt.
* **css/styles.css** um Card-Header- und Card-Footer-Styles ergänzt; CSS-Link in `index.php` eingebunden.

## Ziel heute

_(folgt)_

## Was du brauchst

_(folgt)_

## Was im Unterricht gemeinsam erarbeitet wurde

_(folgt)_

## Auftrag (Nachmittag, 90 Minuten)

_(folgt)_

## Hinweise

_(folgt)_

## Morgen früh

_(folgt)_

---

# TeeTimeBuddy — Tag 2

## Änderungen und Ergänzungen zu Tag 1:

* index.php wurde um Menü-Einträge für Spielangebote, Login und Registrierung erweitert.
* In index.php wird der aktuelle Name ausgegeben (noch hard-coded).
* Neu: **dummy.php** - eine Dummy-Seite, die mit mit zwei Parametern - Name und Tag - eigebunden werden kann, um noch nicht implementierte Funktionen / Seiten anzuzeigen.
* Neu: **teetimes.php, login.php, register.php** - binden jeweils dummy.php mit anderen Variablen ein. 


## Ziel heute

Du erweiterst `index.php` um eine dynamische Ankündigungsliste —
alle Inhalte kommen aus einem PHP-Array, kein statisches HTML mehr.

## Was du brauchst

- XAMPP gestartet (Apache läuft)
- Branch geladen: `git checkout tag-02-start`
- VS Code geöffnet, Terminal bereit (`Strg+Ö`)

## Was im Unterricht gemeinsam erarbeitet wurde

- GitHub-Zugang eingerichtet: `git clone`, `git checkout tag-02-start`
- `functions.php` angelegt mit `formatDatum()`, `formatPlatz()`, `badgePlaetze()`
- `require_once 'functions.php'` in `index.php` eingebunden
- `$ankuendigungen`-Array mit 2 Einträgen definiert
- `foreach`-Schleife mit Bootstrap-Karten aufgebaut
- Datum formatiert, Badges grün/rot je nach Verfügbarkeit

## Auftrag (Nachmittag, 90 Minuten)

### Aufgabe 1 — Weitere Ankündigungen hinzufügen
Ergänze das `$ankuendigungen`-Array um mindestens zwei weitere Einträge.
Variiere Platz, Datum, Lochanzahl, Spieler und Plätze — teste auch `'plaetze' => 0`.

### Aufgabe 2 — `istVoll()` anlegen und einsetzen
Lege in `functions.php` die Funktion an:
```php
function istVoll(int $plaetze): bool {
    return $plaetze <= 0;
}
```
Setze sie in `index.php` ein, um unterhalb des Badges einen Hinweistext anzuzeigen:
```php
<?php if (istVoll($a['plaetze'])): ?>
    <p class="text-danger small mt-1">Dieser Flight ist leider voll.</p>
<?php endif; ?>
```

### Aufgabe 3 — `badgePlaetze()` mit `match` umbauen
Ersetze das `if/else` in `badgePlaetze()` durch `match(true)`:
```php
$badge = match(true) {
    $plaetze > 3 => '<span class="badge bg-success">...</span>',
    $plaetze > 0 => '<span class="badge bg-warning text-dark">...</span>',
    default      => '<span class="badge bg-danger">Flight voll</span>',
};
```

### Aufgabe 4 — Layout verbessern
Passe das Kartenlayout mit Bootstrap an:
- Karten in `row` / `col-md-4` für mehr Karten nebeneinander
- Card-Header und Card-Footer gezielt einsetzen
- Eigene Styles in `css/style.css` ergänzen

### ✦ Optional
Funktion `formatZeit(string $zeit): string` ist bereits in `functions.php` —
stelle sicher, dass die Uhrzeit bei jeder Ankündigung formatiert ausgegeben wird.

**Ziel:** Die Seite zeigt mindestens 4 Ankündigungen als Bootstrap-Karten,
alle Inhalte kommen aus dem PHP-Array, Badges reagieren auf die Verfügbarkeit.

## Hinweise

- Ausgangsbasis: `git checkout tag-02-start`
- Debugging: `echo '<pre>'; print_r($ankuendigungen); echo '</pre>';`
- `match` prüft mit `===` — für `$plaetze > 0` daher `match(true)` verwenden
- `require_once` ganz oben in `index.php` — vor jeder Ausgabe

## Morgen früh

Kurzer Review: 2–3 Teilnehmer zeigen ihre erweiterte Kartenliste im Browser.  
Danach: Neuen Branch holen: `git pull` → `git checkout tag-03-start`

---
   
# TeeTimeBuddy — Tag 1

## Ziel heute

Du richtest deine Entwicklungsumgebung ein und erstellst die erste
Seite des Projekts.

## Was du brauchst

- XAMPP gestartet (Apache + MySQL laufen)
- Projektordner angelegt: `C:\xampp\htdocs\teetimebuddy\` (Windows)
  oder `/Applications/XAMPP/htdocs/teetimebuddy/` (Mac)
- VS Code geöffnet, Projektordner eingebunden

## Auftrag (Nachmittag, 90 Minuten)

Erstelle die Datei `index.php` im Projektordner.

Die Seite soll enthalten:
- Bootstrap 5 via CDN (im `<head>`)
- Eine Navbar mit:
  - Projektname „TeeTimeBuddy" links
  - Drei Menüpunkte rechts: Spielangebote, Login, Registrieren
- Einen Inhaltsbereich mit einer Begrüßung —
  dein Name soll per PHP `echo` ausgegeben werden

**Ziel:** Die Seite ist erreichbar unter:
`http://localhost/teetimebuddy/`

Navbar ist sichtbar, dein Name erscheint auf der Seite.

## Hinweise

- Bootstrap CDN-Link: https://getbootstrap.com → „Get started"
- PHP-Ausgabe: `<?php echo "Hallo Welt"; ?>`
- Speichere die Datei als `.php`, nicht als `.html`

## Morgen früh

Kurzer Review: 2–3 Teilnehmer zeigen ihre Lösung.