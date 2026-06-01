# TeeTimeBuddy — Tag 3 - Umstellung auf Datenbank

## Änderungen und Ergänzungen zu Tag 2:

* **functions.php** um `istVoll(int $plaetze): bool` ergänzt — gibt `true` zurück, wenn keine freien Plätze mehr vorhanden sind.
* **functions.php** um `formatZeit(string $zeit): string` ergänzt — gibt die Uhrzeit im Format `HH:MM Uhr` aus.
* `badgePlaetze()` in **functions.php** von `if/else` auf `match(true)` umgebaut — drei Fälle: grün (> 3 Plätze), gelb (1–3 Plätze), rot (voll).
* `$ankuendigungen`-Array in **index.php** auf 8 Einträge erweitert; alle Golfclubs stammen aus `seed/data.json`, Spielernamen aus der Mitgliederliste.
* Kartenlayout in **index.php** auf `col-md-4` umgestellt (3 Karten pro Zeile); Uhrzeit und „Flight voll"-Hinweis werden jetzt angezeigt.
* **css/styles.css** um Card-Header- und Card-Footer-Styles ergänzt; CSS-Link in `index.php` eingebunden.
* Neu: **db/** — enthält das Datenbankschema:
  * `db/schema_v1.3.sql` — legt Datenbank `teetimebuddy` und alle 5 Tabellen an (`golfclubs`, `plaetze`, `mitglieder`, `ankuendigungen`, `teilnahmen`)
* Neu: **seed/** — Entwickler-Werkzeug zum Befüllen der Datenbank:
  * `seed/seed.php` — Funktionsbaustein: baut Verbindung auf, spielt Schema ein, liest `data.json` und befüllt alle Tabellen
  * `seed/index.php` — Seed-UI: ruft `seed_datenbank()` auf und zeigt Ausführungsprotokoll im Browser
  * `seed/data.json` — Stammdaten: Golfclubs, Plätze und Mitglieder-Vorlagen
* Neu: **practice/** — leerer Ordner; dient als Werkbank für den Unterricht
* Neu: **docs/** — enthält Projekt-relevante Dokumente (nicht funktional).
  * `docs/Datenbankarchitektur_v1.3.docx` — Ausführliche Dokumentation der Datenbank-Struktur

## Ziel heute

`index.php` zeigt dieselbe Ausgabe wie Ende Tag 2 — aber alle Daten kommen jetzt aus der Datenbank.

## Was du brauchst

- XAMPP gestartet (Apache **und MySQL** laufen)
- Branch geladen: `git checkout tag-03-start`
- VS Code geöffnet, Terminal bereit (`Strg+Ö`)

## Was im Unterricht gemeinsam an Tag 3 erarbeitet wird/wurde:

- Neue Projektstruktur erklärt: `db/`, `seed/`, `practice/`, `docs/`
- `seed/index.php` aufgerufen — Datenbank mit Testdaten befüllt
- `practice/db.php` angelegt: PDO-Verbindung mit `new PDO(...)`, `try/catch`, `ERRMODE_EXCEPTION`, `FETCH_ASSOC`
- `practice/..` schrittweise aufgebaut (5 Stufen):
  - Stufe 0: (`00_connect.php`) → Verbindung testen (`var_dump($pdo)`)
  - Stufe 1: (`01_select.php`) → Minimalabfrage aus `ankuendigungen` (`prepare / execute / fetchAll`)
  - Stufe 2: (`02_join_plaetze.php`) → `JOIN plaetze` → `platzname`
  - Stufe 3: (`03_join_golfclubs.php`) → `JOIN golfclubs` → `clubname`, `CONCAT(...) AS platz`
  - Stufe 4: (`04_join_mitglieder.php`) → `JOIN mitglieder` → `vorname`, `nachname`
  - Stufe 5: (`05_count.php`) → Unterabfrage `COUNT(*)` → `anzahl_teilnehmer`, freie Plätze berechnen
- Übernahme der Funktionalität aus der Werkbank (Sandbox) ins Projekt:
- `db/db.php` aus `practice/db.php` übernommen
- `index.php`: hardcodiertes `$ankuendigungen`-Array entfernt, `require_once 'db/db.php'` eingebunden, Abfrage aus `practice/05_count.php` übernommen, `foreach`-Schleife angepasst

## Auftrag (Nachmittag, 90 Minuten)

### Teil 1 — `config.php` anlegen (~30 Min.)

Erstelle `config.php` im Projektstammverzeichnis:

```php
<?php
// Datenbankverbindung
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'teetimebuddy');
define('DB_USER', 'root');
define('DB_PASS', '');

// Seed-Konfiguration
define('SEED_PASSWORT',              'test1234');
define('SEED_ANZAHL_MITGLIEDER',     15);
define('SEED_ANTEIL_NEUMITGLIEDER',  0.3);
define('SEED_ANZAHL_ANKUENDIGUNGEN', 20);
define('SEED_TAGE_ZEITRAUM',         14);
```

Binde `config.php` in alle betroffenen Dateien ein und entferne die doppelten Konstanten:
- `practice/db.php` → `require_once __DIR__ . '/../config.php';`
- `db/db.php` → `require_once __DIR__ . '/../config.php';`
- `seed/seed.php` → `require_once __DIR__ . '/../config.php';`

**Testen:** `seed/index.php` und `index.php` aufrufen — läuft alles noch?

### Teil 2 — `angebote.php` mit dynamischen Filtern (~60 Min.)

Erstelle `angebote.php` im Projektstammverzeichnis. Ausgangspunkt ist die vollständige Abfrage aus `practice/test.php` (Stufe 5).
 

#### Stufe 2 — Pflicht

Definiere diese Filtervariablen ganz oben (vor der Abfrage):

```php
$filter_datum_von = '2026-06-18';  // Ankündigungen ab diesem Datum
$filter_datum_bis = '2026-06-28';  // Ankündigungen bis zu diesem Datum
$filter_loch      = 18;            // nur 18-Loch-Runden (null = alle)
$filter_club_id   = 1;             // nur dieser Club (null = alle Clubs)
```

Baue die WHERE-Klausel dynamisch auf — nur aktive Filter werden angehängt:

```php
$bedingungen = [
    'a.status != \'archiviert\'',
    'a.datum >= CURDATE()',
];
$params = [];

if ($filter_datum_von !== null) {
    $bedingungen[] = 'a.datum >= :datum_von';
    $params[':datum_von'] = $filter_datum_von;
}
if ($filter_datum_bis !== null) {
    $bedingungen[] = 'a.datum <= :datum_bis';
    $params[':datum_bis'] = $filter_datum_bis;
}
if ($filter_loch !== null) {
    $bedingungen[] = 'a.loch_anzahl = :loch';
    $params[':loch'] = $filter_loch;
}
if ($filter_club_id !== null) {
    $bedingungen[] = 'g.id = :club_id';
    $params[':club_id'] = $filter_club_id;
}

$sql .= ' WHERE ' . implode(' AND ', $bedingungen);
```

Probiere verschiedene Filterkombinationen aus — ändere die Werte oben und prüfe die Ausgabe.

#### ✦ Stufe 3 — Erweiterung

Ergänze zwei weitere Filter:

```php
$filter_hcp_max    = 20.0;       // nur Ersteller mit HCP ≤ diesem Wert
$filter_spielmodus = 'zuegig';   // entspannt / normal / zuegig
```

Hinweis: `JOIN mitglieder` ist bereits in der Abfrage vorhanden.
- Handicap: `m.handicap <= :hcp_max`
- Spielmodus: `m.spieltempo = :spielmodus`

## Hinweise

- Ausgangspunkt für `angebote.php`: Abfrage aus `practice/...` übernehmen — nicht neu schreiben
- `angebote.php` gehört ins Projektstammverzeichnis, nicht in `practice/`
- Filtervariablen ganz oben definieren — vor der Abfrage
- `implode(' AND ', $bedingungen)` setzt die WHERE-Klausel korrekt zusammen
- Debugging: `var_dump($sql)` und `var_dump($params)` zeigen was wirklich ausgeführt wird
- `seed/index.php` kann jederzeit erneut aufgerufen werden — setzt alle Daten zurück
- Sobald `angebote.php` funktioniert, kann die Datei `teetimes.php` entfernt werden, und der Eintrag "*Spielangebote*" im Navigationsmenü mit der neuen Datei `angebote.php` verlinkt werden.

## Morgen früh

Kurzer Review: 2–3 Teilnehmer zeigen ihre `angebote.php` mit verschiedenen Filterkombinationen.  
Danach: `$filter_datum_von`, `$filter_loch` etc. durch `$_GET`-Parameter ersetzen — das ist Tag 4.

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