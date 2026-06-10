# TeeTimeBuddy — Tag 7 · Funktionstest-Checkliste

## Vorbereitung

- XAMPP gestartet (Apache + MySQL laufen)
- `git checkout tag-07-start` ausgeführt
- Alle Aufgaben des Tages erledigt:
  - `index.php` — persönliches Dashboard mit „Meine Flights"-Tabelle implementiert
  - `angebote.php` — Direktsprung per `?id=X` implementiert, Club-Filter angepasst
  - `partials/angebote_detail.php` — Mitspieler-Liste + `from_view`-Durchschleifung implementiert
  - `profil.php` — neu angelegt: Profildaten, Passwort ändern, Profilbild-Platzhalter
  - `functions.php` — `h()` ergänzt
  - `partials/navbar.php` — Vorname als Link auf `profil.php`
  - `uploads/.htaccess` — angelegt
- `seed/index.php` aufgerufen und Seed erfolgreich abgeschlossen
- Browser-Cache geleert (Cmd+Shift+R / Strg+Shift+R)
- Mit einem Testaccount eingeloggt

---

## Testablauf

| # | Seite / Aktion | Erwartetes Ergebnis | OK? |
|---|---|---|---|
| **index.php — Dashboard & Meine Flights** |
| 1 | `index.php` ohne Login aufrufen | Direkter Zugang (keine Weiterleitung) — nur eigene Flights werden nach Login gezeigt | ☐ |
| 2 | Als eingeloggtes Mitglied `index.php` aufrufen | Kennzahl-Widget zeigt Anzahl offener Angebote heute im eigenen Club | ☐ |
| 3 | „Meine Flights"-Tabelle prüfen | Zeigt nur Ankündigungen, bei denen ich Ersteller oder angemeldeter Mitspieler bin | ☐ |
| 4 | Spalte „Rolle" in der Tabelle prüfen | Zeigt „Ersteller" oder „Mitspieler" korrekt je nach Rolle | ☐ |
| 5 | Toggle „Aktuell & künftig" aufrufen (`?flights=aktuell`) | Nur Ankündigungen ab heute sichtbar | ☐ |
| 6 | Toggle „Alle" aufrufen (`?flights=alle`) | Auch vergangene Ankündigungen sichtbar | ☐ |
| 7 | Auf eine Tabellenzeile klicken | Öffnet Detailansicht via `angebote.php?id={id}&from_view=dashboard` | ☐ |
| **angebote.php — Direktsprung per ?id=X** |
| 8 | `angebote.php?id=1` aufrufen | Detailansicht der Ankündigung mit ID 1 wird direkt angezeigt | ☐ |
| 9 | `angebote.php?id=99999` aufrufen (ungültige ID) | Kein Fehler — Listenansicht oder leere Detailansicht | ☐ |
| 10 | `angebote.php?id=1` ohne `club_id`-Parameter aufrufen | Club-Filter wird deaktiviert — Ankündigung trotzdem gefunden | ☐ |
| **partials/angebote_detail.php — Mitspieler-Liste** |
| 11 | Detailansicht einer Ankündigung mit Teilnehmern aufrufen | Mitspieler-Liste erscheint mit Vorname, Nachname, sortiert nach Anmeldedatum | ☐ |
| 12 | Teilnehmer mit Profilbild prüfen | Profilbild-Thumbnail wird angezeigt | ☐ |
| 13 | Teilnehmer ohne Profilbild prüfen | Fallback auf `default.png` | ☐ |
| 14 | Ankündigung ohne Mitspieler aufrufen | Mitspieler-Liste leer oder „Noch keine Mitspieler"-Hinweis | ☐ |
| **partials/angebote_detail.php — from_view Navigation** |
| 15 | Detailansicht via Dashboard aufrufen (`from_view=dashboard`) | „Zurück"-Link führt zu `index.php` | ☐ |
| 16 | Detailansicht via `angebote.php` aufrufen (kein `from_view`) | „Zurück"-Link führt zu `angebote.php` | ☐ |
| 17 | Via Dashboard: Vor/Zurück-Navigation zwischen Ankündigungen nutzen | `from_view=dashboard` bleibt in den Links erhalten | ☐ |
| **profil.php — Zugriff & Laden** |
| 18 | `profil.php` ohne Login aufrufen | Redirect zu `login.php` mit Warning-Flash-Meldung | ☐ |
| 19 | `profil.php` eingeloggt aufrufen | Profildaten werden korrekt aus der DB geladen (inkl. Clubname via JOIN) | ☐ |
| 20 | Navbar: Vorname anklicken | Link führt zu `profil.php`, Navbar-Eintrag ist aktiv markiert | ☐ |
| **profil.php — Profildaten bearbeiten** |
| 21 | Formular 1 mit gültigen Daten absenden | Redirect + Flash „Profil aktualisiert", Daten in DB aktualisiert | ☐ |
| 22 | Formular 1 mit ungültigen Daten absenden | Validierungsfehler angezeigt, Sticky Form behält eingegebene Werte | ☐ |
| 23 | Nach erfolgreichem Update: Session-Daten prüfen | Vorname in der Navbar aktualisiert (Session-Sync) | ☐ |
| **profil.php — Passwort ändern** |
| 24 | Formular 2: falsches altes Passwort eingeben | Fehlermeldung „Altes Passwort falsch" | ☐ |
| 25 | Formular 2: korrektes altes Passwort + neues Passwort eingeben | Redirect + Flash „Passwort geändert", neuer Hash in DB | ☐ |
| 26 | Mit neuem Passwort ausloggen und neu einloggen | Login erfolgreich | ☐ |
| **profil.php — Profilbild-Platzhalter** |
| 27 | Profilbild-Bereich aufrufen | Upload-Formular ist sichtbar aber deaktiviert / Hinweis „folgt Tag 8" | ☐ |
| **functions.php — h()** |
| 28 | `h('<script>alert(1)</script>')` ausgeben | Wird als `&lt;script&gt;...` angezeigt — kein Alert | ☐ |
| 29 | `h('"test"')` ausgeben | Anführungszeichen werden zu `&quot;` escaped | ☐ |
| **uploads/.htaccess** |
| 30 | Eine `.php`-Datei in `uploads/` ablegen und direkt aufrufen | PHP wird nicht ausgeführt — Datei wird als Text ausgegeben oder 403-Fehler | ☐ |

---

## Hilfreich für Tests

### Eigene Flights eines Mitglieds prüfen

```sql
SELECT a.id, a.datum, a.uhrzeit, a.status,
       CASE WHEN a.ersteller_id = :mid THEN 'Ersteller' ELSE 'Mitspieler' END AS rolle
FROM ankuendigungen a
LEFT JOIN teilnahmen t ON t.ankuendigung_id = a.id AND t.mitglied_id = :mid
WHERE a.ersteller_id = :mid OR (t.mitglied_id = :mid AND t.status = 'angemeldet')
ORDER BY a.datum DESC;
```

### Mitglied mit Profilbild prüfen

```sql
SELECT id, vorname, nachname, profilbild_pfad
FROM mitglieder
WHERE profilbild_pfad IS NOT NULL
LIMIT 5;
```
