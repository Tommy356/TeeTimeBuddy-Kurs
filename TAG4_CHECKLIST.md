# TeeTimeBuddy — Tag 4 Checkliste

---

## Teil A — Vormittag (Unterricht): Ausstehende Schritte aus Tag 3

Diese Schritte gehören zur gemeinsamen Erarbeitung und müssen vor dem Nachmittagsauftrag abgeschlossen sein.

### A1 — `db/db.php` anlegen

- [ ] Neue Datei `db/db.php` erstellen
- [ ] Verbindungslogik aus `practice/db.php` übernehmen (identischer Inhalt)
- [ ] Testen: `localhost/TeeTimeBuddy/index.php` aufrufen (noch kein Fehler, aber Array noch hartcodiert)

```php
<?php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'teetimebuddy');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('<p style="color:red;font-family:monospace;">DB-Fehler: '
        . htmlspecialchars($e->getMessage()) . '</p>');
}
```

---

### A2 — `index.php` auf Datenbank umstellen

- [ ] `require_once 'db/db.php';` ganz oben im PHP-Block einfügen
- [ ] Das hardcodierte `$ankuendigungen`-Array entfernen
- [ ] Abfrage aus `practice/05_count.php` übernehmen (`prepare` / `execute` / `fetchAll`)
- [ ] `foreach`-Schleife anpassen — neue Feldnamen aus der Datenbank:

| Alt (hartcodiertes Array) | Neu (Datenbankfeld) |
|---|---|
| `$a['platz']` | `$a['platz']` *(CONCAT-Alias, unverändert)* |
| `$a['datum']` | `$a['datum']` |
| `$a['zeit']` | `$a['startzeit']` |
| `$a['lochs']` | `$a['loch_anzahl']` |
| `$a['spieler']` | `$a['vorname'] . ' ' . $a['nachname']` |
| `$a['plaetze']` | `$a['max_mitspieler'] - ($a['anzahl_teilnehmer'] - 1)` |

- [ ] Testen: `localhost/TeeTimeBuddy/index.php` — Karten kommen jetzt aus der Datenbank

---

## Teil B — Nachmittag (90 Min.): Neuer Auftrag

### B1 — `config.php` anlegen (~30 Min.)

- [ ] Datei `config.php` im Projektstammverzeichnis erstellen:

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

- [ ] `practice/db.php` anpassen:
  - Die vier `define('DB_…')`-Zeilen entfernen
  - Ganz oben einfügen: `require_once __DIR__ . '/../config.php';`

- [ ] `db/db.php` anpassen:
  - Die vier `define('DB_…')`-Zeilen entfernen
  - Ganz oben einfügen: `require_once __DIR__ . '/../config.php';`

- [ ] `seed/seed.php` anpassen:
  - `define('SEED_DB_HOST'…)`, `SEED_DB_NAME`, `SEED_DB_USER`, `SEED_DB_PASS`, `SEED_PASSWORT` entfernen
  - `define('SEED_ANZAHL_MITGLIEDER'…)` und die weiteren Steuerparameter entfernen
  - Ganz oben einfügen: `require_once __DIR__ . '/../config.php';`
  - Im DSN-String in `seed_datenbank()`: `SEED_DB_HOST` → `DB_HOST`, `SEED_DB_USER` → `DB_USER`, `SEED_DB_PASS` → `DB_PASS`

- [ ] Testen: `seed/index.php` aufrufen — Seed läuft durch
- [ ] Testen: `index.php` aufrufen — Karten erscheinen noch

---

### B2 — `angebote.php` anlegen, Stufe 2 — Pflicht (~60 Min.)

- [ ] Neue Datei `angebote.php` im Projektstammverzeichnis anlegen
- [ ] `require_once 'db/db.php';` einbinden
- [ ] Vollständige SQL-Abfrage aus `practice/05_count.php` übernehmen (als Ausgangspunkt)
- [ ] Filtervariablen ganz oben definieren (vor der Abfrage):

```php
$filter_datum_von = '2026-06-18';
$filter_datum_bis = '2026-06-28';
$filter_loch      = 18;
$filter_club_id   = 1;
```

- [ ] Dynamische WHERE-Klausel aufbauen:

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

- [ ] Verschiedene Filterkombinationen ausprobieren (Werte oben ändern, Ausgabe prüfen)
- [ ] Testen: `localhost/TeeTimeBuddy/angebote.php` — gefilterte Ergebnisse erscheinen

---

### B3 — `angebote.php` erweitern, Stufe 3 — Erweiterung

- [ ] Zwei weitere Filtervariablen ergänzen:

```php
$filter_hcp_max    = 20.0;
$filter_spielmodus = 'zuegig';
```

- [ ] Zwei weitere Bedingungen in den `if`-Block einfügen:

```php
if ($filter_hcp_max !== null) {
    $bedingungen[] = 'm.handicap <= :hcp_max';
    $params[':hcp_max'] = $filter_hcp_max;
}
if ($filter_spielmodus !== null) {
    $bedingungen[] = 'm.spieltempo = :spielmodus';
    $params[':spielmodus'] = $filter_spielmodus;
}
```

- [ ] Testen: Ergebnisliste ändert sich je nach Filterwert

---

## Abschluss-Check

- [ ] `seed/index.php` läuft fehlerfrei durch
- [ ] `index.php` zeigt Karten aus der Datenbank (kein hartcodiertes Array mehr)
- [ ] `angebote.php` reagiert korrekt auf alle Filterkombinationen
- [ ] `config.php` ist die einzige Stelle, an der DB-Zugangsdaten definiert werden
