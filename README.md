# TeeTimeBuddy — Tag 10 — WEBP2 Themenfeldprüfung

## Projektstatus: MVP abgeschlossen ✓

TeeTimeBuddy ist als **Minimum Viable Product** fertiggestellt. Alle Kernfunktionen — Benutzerverwaltung, Ankündigungen, Teilnahmen, Profil mit Profilbild-Upload und Admin-Bereich — sind implementiert und lauffähig.

## Ziel heute

Themenfeldprüfung **WEBP2** — kein neuer Stoff, keine neuen Inhalte.

## Prüfungsrelevante Themen (Übersicht)

| Bereich | Konkrete Inhalte |
|---|---|
| PHP-Grundlagen | Variablen, Arrays, Kontrollstrukturen, Funktionen, `require`/`include` |
| Datenbankzugriff | PDO, `prepare()`, `execute()`, `fetch()`, `fetchAll()`, `rowCount()`, `lastInsertId()` |
| Prepared Statements | Named Parameters (`:name`), Schutz vor SQL-Injection |
| Formulare | GET vs. POST, Sticky Form, PRG-Pattern, Validierung |
| Sessions | `session_start()`, `$_SESSION`, `session_regenerate_id()`, `session_destroy()` |
| Sicherheit | `h()` / `htmlspecialchars()`, `password_hash()`, `password_verify()`, SQL-Injection, XSS |
| Datei-Upload | `$_FILES`, `UPLOAD_ERR_*`, `finfo_file()`, `move_uploaded_file()` |
| Datenbankdesign | Primärschlüssel, Fremdschlüssel, JOIN, Soft Delete, Transaktionen |



---

# TeeTimeBuddy — Tag 9 Start — Datei-Upload & Profilbild

## Änderungen und Ergänzungen zu Tag 8 (Nightly Build):

**Admin-Bereich (`admin/`)**

* **admin/partials/navbar.php** neu — Admin-Navigationsleiste mit `BASE_URL`-basierten Links (notwendig wegen Unterordner); Menüpunkte Dashboard / Mitglieder / Ankündigungen / Clubs; „← Zur App"- und Logout-Link rechts.
* **admin/index.php** neu (VF) — Admin-Dashboard: drei Kennzahl-Cards (Mitglieder, offene Ankündigungen, aktive Teilnahmen); Tabelle der letzten 5 Registrierungen; Zeilenklick öffnet Detailansicht via `?id=X` → `partials/mitglied_detail.php`; Zugriff nur mit Berechtigung `admin`.
* **admin/mitglieder.php** neu (VF) — Mitgliederverwaltung: Paginierung (Standard 25, wählbar 25/50/100); Sortierung nach Name / E-Mail / Datum / Club (auto-submit); Filter nach Name/E-Mail (LIKE), Club und Berechtigung; Berechtigung per Dropdown ändern (`UPDATE mitglieder SET berechtigungen`), POST-Redirect erhält Filter+Seite; Zeilenklick öffnet `partials/mitglied_detail.php`.
* **admin/ankuendigungen.php** neu (VF) — Ankündigungsverwaltung: alle Ankündigungen aller Status; Status-Filter (offen/voll/archiviert) mit Auto-Submit; Admin-Stornierung per POST (`UPDATE ankuendigungen SET status = 'archiviert'`) mit `confirm()`; Zeilenklick öffnet `partials/angebote_detail.php` via `from_view=admin`.
* **admin/clubs.php** neu (VF) — Club-Verwaltung: tabellarische Liste mit Logo-Thumbnail, Platz- und Mitgliederanzahl; Filter nach Name/Ort; Sortierung nach Name / Ort / Plätze / Mitglieder; Zeilenklick öffnet `partials/club_detail.php` zum Bearbeiten; „+ Neuer Club"-Button (`?new=1`); Club löschen mit `confirm()` + serverseitiger FK-Prüfung (Fehler wenn noch Mitglieder/Plätze zugeordnet); Logo-Upload (`uploads/club_logos/`, MIME-Prüfung per `finfo_file()`, max. 2 MB).
* **db/alter_v1.5.sql** neu — `ALTER TABLE golfclubs ADD COLUMN logo_pfad VARCHAR(255) NULL AFTER telefon` — einmalig in phpMyAdmin ausführen.

**Shared Partials**

* **partials/mitglied_detail.php** neu — Wiederverwendbare Detailansicht für ein Mitglied: Profilbild, Name, E-Mail, Club, Handicap, Spieltempo, Berechtigung, Registrierungsdatum; erwartet `$md` (Mitglied-Array mit `club_name`) und `$back_url`; Link zu `admin/mitglieder.php` zum Berechtigungswechsel; genutzt in `admin/index.php` und `admin/mitglieder.php`.
* **partials/club_detail.php** neu — Wiederverwendbare Bearbeitungsansicht für einen Club: Edit-Modus (`?id=X`) mit Stammdaten-Formular + Logo-Upload-Bereich; Neu-Modus (`?new=1`) ohne Logo/Löschen; Löschen-Button mit `confirm()` (nur im Edit-Modus); erwartet `$club`, `$back_url`, `$is_new`, `$redirect_qs`.
* **partials/angebote_detail.php** — `from_view=admin` als neuer Fall in `$back_url`-Logik ergänzt: führt zurück zu `admin/ankuendigungen.php` (mit aktivem Statusfilter als `?status=...`).
* **partials/navbar.php** — Admin-Link „⚙ Admin" (gelb) eingebaut — nur sichtbar wenn `in_array('admin', explode(',', $_SESSION['berechtigungen']))`.

**Sicherheit — `register.php` und `login.php`**

* **register.php** — `h()` bei allen Ausgaben (Sticky-Form-Werte, Fehlermeldungen, Club-Dropdown); E-Mail-Duplikat-Meldung neutralisiert (`'Diese E-Mail-Adresse kann nicht verwendet werden.'` — kein Hinweis auf Account-Existenz); `club_id` gegen geladene Club-IDs validiert (verhindert FK-Fehler bei manipuliertem POST); INSERT um fehlende Pflichtfelder ergänzt (`handicap = 0`, `spieltempo = 'normal'`, `berechtigungen = 'join,post'`); Flash-Meldung „Registrierung erfolgreich — bitte anmelden." vor Redirect zu `login.php`; Inline-Fehlermeldungen (`invalid-feedback`) direkt unter jedem Feld.
* **login.php** — `htmlspecialchars()` durch `h()` ersetzt.

