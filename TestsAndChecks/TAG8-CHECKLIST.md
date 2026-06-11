# TeeTimeBuddy — Tag 8 · Funktionstest-Checkliste

## Vorbereitung

- XAMPP gestartet (Apache + MySQL laufen)
- `git checkout tag-08-start` ausgeführt
- Alle Aufgaben des Tages erledigt:
  - `registrierung.php` — `h()` bei allen Ausgaben, Validierung verschärft, vage Fehlermeldungen
  - `login.php` — SELECT nur per E-Mail, `password_verify()`, `session_regenerate_id(true)`
  - `functions.php` — `h()` vorhanden und einsatzbereit
- Werkbank-Demos in `practice/` vorhanden (`01_sqli_*` bis `06_xss_*`)
- `seed/index.php` aufgerufen und Seed erfolgreich abgeschlossen
- Browser-Cache geleert (Cmd+Shift+R / Strg+Shift+R)

---

## Testablauf

| # | Seite / Aktion | Erwartetes Ergebnis | OK? |
|---|---|---|---|
| **functions.php — h()** |
| 1 | `h('<script>alert(1)</script>')` in einer Testausgabe aufrufen | Ausgabe: `&lt;script&gt;alert(1)&lt;/script&gt;` — kein Alert | ☐ |
| 2 | `h('"test"')` aufrufen | `&quot;test&quot;` — Anführungszeichen escaped | ☐ |
| 3 | `h("O'Brien")` aufrufen | `O&#039;Brien` — einfaches Anführungszeichen escaped | ☐ |
| **registrierung.php — XSS-Schutz** |
| 4 | `<script>alert(1)</script>` als Vorname eingeben und absenden (Validierungsfehler provozieren) | Script wird als Text angezeigt — kein Alert ausgeführt | ☐ |
| 5 | `"><img src=x onerror=alert(1)>` als E-Mail eingeben | Wird als Text angezeigt — kein Alert | ☐ |
| 6 | Sticky Form prüfen: ungültige Daten eingeben und absenden | Eingegebene Werte bleiben sichtbar — alle durch `h()` escaped | ☐ |
| **registrierung.php — Validierung** |
| 7 | Ungültige E-Mail-Adresse eingeben (z. B. `kein-at`) | Fehlermeldung „Ungültige E-Mail-Adresse" | ☐ |
| 8 | Passwort mit weniger als 8 Zeichen eingeben | Fehlermeldung „Mindestens 8 Zeichen" | ☐ |
| 9 | Bereits vorhandene E-Mail erneut registrieren | Neutrale Fehlermeldung — kein Hinweis „E-Mail existiert bereits" | ☐ |
| 10 | Passwort mit führendem Leerzeichen eingeben | Leerzeichen bleibt erhalten — `trim()` wurde bei Passwörtern NICHT angewendet | ☐ |
| 11 | Formular vollständig und korrekt ausfüllen | Erfolgreiche Registrierung, Redirect, Flash-Meldung | ☐ |
| **login.php — Sicherheit** |
| 12 | Login mit korrekter E-Mail aber falschem Passwort | Fehlermeldung: „E-Mail oder Passwort falsch" (bewusst vage) | ☐ |
| 13 | Login mit nicht vorhandener E-Mail | Fehlermeldung: „E-Mail oder Passwort falsch" (gleiche Meldung!) | ☐ |
| 14 | SQL-Injection als E-Mail: `' OR '1'='1' --` | Login schlägt fehl — Prepared Statement verhindert Angriff | ☐ |
| 15 | Login mit korrekten Zugangsdaten | Erfolgreicher Login, Redirect zu `index.php` | ☐ |
| 16 | Session nach Login prüfen (`$_SESSION`) | `mitglied_id`, `vorname`, `berechtigungen` korrekt gesetzt | ☐ |
| 17 | `session_regenerate_id(true)` — Session-ID vor/nach Login vergleichen | Session-ID hat sich nach dem Login geändert | ☐ |
| **Werkbank — SQL-Injection Demos** |
| 18 | `practice/01_sqli_auth.php`: Payload `' OR '1'='1` eingeben | Login gelingt ohne gültige Zugangsdaten (unsichere Version) | ☐ |
| 19 | `practice/01_sqli_auth_sicher.php`: gleicher Payload | Login schlägt fehl — Prepared Statement schützt | ☐ |
| 20 | `practice/02_sqli_extract.php`: Payload `' OR '1'='1' --` | Komplette `mitglieder`-Tabelle inkl. Passwort-Hashes wird ausgegeben | ☐ |
| 21 | `practice/02_sqli_extract_sicher.php`: gleicher Payload | Kein Datenleck — nur erwartete Spalten, Angriff wirkungslos | ☐ |
| 22 | `practice/03_sqli_union.php`: UNION-Payload eingeben | E-Mails und Passwort-Hashes aus `mitglieder` erscheinen in den Ergebnissen | ☐ |
| 23 | `practice/03_sqli_union_sicher.php`: gleicher Payload | Keine Extraktion — Prepared Statement + `%`-Wildcard in PHP schützt | ☐ |
| **Werkbank — XSS Demos** |
| 24 | `practice/04_xss_reflected.php`: `<script>alert('XSS!')</script>` als Parameter | Alert wird ausgeführt (Reflected XSS) | ☐ |
| 25 | `practice/04_xss_reflected_sicher.php`: gleicher Payload | Script wird als Text angezeigt — `h()` schützt | ☐ |
| 26 | `practice/05_xss_stored.php`: Script als Kommentar speichern | Script wird beim nächsten Aufruf für alle Besucher ausgeführt (Stored XSS) | ☐ |
| 27 | `practice/05_xss_stored_sicher.php`: Script gespeichert, Ausgabe prüfen | Script wird als Text angezeigt — Daten roh in DB, `h()` bei Ausgabe | ☐ |
| 28 | `practice/05_xss_stored_reset.php` aufrufen | Gespeicherte XSS-Daten werden zurückgesetzt | ☐ |
| 29 | `practice/06_xss_attr.php`: `onerror`-Payload im `src`-Attribut | JavaScript-Handler wird ausgeführt (Attribut-Injection) | ☐ |
| 30 | `practice/06_xss_attr_sicher.php`: gleicher Payload | `"` wird zu `&quot;` escaped — kein Handler ausgeführt | ☐ |
| **Sicherheits-Grundsatz: Ausgabe vs. Speicherung** |
| 31 | Rohen Script-String in DB speichern, dann mit `h()` ausgeben | In DB steht `<script>...` roh — im Browser erscheint es als Text | ☐ |
| 32 | Prüfen: wurde `h()` beim INSERT verwendet? | Nein — `h()` nur bei der Ausgabe, nie beim Speichern | ☐ |

---

## Hilfreich für Tests

### Session-ID vor und nach Login vergleichen

```php
// Vor dem Login
echo session_id();

// Nach session_regenerate_id(true) + Session-Befüllung
echo session_id(); // muss sich unterscheiden!
```

### Passwort-Hash in der DB prüfen

```sql
SELECT id, vorname, email, LEFT(passwort_hash, 20) AS hash_anfang
FROM mitglieder
LIMIT 5;
```

Hash sollte mit `$2y$` beginnen (bcrypt via `PASSWORD_DEFAULT`).

### Testaccounts für SQL-Injection-Tests

```sql
SELECT vorname, nachname, email
FROM mitglieder
LIMIT 3;
```
