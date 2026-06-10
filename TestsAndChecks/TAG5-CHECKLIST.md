# TeeTimeBuddy — Tag 5 · Funktionstest-Checkliste

## Vorbereitung

- XAMPP gestartet (Apache + MySQL laufen)
- `seed/index.php` aufgerufen und Seed erfolgreich abgeschlossen
- Browser-Cache geleert (Cmd+Shift+R / Strg+Shift+R)

---

## Testablauf

| # | Seite / Aktion | Erwartetes Ergebnis | OK? |
|---|---|---|---|
| **Welcome-Page** |
| 1 | `welcome.php` aufrufen (nicht eingeloggt) | Seite lädt, kein Fehler | ☐ |
| 2 | Navbar oben links | „TeeTimeBuddy"-Logo sichtbar | ☐ |
| 3 | Navbar oben rechts | **Keine** Links (weder Spielangebote, Login noch Registrieren) | ☐ |
| 4 | Hero-Bereich | Nur Slogan-Text + Buttons — **kein** zweites TeeTimeBuddy als Überschrift | ☐ |
| 5 | Feature-Karten | Drei Karten mit hellem grünen Hintergrund und großen Icons sichtbar | ☐ |
| 6 | „Spielangebote"-Karten | Bis zu 6 anonymisierte Angebote (Datum, Uhrzeit, Löcher, Badge) | ☐ |
| **Seitenschutz — nicht eingeloggt** |
| 7 | `index.php` direkt aufrufen (nicht eingeloggt) | Redirect zu `login.php` | ☐ |
| 8 | `angebote.php` direkt aufrufen (nicht eingeloggt) | Redirect zu `login.php` | ☐ |
| 9 | `seed/index.php` direkt aufrufen (nicht eingeloggt) | Redirect zu `login.php` | ☐ |
| 10 | `register.php` direkt aufrufen (nicht eingeloggt) | Seite lädt normal, kein Redirect | ☐ |
| **Login** |
| 11 | `login.php` aufrufen | Formular mit E-Mail- und Passwort-Feld wird angezeigt | ☐ |
| 12 | Login mit falscher E-Mail | Vage Fehlermeldung (keine Angabe ob E-Mail oder Passwort falsch) | ☐ |
| 13 | Login mit falschen Passwort | Dieselbe vage Fehlermeldung | ☐ |
| 14 | Login mit gültigen Zugangsdaten (z. B. `anna.berger1@teetimebuddy.test` / `test1234`) | Redirect zu `index.php` | ☐ |
| **Navbar — eingeloggt** |
| 15 | Nach Login: Navbar prüfen | Vorname des Mitglieds + „Logout"-Button sichtbar | ☐ |
| 16 | Nach Login: Navbar auf `angebote.php` | Gleiches Ergebnis: Vorname + Logout | ☐ |
| 17 | Seite `index.php` direkt aufrufen (eingeloggt) | Seite lädt, **kein** Redirect | ☐ |
| 18 | Seite `angebote.php` direkt aufrufen (eingeloggt) | Seite lädt, **kein** Redirect | ☐ |
| **Logout** |
| 19 | „Logout"-Button klicken | Redirect zu `login.php` | ☐ |
| 20 | Nach Logout: Navbar prüfen | Login-Link angezeigt, kein Vorname mehr | ☐ |
| 21 | Nach Logout: `index.php` direkt aufrufen | Redirect zu `login.php` | ☐ |
| **Seed — Berechtigungsschutz** |
| 22 | Als Mitglied ohne `seed`-Berechtigung einloggen, dann `seed/index.php` aufrufen | Redirect (kein Zugriff) | ☐ |
| 23 | Als Mitglied mit `seed`-Berechtigung einloggen, dann `seed/index.php` aufrufen | Seed-Seite lädt, Log wird angezeigt | ☐ |
| **Registrierung** |
| 24 | `register.php` aufrufen (nicht eingeloggt) | Formular lädt normal | ☐ |
| 25 | Formular mit ungültigen Daten abschicken | Validierungsfehler werden angezeigt, Formular bleibt gefüllt (Sticky) | ☐ |
| 26 | Formular vollständig und korrekt ausfüllen und abschicken | Redirect zu `index.php` oder `login.php` nach erfolgreicher Registrierung | ☐ |

---

## Mitglieder mit `seed`-Berechtigung

Anhand von `seed/data.json` prüfen, welche Testaccounts die `seed`-Berechtigung haben —
oder nach dem Seed in der Datenbank nachschauen:

```sql
SELECT vorname, nachname, email, berechtigungen
FROM mitglieder
WHERE FIND_IN_SET('seed', berechtigungen) > 0;
```