## Ziel heute

`profil.php` erhält einen vollständigen Profilbild-Upload — vom Formular über Validierung bis zum Speichern in der Datenbank. Die Werkbank zeigt `$_FILES`, Fehlerbehandlung, MIME-Prüfung und `move_uploaded_file()` in vier Stufen.

## Was du brauchst

- XAMPP gestartet (Apache **und** MySQL laufen)
- Branch geladen: `git checkout tag-09-start`
- VS Code geöffnet, Terminal bereit (`Strg+Ö`)
- **Schema-Erweiterung:** Einmalig in phpMyAdmin ausführen (Datenbank `teetimebuddy` auswählen → Reiter „SQL"):
  ```sql
  ALTER TABLE golfclubs ADD COLUMN logo_pfad VARCHAR(255) NULL AFTER telefon;
  ```
- **macOS:** `uploads/profile_pics/` muss für Apache beschreibbar sein:
  ```bash
  chmod 777 /Applications/XAMPP/xamppfiles/htdocs/TeeTimeBuddy/uploads/profile_pics
  chmod 777 /Applications/XAMPP/xamppfiles/htdocs/TeeTimeBuddy/uploads/club_logos
  ```

## Was im Unterricht gemeinsam an Tag 9 erarbeitet wird/wurde:

- Admin-Bereich kurz vorgestellt (UE 1): `admin/index.php`, `admin/mitglieder.php`, `admin/ankuendigungen.php`, `admin/clubs.php` — VF, kein Selbstbauen
- Werkbank `practice/01_upload_demo.php` bis `04_upload_demo.php` schrittweise durchgespielt (UE 3):
  - Stufe 1: `enctype="multipart/form-data"`, `$_FILES` ausgeben und erklären
  - Stufe 2: `UPLOAD_ERR_*`-Konstanten auswerten, Fehlerbehandlung
  - Stufe 3: MIME-Typ per `finfo_file()` prüfen (nicht `$_FILES['type']`!), Größenlimit 2 MB
  - Stufe 4: `move_uploaded_file()`, sicherer Dateiname mit `uniqid()`
- `profil.php` Profilbild-Upload gemeinsam eingebaut (UE 4):
  - Formular: `enctype="multipart/form-data"`, `<input type="file" name="bild">`
  - Validierung: `UPLOAD_ERR_OK` → MIME → Größe
  - Sicherer Dateiname: `$_SESSION['mitglied_id'] . '.jpg'` (überschreibt altes Bild automatisch)
  - `move_uploaded_file()` nach `uploads/profile_pics/`
  - `UPDATE mitglieder SET profilbild_pfad = :pfad WHERE id = :mid`
  - Profilbild in `partials/navbar.php` (Avatar) und `partials/angebote_detail.php` (Mitspieler-Liste)

## Auftrag (Nachmittag, 90 Minuten)

### Prüfungsvorbereitung im Selbststudium

Der Nachmittag gehört der Vorbereitung auf die Themenfeldprüfung morgen.

**Empfohlene Ressourcen:**

- `README.md` — Tagesübersichten Tag 1–9: Was wurde wann gebaut und warum?
- `docs/TeeTimeBuddy_Spezifikation_v2.4.md` — vollständige Seitenbeschreibungen
- `docs/Datenbankarchitektur_v1.5.docx` — Schema, Tabellenbeziehungen, Entwurfsentscheidungen
- Werkbank-Dateien `practice/` — alle Demo-Dateien aus Tag 3–9 lauffähig im Browser

**Themen die in der Prüfung relevant sind:**

- PDO: `prepare()`, `execute()`, `fetch()`, `fetchAll()`, `rowCount()`, `lastInsertId()`
- Prepared Statements: Named Parameters (`:name`), Schutz vor SQL-Injection
- Sessions: `session_start()`, `$_SESSION`, `session_regenerate_id()`, `session_destroy()`
- Formulare: GET vs. POST, Sticky Form, PRG-Pattern, `$_FILES`, `enctype`
- Sicherheit: `h()` / `htmlspecialchars()`, `password_hash()`, `password_verify()`
- Datei-Upload: `$_FILES`, `UPLOAD_ERR_*`, `finfo_file()`, `move_uploaded_file()`
- Datenbankdesign: Primärschlüssel, Fremdschlüssel, JOIN, Soft Delete, Transaktionen

## Hinweise

- `uploads/profile_pics/` muss auf dem Server beschreibbar sein — macOS: `chmod 777` (siehe oben)
- Der Dateiname `$_SESSION['mitglied_id'] . '.jpg'` ist bewusst gewählt: ein neues Upload überschreibt das alte automatisch — kein Aufräumen nötig
- `finfo_file()` liest den echten MIME-Typ aus dem Dateiinhalt — `$_FILES['type']` kommt vom Browser und kann manipuliert sein
- `uploads/.htaccess` mit `php_flag engine off` verhindert, dass hochgeladene PHP-Dateien ausgeführt werden können
- `DEBUG_MODE` in `config.php` sollte auf `false` stehen — letzter Tag vor der Prüfung

## Morgen früh

Tag 10 ist die Themenfeldprüfung (WEBP2). Kein neuer Stoff — offene Fragen am Morgen klären.

---

# TeeTimeBuddy — Tag 8 Start — Sicherheit: XSS, SQL-Injection & Validierung

## Änderungen und Ergänzungen zu Tag 7:

* **index.php** — komplett als persönliches Dashboard neu gebaut: direkte Session-Prüfung (`if (!isset($_SESSION['mitglied_id']))`); Kennzahl-Widget (COUNT offener Angebote heute im eigenen Club); „Meine Flights" als Tabelle via LEFT JOIN `teilnahmen` + `CASE WHEN ersteller_id = :mid THEN 'Ersteller' ELSE 'Mitspieler' END AS rolle` + `WHERE ersteller_id = :mid3 OR (t.mitglied_id = :mid4 AND t.status = 'angemeldet')`; Toggle zwischen „Aktuell & künftig" und „Alle" (`?flights=aktuell|alle`); Zeilenklick öffnet Detailansicht via `angebote.php?id={a.id}&from_view=dashboard`.
* **angebote.php** — Direktsprung per `?id=X` ergänzt: ID-Lookup im geladenen `$angebote[]`-Array setzt `$view = 'detail'` und `$current_index` automatisch; Club-Filter wird bei Direktsprung (kein `club_id`-Parameter) deaktiviert; `$current_index ??=` verhindert Überschreiben durch View-Routing; `id` aus `$filter_qs` ausgenommen.
* **partials/angebote_detail.php** — `from_view=dashboard` → Zurück-Link führt zu `index.php` statt `angebote.php`; `from_view` wird durch Vor/Zurück-Links durchgeschleift (bleibt beim Blättern erhalten); Mitspieler-Liste ergänzt: eigene DB-Abfrage (JOIN `teilnahmen` → `mitglieder`, gefiltert auf `ankuendigung_id` und `status = 'angemeldet'`, sortiert nach `angemeldet_am`); Profilbild-Thumbnail mit Fallback auf `default.png`.
* **profil.php** neu — `nurEingeloggt()`; Profildaten laden mit JOIN `golfclubs` (`clubname`); drei Formulare: (1) Profildaten bearbeiten (vorname, nachname, handicap, spieltempo, bemerkung) mit Validierung + UPDATE + Session-Sync; (2) Passwort ändern mit `password_verify()` + `password_hash()` + UPDATE; (3) Profilbild-Platzhalter (Upload deaktiviert, folgt Tag 8); PRG-Pattern (Redirect + Flash nach jedem erfolgreichen Submit); Sticky Form bei Validierungsfehlern.
* **functions.php** — `h()` ergänzt: Kurzform für `htmlspecialchars($str, ENT_QUOTES, 'UTF-8')` — zentraler XSS-Schutz bei jeder Ausgabe.
* **partials/navbar.php** — Vorname ist jetzt Link auf `profil.php` (mit `active`-Markierung).
* **uploads/.htaccess** neu — `php_flag engine off` verhindert PHP-Ausführung im Upload-Verzeichnis.
* **uploads/profile_pics/** neu — Verzeichnis für Profilbilder angelegt (Seed liefert `default.png`).
* **practice/KI-JOIN.php** neu — Überschneidungsanalyse: Self-JOIN auf `teilnahmen`, Intervall-Überschneidungsbedingung (`TIMESTAMP()` + `ADDTIME('04:30:00')`) mit mathematischer Erklärung; `t2.ankuendigung_id > t1.ankuendigung_id` verhindert Doppelnennungen.

## Ziel heute

* Benutzereingaben als Angriffsfläche verstehen — `$_GET`, `$_POST`, `$_COOKIE`, `$_SERVER` sind potenziell feindlich.
* SQL-Injection live demonstrieren und durch Prepared Statements verhindern (Vertiefung).
* XSS (Cross-Site Scripting) als eigenständiges Angriffsmuster verstehen — klar abgrenzen von SQL-Injection.
* `h()` als zentrale Schutzfunktion in `functions.php` einbauen und konsequent anwenden.
* `login.php` mit `password_verify()` und `session_regenerate_id(true)` absichern.
* `registrierung.php` vollständig absichern: `h()`, Validierung, vage Fehlermeldungen.

## Was du brauchst

- XAMPP gestartet (Apache **und** MySQL laufen)
- Branch geladen: `git checkout tag-08-start`
- VS Code geöffnet, Terminal bereit (`Strg+Ö`)

## Was im Unterricht gemeinsam an Tag 8 erarbeitet wird/wurde:

- Werkbank `practice/01_sqli_auth.php` + `01_sqli_auth_sicher.php` — SQL-Injection: Authentication Bypass live demonstriert (UE 3):
  - Unsicher: String-Konkatenation, Payload `' OR '1'='1` umgeht Login
  - Sicher: Prepared Statement, Angriff wirkungslos
- Werkbank `practice/02_sqli_extract.php` + `02_sqli_extract_sicher.php` — Data Extraction (UE 3):
  - Unsicher: `SELECT *` + `' OR '1'='1' --` gibt komplette `mitglieder`-Tabelle inkl. `passwort_hash` aus
  - Sicher: Prepared Statement + nur benötigte Spalten
- Werkbank `practice/03_sqli_union.php` + `03_sqli_union_sicher.php` — UNION Attack (UE 3):
  - Unsicher: `' UNION SELECT email, passwort_hash FROM mitglieder --` über harmlose Club-Suche
  - Sicher: Prepared Statement, `%`-Wildcard in PHP angehängt (nicht im SQL-String)
- Werkbank `practice/04_xss_reflected.php` + `04_xss_reflected_sicher.php` — Reflected XSS (UE 4):
  - Unsicher: `<script>alert('XSS!')</script>` wird direkt ausgeführt
  - Sicher: `h()` wandelt `<` → `&lt;` — Script wird als Text angezeigt
- Werkbank `practice/05_xss_stored.php` + `05_xss_stored_sicher.php` + `05_xss_stored_reset.php` — Stored XSS (UE 4):
  - Unsicher: Script in DB gespeichert, trifft jeden Besucher
  - Sicher: `h()` bei der Ausgabe — Daten bleiben roh in der DB
- Werkbank `practice/06_xss_attr.php` + `06_xss_attr_sicher.php` — Attribut-Injection (UE 4):
  - Unsicher: `onerror`-Handler über manipuliertes `src`-Attribut
  - Sicher: `h()` mit `ENT_QUOTES` escaped auch `"` → `&quot;`
- `h()` in `functions.php` gemeinsam eingebaut (UE 4) und in bestehenden Dateien angewendet
- `login.php` im Plenum nachgebessert (UE 4): `password_verify()` + `session_regenerate_id(true)` vor Session-Befüllung

## Auftrag (Nachmittag, 90 Minuten)

### Teil 1 — `register.php` absichern (Pflicht, ~40 Min.)

1. **`h()` bei allen Ausgaben einbauen:**
   ```php
   value="<?= h($vorname) ?>"
   value="<?= h($email) ?>"
   <?= h($fehler['vorname'] ?? '') ?>
   ```
   Alle Sticky-Form-Werte und alle Fehlermeldungen absichern.

2. **Validierung verschärfen:**
   ```php
   $vorname = trim($_POST['vorname'] ?? '');
   $email   = trim($_POST['email']   ?? '');
   $pw      = $_POST['passwort']     ?? '';   // trim() NICHT bei Passwörtern!
   
   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $fehler['email']   = 'Ungültige E-Mail-Adresse';
   if (strlen($pw) < 8)                            $fehler['passwort'] = 'Mindestens 8 Zeichen';
   ```

3. **Vage Fehlermeldungen** — kein `'Diese E-Mail existiert bereits'`, stattdessen neutral formulieren.

4. **Test:** `<script>alert(1)</script>` als Vorname eingeben → muss als Text erscheinen, nicht ausgeführt werden.

### Teil 2 — `login.php` absichern (Pflicht, ~30 Min.)

1. SELECT nur per E-Mail — kein Passwort in der WHERE-Klausel:
   ```php
   $stmt = $pdo->prepare(
       'SELECT id, vorname, nachname, passwort_hash, berechtigungen
        FROM   mitglieder WHERE email = :email'
   );
   $stmt->execute([':email' => $email]);
   $mitglied = $stmt->fetch();
   ```

2. `password_verify()` und `session_regenerate_id(true)`:
   ```php
   if ($mitglied && password_verify($passwort, $mitglied['passwort_hash'])) {
       session_regenerate_id(true); // VOR Session-Befüllung!
       $_SESSION['mitglied_id']    = $mitglied['id'];
       $_SESSION['vorname']        = $mitglied['vorname'];
       $_SESSION['berechtigungen'] = $mitglied['berechtigungen'];
       header('Location: ' . BASE_URL . '/index.php');
       exit;
   } else {
       $fehler = 'E-Mail oder Passwort falsch.'; // bewusst vage!
   }
   ```

3. **Test:** Login mit falscher E-Mail → „E-Mail oder Passwort falsch" (nicht „E-Mail nicht gefunden"). Login korrekt → Redirect zu `index.php`.

### Optional

- `profil.php`: Passwort-ändern-Formular mit altem Passwort prüfen (`password_verify`) und neuem Hash speichern (`password_hash($neu, PASSWORD_DEFAULT)`)
- `h()` konsequent in `index.php`, `angebote.php`, `partials/` nachrüsten

## Hinweise

- `h()` immer bei der **Ausgabe** — nie beim Speichern in die DB. Daten roh speichern, kontextgerecht escapen.
- `trim()` bei Passwörtern **nicht** verwenden — ein Leerzeichen am Anfang kann beabsichtigt sein.
- `session_regenerate_id(true)` **vor** dem Befüllen der Session aufrufen — nicht danach.
- Die Demo-Dateien `01_sqli_*` bis `06_xss_*` gehören ausschließlich in `practice/` — nie ins Projektstammverzeichnis.
- `password_verify()` gibt `false` zurück wenn `$mitglied` leer ist — deshalb immer `$mitglied &&` voranstellen.

## Morgen früh

Kurzer Review: 2–3 Teilnehmer zeigen ihre `registrierung.php` — `<script>alert(1)</script>` als Vorname eingeben, erscheint als Text?  
Danach: `git pull` → `git checkout tag-09-start` — Datei-Upload: `$_FILES`, `enctype="multipart/form-data"`, `move_uploaded_file()`.

---

# TeeTimeBuddy — Tag 7 Start — JOINs & Relationen

## Änderungen und Ergänzungen zu Tag 6:

* **ankuendigung_erstellen.php** — vollständig implementiert: Platz-Dropdown aus DB (JOIN `golfclubs`), POST-Verarbeitung mit Validierung, Sticky Form, INSERT in `ankuendigungen` → `lastInsertId()` → INSERT in `teilnahmen`, Transaktion, Flash-Meldung, Redirect zu `index.php`.
* **teilnahme.php** neu — Mitspielen: INSERT in `teilnahmen` mit `ON DUPLICATE KEY UPDATE status = 'angemeldet'`; anschließend COUNT der aktiven Teilnehmer prüfen und Ankündigung auf `'voll'` setzen wenn `anzahl >= max_mitspieler`; Redirect mit Flash-Meldung.
* **stornierung.php** neu — Stornieren durch Ersteller: Ersteller-Prüfung per SELECT, dann `UPDATE ankuendigungen SET status = 'archiviert'`; `rowCount()` zur Erfolgskontrolle; Redirect mit Flash-Meldung.
* **zurueckziehen.php** neu — Zurückziehen durch Mitspieler: `UPDATE teilnahmen SET status = 'abgesagt'`; wenn Ankündigung vorher `'voll'` war und jetzt Platz frei ist, Status auf `'offen'` zurücksetzen; Redirect mit Flash-Meldung.
* **angebote.php** — Abfrage erweitert: `ist_angemeldet` via Unterabfrage ergänzt (Grundlage für Zurückziehen-Button); `ersteller_id` explizit selektiert (Grundlage für Stornieren-Button).
* **index.php** — JOIN-Abfrage ausgebaut: `plaetze`, `golfclubs`, `mitglieder` (Ersteller) und `anzahl_teilnehmer` via Unterabfrage.

## Ziel heute

* `index.php` wird zum persönlichen Dashboard — die Abfrage zeigt nur noch „Meine Flights" (Ankündigungen bei denen ich Ersteller oder angemeldeter Mitspieler bin), mit View-Toggle zwischen Karten- und Tabellenansicht. 
* Die Detailansicht `partials/angebote_detail.php` erhält eine Mitspieler-Liste. 
* Nachmittag: `profil.php` mit Mitgliedsdaten aus der DB.

## Was du brauchst

- XAMPP gestartet (Apache **und** MySQL laufen)
- Branch geladen: `git checkout tag-07-start`
- VS Code geöffnet, Terminal bereit (`Strg+Ö`)

## Was im Unterricht gemeinsam an Tag 7 erarbeitet wird/wurde:

- Werkbank `practice/01_join_demo.php` bis `10_join_demo.php` — 10 Abfrage-Aufgaben in drei Blöcken (UE 3):
  - Block A (1–3): einfache JOINs, COUNT, LIMIT
  - Block B (4–7): mehrere JOINs, Aggregation, HAVING, Unterabfragen
  - Block C (8–10): CASE WHEN, LEFT JOIN, OR-Bedingung — Grundlage für UE 4
- `index.php` auf „Meine Flights" umgestellt (UE 4):
  - Abfrage aus Aufgabe 9: LEFT JOIN `teilnahmen`, `CASE WHEN ersteller_id = :mid THEN 'Ersteller' ELSE 'Mitspieler' END AS rolle`
  - `WHERE ersteller_id = :mid3 OR (mitglied_id = :mid4 AND status = 'angemeldet')`
  - View-Toggle `$view = $_GET['view'] ?? 'karte'` + Einbindung bestehender Partials
- `partials/angebote_detail.php` — Mitspieler-Liste ergänzt (UE 4):
  - Abfrage aus Aufgabe 7: JOIN `teilnahmen` → `mitglieder` gefiltert auf `ankuendigung_id`
  - Profilbild-Platzhalter: `$m['profilbild_pfad'] ?? 'uploads/profile_pics/default.png'`

## Auftrag (Nachmittag, 90 Minuten)

### `profil.php` — Profilseite des eingeloggten Mitglieds

**Pflicht:**

1. Seite absichern mit `nurEingeloggt()`
2. Mitgliedsdaten aus DB laden:
   ```php
   SELECT m.*, g.name AS clubname
   FROM   mitglieder m
   JOIN   golfclubs g ON g.id = m.club_id
   WHERE  m.id = :mid
   ```
3. Anzeige: Vorname, Nachname, E-Mail, Handicap, Spieltempo, Club
4. Profilbild-Platzhalter einbauen — Upload folgt Tag 9:
   ```php
   $bild = $mitglied['profilbild_pfad'] ?? 'uploads/profile_pics/default.png';
   ```

**Optional:**

- Eigene Flights anzeigen (Abfrage aus `index.php` / `09_join_demo.php` übernehmen)
- Formular zum Bearbeiten von Spieltempo und Bemerkung (`UPDATE mitglieder SET ... WHERE id = :mid`)
- Passwort ändern mit `password_hash()`

## Hinweise

- `$_SESSION['mitglied_id']` ist der Parameter für alle Abfragen auf dieser Seite
- Der Profilbild-Platzhalter ist kein Fehler — `default.png` muss in `uploads/profile_pics/` liegen (im Seed enthalten)
- `JOIN golfclubs` liefert den Clubnamen — kein zweiter SELECT nötig
- Optional: `practice/09_join_demo.php` zeigt die Abfrage für die Flights-Liste bereits fertig

## Morgen früh

Kurzer Review: 2–3 Teilnehmer zeigen ihre `profil.php` im Browser.  
Danach: `git pull` → `git checkout tag-08-start` — Sicherheit: XSS, Eingabevalidierung, `password_verify()`.

---

# TeeTimeBuddy — Tag 6 Start - INSERT, UPDATE & DELETE

## Funktionale Erweiterungen nach Tag 5:

* **partials/angebote_detail.php** implementiert — Detailansicht für ein einzelnes Spielangebot: zweispaltiges Layout (links: Termin & Platz, rechts: Ankündiger & Spieler), Freie-Plätze-Badge im Card-Header, Bemerkungsfeld (nur wenn befüllt), Anmelden-Button (Platzhalter, noch nicht funktional).
* **partials/angebote_detail.php** — Vor-/Zurück-Navigation: Buttons blättern durch alle Ergebnisse des aktuellen Filters; an den Enden deaktiviert; Positions-Anzeige „Angebot X von N" als Breadcrumb-Ergänzung.
* **partials/angebote_detail.php** — Keyboard-Navigation: `←`/`→` blättert, `Esc` kehrt zur Liste zurück.
* **partials/angebote_detail.php** — Rücklink führt zum richtigen View (Karten oder Tabelle) per `from_view`-Parameter; alle aktiven Filter bleiben erhalten.
* **partials/angebote_karten.php** — Karten sind jetzt klickbar (ganzer Card-Bereich, `cursor:pointer`, `onclick`); Link enthält `view=detail`, `from_view=karte` und `index`; `formatDatum()` für einheitliche Datumsformatierung ergänzt; `$filter_qs ??= ''` als Nullsafe-Initialisierung.
* **partials/angebote_tabelle.php** — Detail-URL um `from_view=tabelle` erweitert, damit der Rücklink in der Detailansicht zur Tabelle zurückführt.
* **angebote.php** — Routing um `view=detail` erweitert; `$current_index` wird aus `$_GET['index']` gelesen und an das Partial übergeben; `from_view` aus `$filter_params` entfernt, damit der Parameter nicht in `$filter_qs` landet und sich nicht aufkumuliert.

## Änderungen und Ergänzungen zu Tag 5:

* **seed/index.php** — Bestätigungsformular eingebaut: GET zeigt Warnhinweis + Pflicht-Checkbox + „Seed jetzt ausführen" / „Abbrechen"; POST mit gesetzter Checkbox führt den Seed aus; POST ohne Checkbox zeigt Fehlermeldung — verhindert versehentliches Ausführen.
* **functions.php** — `nurMitBerechtigung()` korrigiert: Parameter `$rueckfall` beibehalten, aber Fallback-Kette (`HTTP_REFERER` → `STANDARD_STARTSEITE`) durch `$rueckfall ?: BASE_URL . '/error.php'` ersetzt — stellt sicher, dass die Flash-Meldung immer auf einer Seite landet, die `flash.php` einbindet.

* **welcome.php** überarbeitet — TeeTimeBuddy-Überschrift im Hero-Bereich entfernt (Logo oben links reicht); Feature-Karten mit hellem grünen Hintergrund (`#eaf4ee`) und vergrößerten Icons (`3.5rem`).
* **partials/navbar.php** — Toggler-Button und alle Nav-Links werden auf `welcome.php` ausgeblendet; alle anderen Seiten unverändert.
* **config.php** — `define('BASE_URL', ...)` ergänzt (automatisch aus `$_SERVER['DOCUMENT_ROOT']` + `__DIR__` berechnet, kein Hardcoding); `STANDARD_STARTSEITE` nutzt jetzt `BASE_URL`.
* **functions.php** — `nurEingeloggt()` setzt Flash-Meldung (`'Bitte melde dich an.'`, Typ `warning`) vor dem Redirect zu `BASE_URL . '/login.php'` — löst auch das Redirect-Problem aus Unterordnern (z. B. `seed/`).
* **functions.php** — `nurMitBerechtigung()` ersetzt die bisherige Fallback-Kette durch Flash-Meldung (`'Du hast keine Berechtigung für diese Seite.'`, Typ `danger`) + Redirect zu `BASE_URL . '/error.php'`; Parameter `$rueckfall` entfernt.
* **partials/flash.php** neu — liest `$_SESSION['meldung']` und `$_SESSION['meldung_typ']`, gibt Bootstrap-Alert aus, löscht beide Session-Variablen nach Anzeige.
* **error.php** neu — Fehlerseite für eingeloggte Mitglieder ohne ausreichende Berechtigung; zeigt Flash-Meldung oder generischen Fallback-Text; bietet „← Zum Dashboard"-Button.
* **login.php** — bindet `partials/flash.php` ein, damit die Warning-Meldung nach `nurEingeloggt()`-Redirect sichtbar wird.
* **index.php** — `nurEingeloggt()` entfernt; stattdessen direkte Session-Prüfung (`if (!isset($_SESSION['mitglied_id']))`) mit Redirect zu `welcome.php` — Index ist die Dashboard-Seite und soll nicht-eingeloggte Nutzer zur Landing-Page schicken, nicht zur Login-Seite.

## Aufgaben aus Tag 5:

* **index.php** — manuelle Session-Prüfung (`if (!isset($_SESSION['mitglied_id']))`) durch `nurEingeloggt()` ersetzt.
* **register.php** — `require_once 'config.php'` + `require_once 'db/db.php'` durch `require_once 'init.php'` ersetzt.
* **seed/index.php** — `require_once '../init.php'` + `nurMitBerechtigung('seed')` ergänzt.
* **DAY05-CHECKLIST.md** neu — Funktionstestliste mit 26 Testfällen für alle Tag-5-Änderungen.

## Ziel heute

`ankuendigung_erstellen.php` ermöglicht das Anlegen neuer Spielangebote — mit INSERT in `ankuendigungen` und automatischem Eintrag des Erstellers in `teilnahmen`. Die drei Teilnahme-Handler (`teilnahme.php`, `stornierung.php`, `zurueckziehen.php`) steuern Beitreten, Zurückziehen und Stornieren.

## Was du brauchst

- XAMPP gestartet (Apache **und** MySQL laufen)
- Branch geladen: `git checkout tag-06-start`
- VS Code geöffnet, Terminal bereit (`Strg+Ö`)

## Was im Unterricht gemeinsam an Tag 6 erarbeitet wird/wurde:

- `practice/01_insert_demo.php` bis `04_insert_demo.php` schrittweise durchgespielt (Werkbank UE 3):
  - Stufe 1: INSERT in `ankuendigungen`, alle Werte hardcodiert
  - Stufe 2: gleicher INSERT, Werte aus `$_POST` (Mini-Formular)
  - Stufe 3: `lastInsertId()` → INSERT in `teilnahmen` (Ersteller automatisch eintragen)
  - Stufe 4: beide INSERTs in einer Transaktion (`beginTransaction` / `commit` / `rollBack`)
- `ankuendigung_erstellen.php` gemeinsam im Plenum gebaut (UE 4):
  - Seitenabsicherung mit `nurMitBerechtigung('post')`
  - Platz-Dropdown aus DB (SELECT mit JOIN auf `golfclubs`)
  - POST-Verarbeitung mit Validierung und Sticky Form
  - INSERT in `ankuendigungen` → `lastInsertId()` → INSERT in `teilnahmen`
  - Transaktion, Flash-Meldung, Redirect zu `index.php`
- `partials/angebote_detail.php` (VF) in UE 5 vorgestellt: Buttons Mitspielen / Zurückziehen / Stornieren
- Grundgerüst `teilnahme.php` gemeinsam begonnen (UE 5): Seitenabsicherung, POST-Check, `ankuendigung_id` aus `$_POST`

## Auftrag (Nachmittag, 90 Minuten)

### Teil 1 — `teilnahme.php` (~40 Min.)

Das Grundgerüst haben wir gemeinsam begonnen. Ergänze:

1. Ankündigung aus DB laden — existiert sie? Status = `'offen'`?
2. INSERT in `teilnahmen` mit `ON DUPLICATE KEY UPDATE status = 'angemeldet'`
3. Neuen COUNT der aktiven Teilnehmer prüfen — wenn `anzahl >= max_mitspieler`: `UPDATE ankuendigungen SET status = 'voll'`
4. Redirect zu `angebote.php` mit Flash-Meldung

```php
require_once 'init.php';
nurEingeloggt();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/angebote.php');
    exit;
}

$ankuendigung_id = (int)($_POST['ankuendigung_id'] ?? 0);
if (!$ankuendigung_id) {
    header('Location: ' . BASE_URL . '/angebote.php');
    exit;
}

// → hier weiterbauen: Ankündigung laden, INSERT, COUNT, Status aktualisieren
```

### Teil 2 — `stornierung.php` (~20 Min.)

Nur für den Ersteller der Ankündigung:

1. `require_once 'init.php'` + `nurEingeloggt()`, nur POST akzeptieren
2. Ersteller-Prüfung: `SELECT ersteller_id FROM ankuendigungen WHERE id = :id`
3. Wenn OK: `UPDATE ankuendigungen SET status = 'archiviert' WHERE id = :id AND ersteller_id = :mid`
4. Redirect zu `angebote.php` mit Flash-Meldung

### Teil 3 — `zurueckziehen.php` (~20 Min.)

Für Mitspieler (nicht Ersteller):

1. `require_once 'init.php'` + `nurEingeloggt()`, nur POST akzeptieren
2. `UPDATE teilnahmen SET status = 'abgesagt' WHERE ankuendigung_id = :aid AND mitglied_id = :mid`
3. Neuen COUNT prüfen — wenn Ankündigung vorher `'voll'` war und jetzt wieder Platz frei ist: `UPDATE ankuendigungen SET status = 'offen'`
4. Redirect zu `angebote.php` mit Flash-Meldung

## Hinweise

- `teilnahme.php` zuerst — sie ist die komplexeste. `stornierung.php` und `zurueckziehen.php` danach.
- Der "Mitspielen"-Button kommt aus `partials/angebote_detail.php` (VF) — `ankuendigung_id` landet als Hidden-Field im POST.
- `ON DUPLICATE KEY UPDATE` verhindert Doppeleinträge auf DB-Ebene — kein manuelles SELECT vorher nötig.
- `rowCount()` nach UPDATE gibt 0 zurück wenn keine Zeile geändert wurde — nützlich für Fehlerbehandlung.
- Debugging: `var_dump($_POST)` zeigt was ankommt.
- Musterlösung wird morgen früh beim Review besprochen.

## Morgen früh

Kurzer Review: 2–3 Teilnehmer zeigen `teilnahme.php` im Browser.  
Danach: `git pull` → `git checkout tag-07-start` — JOINs vertiefen & Profilseite.


---

# TeeTimeBuddy — Tag 5 — Sessions, Login & Seitenschutz

## Änderungen und Ergänzungen zu Tag 4:

* **db/schema_v1.4.sql** neu — neue Spalte `berechtigungen SET('join','post','seed','admin') NOT NULL DEFAULT 'join'` in `mitglieder`; `seed/index.php` muss erneut aufgerufen werden.
* **seed/data.json** erweitert — alle Kursteilnehmer eingetragen mit individuellen Berechtigungen; Login-Passwort für alle: `test1234`.
* **config.php** um `define('STANDARD_STARTSEITE', 'index.php')` ergänzt — Fallback-Ziel für `nurMitBerechtigung()`.
* **partials/navbar.php** erweitert — zeigt bei eingeloggtem User Vorname + Logout-Button, sonst Login-Link.
* **index.php**, **angebote.php** — per `nurEingeloggt()` geschützt; binden `init.php` ein.
* **seed/index.php** — per `nurMitBerechtigung('seed')` geschützt.
* Neu: **practice/** erweitert:
  * `practice/session_demo.php` — Session-Lebenszyklus isoliert (S0–S4): setzen, lesen, prüfen, beenden
  * `practice/01_login_demo.php` bis `practice/05_login_demo.php` — Login-Logik in 5 Bausteinen aufgebaut
  * `practice/user_demo.php` — Seitenschutz-Demo + Session-Inhalt + Logout-Button
  * `practice/logout_demo.php` — Session sauber beenden, Redirect zu `05_login_demo.php`

## Ziel heute

`login.php` prüft E-Mail und Passwort gegen die Datenbank und speichert den eingeloggten User in `$_SESSION`. Alle relevanten Seiten sind mit `nurEingeloggt()` oder `nurMitBerechtigung()` abgesichert.

## Was du brauchst

- XAMPP gestartet (Apache **und** MySQL laufen)
- Branch geladen: `git checkout tag-05-start`
- VS Code geöffnet, Terminal bereit (`Strg+Ö`)
- **Seed erneut ausführen:** `seed/index.php` aufrufen — Schema v1.4 ist neu

## Was im Unterricht gemeinsam an Tag 5 erarbeitet wird/wurde:

- `practice/session_demo.php` gemeinsam durchgespielt: Session setzen → F5 → Wert bleibt → session_destroy()
- `practice/01_login_demo.php` bis `05_login_demo.php` schrittweise aufgebaut (Bausteine B1–B5):
  - B1: `session_start()`, POST-Weiche, Login-Formular
  - B2: `$_POST` auslesen, `debug_table()`, Sticky E-Mail (kein Sticky Passwort)
  - B3: `require db.php`, SELECT per E-Mail, `fetch()`
  - B4: `password_verify()`, vage Fehlermeldung
  - B5: `$_SESSION` befüllen (`mitglied_id`, `vorname`, `nachname`, `berechtigungen`), Redirect zu `user_demo.php`
- `practice/user_demo.php` getestet: direkt aufrufen → Redirect (Seitenschutz live erlebt)
- `init.php` gemeinsam erstellt, alle Seiten umgestellt
- `nurEingeloggt()` und `nurMitBerechtigung()` in `functions.php` ergänzt
- `STANDARD_STARTSEITE` in `config.php` eingetragen
- `login.php` aus Werkbank übernommen + Bootstrap-Layout + `partials/navbar.php`
  - Bereits eingeloggte User werden sofort zu `index.php` weitergeleitet
- `logout.php` erstellt — `$_SESSION = []`, `session_destroy()`, Redirect zu `login.php`
- `partials/navbar.php` erweitert: eingeloggter User sichtbar

## Auftrag (Nachmittag, 90 Minuten)

### Teil 1 — Alle Seiten auf `init.php` umstellen (~20 Min.)

Ersetze in allen Seiten die einzelnen `require`-Zeilen durch:

```php
require_once 'init.php';          // im Root
require_once '../init.php';       // in Unterordnern (z. B. seed/)
```

Betrifft: `index.php`, `angebote.php`, `registrierung.php`, `seed/index.php`.

### Teil 2 — Seiten absichern (~30 Min.)

Füge nach `require_once 'init.php'` den Seitenschutz ein:

```php
// index.php, angebote.php:
nurEingeloggt();

// seed/index.php:
nurMitBerechtigung('seed');
```

`registrierung.php` bleibt öffentlich — kein Schutz nötig.

### Teil 3 — Navbar testen (~20 Min.)

- Login → Navbar zeigt Vorname + Logout-Button
- Logout → Navbar zeigt Login-Link
- `index.php` direkt ohne Login aufrufen → Redirect zu `login.php`

### ✦ Optional

Lege `ankuendigung_erstellen.php` als Platzhalter an und schütze ihn:

```php
require_once 'init.php';
nurMitBerechtigung('post');
// Inhalt folgt auf Tag 6
```

## Hinweise

- `session_start()` muss die erste PHP-Anweisung sein — vor jeder Ausgabe (sonst „headers already sent")
- Passwort-Felder haben **kein** `value`-Attribut — Sicherheitsregel, nie sticky machen
- `$_SESSION` befüllen: nur das Nötigste — keine sensiblen Daten wie `passwort_hash`
- `DEBUG_MODE` in `config.php` auf `false` setzen bevor Feierabend gemacht wird
- `seed/index.php` kann jederzeit erneut aufgerufen werden — setzt alle Daten zurück

## Morgen früh

Kurzer Review: 2–3 Teilnehmer zeigen Login + abgesicherte Seite im Browser.  
Danach: `git pull` → `git checkout tag-06-start` — INSERT, UPDATE & DELETE.

---

# TeeTimeBuddy — Tag 4 — Formulare: GET, POST & Registrierung

## Änderungen und Ergänzungen zu Tag 3:

* **config.php** um `define('DEBUG_MODE', false)` ergänzt — steuert das `debug.php`-Modul.
* **db/db.php**, **practice/db.php**, **seed/seed.php** — binden jetzt `config.php` ein (Konstanten nicht mehr doppelt definiert).
* **angebote.php** — Filtervariablen (`$filter_datum_von` etc.) durch `$_GET`-Parameter ersetzt; Datum-Filter-Formular mit Sticky Form eingebaut.
* **tools/debug.php** neu — aus der Werkbank in den `tools/`-Ordner übernommen; per `require_once __DIR__ . '/tools/debug.php'` in alle Projektseiten einbindbar.
* **registrierung.php** neu — POST-Formular für neue Mitglieder mit Validierung, Sticky Form, `password_hash()`, INSERT und Redirect.
* Neu: **practice/** erweitert:
  * `practice/get_demo.php` — GET-Formular-Demo
  * `practice/debug.php` — Debug-Modul (Werkbank-Version)
  * `practice/debug_demo.php` — Vorführ-Seite für das Debug-Modul
  * `practice/post_demo.php` — POST-Formular-Demo
* **partials/navbar.php** neu — Navigationsleiste aus allen Seiten extrahiert und in eine gemeinsame Partial-Datei ausgelagert; wird per `require_once 'partials/navbar.php'` in `index.php`, `angebote.php` und `dummy.php` eingebunden.
* **Navbar-Logo** — kombinierter Markenschriftzug: „TeeTime" in Weiß/Bold (`brand-teetime`), „Buddy" in Kursivschrift mit grünem Akzent (`brand-buddy`); CSS-Klassen in `css/styles.css` definiert.
* **Navbar-Hintergrund** — Farbe von Bootstrap-Dunkelgrau auf Waldgrün (`#1a4a35`) umgestellt; aktiver Menüpunkt wird per `basename($_SERVER['PHP_SELF'])` automatisch hervorgehoben.

## Ziel heute

`angebote.php` filtert Spielangebote über URL-Parameter (`$_GET`). Neue Mitglieder können sich über `registrierung.php` registrieren.

## Was du brauchst

- XAMPP gestartet (Apache **und** MySQL laufen)
- Branch geladen: `git checkout tag-04-start`
- VS Code geöffnet, Terminal bereit (`Strg+Ö`)

## Was im Unterricht gemeinsam an Tag 4 erarbeitet wird/wurde:

- `practice/get_demo.php` aufbauen: Formular-Grundgerüst, `$_GET` auslesen, Sticky Form, `htmlspecialchars()`
- `practice/debug.php` gemeinsam entwickelt und in `get_demo.php` demonstriert — F12 → Konsole
- Schritt-für-Schritt-Übernahme ins Projekt: `$filter_datum_von = $_GET['datum'] ?? null;` in `angebote.php` — eine Zeile ändert sich, Prepared Statement bleibt identisch
- `debug.php` ins Projektstammverzeichnis kopiert, `DEBUG_MODE` in `config.php` eingetragen
- `practice/post_demo.php` aufbauen: POST-Methode, `$_SERVER['REQUEST_METHOD']`-Weiche, `$_POST` auslesen, Devtools-Demo (Network-Tab → Payload)
- `registrierung.php` gemeinsam entwickelt (Stufen B1–B6):
  - B1: Formular anzeigen (`method="post"`, Vorname, Nachname, E-Mail, Passwort, Wiederholung)
  - B2: `$_POST` auslesen, `$istPost`-Weiche
  - B3: Validierung — `empty(trim())`, `filter_var(FILTER_VALIDATE_EMAIL)`, Passwortlänge, Passwörter übereinstimmend
  - B4: Fehlermeldungen pro Feld unterhalb des Inputs
  - B5: Sticky Form — alle Felder außer Passwort-Felder
  - B6: `password_hash()`, INSERT via Prepared Statement, `header('Location: index.php')` + `exit`

## Auftrag (Nachmittag, 90 Minuten)

### Teil 1 — Lochanzahl-Filter in `angebote.php` (~25 Min.)

Ergänze das Filter-Formular um einen Lochanzahl-Select:

```php
$filter_loch = $_GET['loch'] ?? null;
```

```html
<select name="loch">
    <option value="">-- alle --</option>
    <option value="9"  <?= $filter_loch === '9'  ? 'selected' : '' ?>>9 Löcher</option>
    <option value="18" <?= $filter_loch === '18' ? 'selected' : '' ?>>18 Löcher</option>
</select>
```

Binde `$filter_loch` in die dynamische WHERE-Klausel ein (liegt bereits aus Tag 3 vor).

### Teil 2 — Club-Filter in `angebote.php` (~30 Min.)

Ergänze einen Club-Select mit Werten aus der Datenbank:

```php
$filter_club_id = $_GET['club_id'] ?? null;

// Clubs für Dropdown laden:
$clubs = $pdo->query('SELECT id, name FROM golfclubs ORDER BY name')->fetchAll();
```

```html
<select name="club_id">
    <option value="">-- alle Clubs --</option>
    <?php foreach ($clubs as $club): ?>
        <option value="<?= $club['id'] ?>"
            <?= $filter_club_id == $club['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($club['name']) ?>
        </option>
    <?php endforeach; ?>
</select>
```

Binde `$filter_club_id` in die WHERE-Klausel ein.

### Teil 3 — Abschluss (~20 Min.)

- Alle Filter-Felder sticky machen (Datum-Feld aus dem Vormittag prüfen)
- `<a href="angebote.php">Filter zurücksetzen</a>` einbauen
- Alle Filter-Kombinationen im Browser testen — URL-Parameter in der Adressleiste beobachten

### ✦ Optional

```php
$filter_hcp_max    = $_GET['hcp_max']    ?? null;  // Handicap-Filter
$filter_spieltempo = $_GET['spieltempo'] ?? null;  // entspannt / normal / zuegig
```

- Handicap: zwei `<input type="number">` für min/max, `BETWEEN :hcp_min AND :hcp_max` in WHERE
- Spieltempo: `<select>` mit den drei Werten, `m.spieltempo = :spieltempo` in WHERE

## Hinweise

- Ausgangspunkt für `angebote.php`: Datum-Filter aus dem Vormittag liegt bereits vor
- `debug_table($_GET, '$_GET')` zeigt sofort welche Parameter ankamen — in der Konsole prüfen (F12)
- `DEBUG_MODE` in `config.php` auf `false` setzen bevor Feierabend gemacht wird
- `seed/index.php` kann jederzeit erneut aufgerufen werden — setzt alle Daten zurück
- `header('Location: ...')` muss vor jeglichem HTML-Output stehen — sonst „Headers already sent"

## Morgen früh

Kurzer Review: 2–3 Teilnehmer zeigen ihre `angebote.php` mit Lochanzahl- und Club-Filter.  
Danach: `git pull` → `git checkout tag-05-start` — Sessions, Login und Seitenschutz.

---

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
- `index.php`: hardcodiertes `$ankuendigungen`-Array entfernt, `require_once 'db/db.php'` eingebunden, Abfrage aus `practice/test.php` übernommen, `foreach`-Schleife angepasst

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