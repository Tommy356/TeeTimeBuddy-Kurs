# TeeTimeBuddy — Tag 6 · Funktionstest-Checkliste

## Vorbereitung

- XAMPP gestartet (Apache + MySQL laufen)
- `git checkout tag-06-start` ausgeführt
- Alle Aufgaben des Tages erledigt:
  - `ankuendigung_erstellen.php` — Formular + INSERT + Transaktion implementiert
  - `teilnahme.php` — POST-Handler vollständig implementiert
  - `stornierung.php` — POST-Handler vollständig implementiert
  - `zurueckziehen.php` — POST-Handler vollständig implementiert
  - `partials/angebote_detail.php` — Buttons (Mitspielen / Zurückziehen / Stornieren) funktional
- `seed/index.php` aufgerufen und Seed erfolgreich abgeschlossen
- Browser-Cache geleert (Cmd+Shift+R / Strg+Shift+R)
- Mit einem Testaccount eingeloggt, der die Berechtigung `post` hat

---

## Testablauf

| # | Seite / Aktion | Erwartetes Ergebnis | OK? |
|---|---|---|---|
| **ankuendigung_erstellen.php — Zugriff & Seitenschutz** |
| 1 | `ankuendigung_erstellen.php` ohne Login aufrufen | Redirect zu `login.php` mit Warning-Flash-Meldung | ☐ |
| 2 | Als Mitglied **ohne** `post`-Berechtigung einloggen, dann `ankuendigung_erstellen.php` aufrufen | Redirect zu `error.php` mit Danger-Flash-Meldung | ☐ |
| 3 | Als Mitglied **mit** `post`-Berechtigung einloggen, dann `ankuendigung_erstellen.php` aufrufen | Formular wird angezeigt, kein Fehler | ☐ |
| **ankuendigung_erstellen.php — Formular** |
| 4 | Platz-Dropdown öffnen | Plätze werden mit Club-Name angezeigt (z. B. „Golfclub Hösel – Nordplatz") | ☐ |
| 5 | Formular leer absenden | Validierungsfehler werden angezeigt, Formular bleibt leer | ☐ |
| 6 | Datum in der Vergangenheit eingeben und absenden | Validierungsfehler: Datum muss in der Zukunft liegen | ☐ |
| 7 | Formular mit ungültigen Daten absenden | Sticky Form: eingegebene Werte bleiben im Formular erhalten | ☐ |
| 8 | Formular vollständig und korrekt ausfüllen und absenden | Redirect zu `index.php` mit Success-Flash-Meldung „Ankündigung erstellt" | ☐ |
| **ankuendigung_erstellen.php — DB-Ergebnis** |
| 9 | Nach erfolgreichem Absenden: phpMyAdmin → Tabelle `ankuendigungen` | Neuer Datensatz vorhanden, `ersteller_id` = eigene `mitglied_id` | ☐ |
| 10 | phpMyAdmin → Tabelle `teilnahmen` | Ersteller automatisch als Teilnehmer eingetragen (`status = 'angemeldet'`) | ☐ |
| **angebote_detail.php — Button-Sichtbarkeit** |
| 11 | Detailansicht einer Ankündigung aufrufen, die man selbst erstellt hat | **Kein** „Mitspielen"-Button — stattdessen „Stornieren"-Button sichtbar | ☐ |
| 12 | Detailansicht einer fremden, offenen Ankündigung aufrufen (noch Plätze frei) | „Ich spiele mit"-Button sichtbar | ☐ |
| 13 | Detailansicht einer fremden, **vollen** Ankündigung aufrufen | Kein „Mitspielen"-Button (Ankündigung voll) | ☐ |
| 14 | Detailansicht einer Ankündigung, bei der man bereits angemeldet ist | „Du bist angemeldet"-Badge sichtbar, kein „Mitspielen"-Button | ☐ |
| **teilnahme.php — Mitspielen** |
| 15 | `teilnahme.php` direkt per GET aufrufen | Redirect zu `angebote.php`, kein Fehler | ☐ |
| 16 | Als Mitglied bei einer fremden, offenen Ankündigung auf „Ich spiele mit" klicken | Redirect zurück zur Herkunftsseite mit Success-Flash „Du bist angemeldet" | ☐ |
| 17 | phpMyAdmin → Tabelle `teilnahmen` prüfen | Eigener Eintrag vorhanden (`status = 'angemeldet'`) | ☐ |
| 18 | Detailansicht derselben Ankündigung erneut aufrufen | „Du bist angemeldet"-Badge sichtbar, kein „Mitspielen"-Button mehr | ☐ |
| 19 | „Ich spiele mit" für dieselbe Ankündigung nochmals klicken (Doppelklick-Test) | Kein Duplikat in `teilnahmen` — `ON DUPLICATE KEY UPDATE` greift | ☐ |
| **teilnahme.php — Status 'voll'** |
| 20 | Ankündigung mit `max_mitspieler = 1` anlegen, dann als weiteres Mitglied beitreten | Redirect + Flash; `ankuendigungen.status` wechselt auf `'voll'` | ☐ |
| 21 | Detailansicht dieser Ankündigung als drittes Mitglied aufrufen | Kein „Mitspielen"-Button (Ankündigung ist voll) | ☐ |
| **teilnahme.php — Fehlerfälle** |
| 22 | POST mit ungültiger `ankuendigung_id` (z. B. `id=99999`) senden | Flash-Meldung (danger), Redirect zu `angebote.php` | ☐ |
| 23 | POST auf eine bereits archivierte Ankündigung senden | Flash-Meldung (danger): Ankündigung nicht mehr verfügbar | ☐ |
| **stornierung.php — Stornieren** |
| 24 | `stornierung.php` direkt per GET aufrufen | Redirect zu `angebote.php`, kein Fehler | ☐ |
| 25 | Als Ersteller einer Ankündigung auf „Stornieren" klicken | Redirect mit Flash „Ankündigung storniert" | ☐ |
| 26 | phpMyAdmin → Tabelle `ankuendigungen` prüfen | `status = 'archiviert'` für diese Ankündigung | ☐ |
| 27 | Als **fremdes** Mitglied versuchen, eine Ankündigung zu stornieren (POST mit fremder `ankuendigung_id`) | Flash-Meldung (danger) „Keine Berechtigung", Redirect | ☐ |
| 28 | Stornierte Ankündigung in `angebote.php` suchen | Erscheint nicht mehr in der Liste (status != 'offen') | ☐ |
| **zurueckziehen.php — Zurückziehen** |
| 29 | `zurueckziehen.php` direkt per GET aufrufen | Redirect zu `angebote.php`, kein Fehler | ☐ |
| 30 | Als angemeldetes Mitglied auf „Zurückziehen" klicken | Redirect mit Flash „Teilnahme zurückgezogen" | ☐ |
| 31 | phpMyAdmin → Tabelle `teilnahmen` prüfen | Eigener Eintrag: `status = 'abgesagt'` | ☐ |
| 32 | Detailansicht derselben Ankündigung aufrufen | „Ich spiele mit"-Button wieder sichtbar (wenn noch Plätze frei) | ☐ |
| **zurueckziehen.php — Status zurücksetzen** |
| 33 | Volle Ankündigung (`status = 'voll'`): als Mitspieler zurückziehen | `ankuendigungen.status` wechselt zurück auf `'offen'` | ☐ |
| 34 | Detailansicht dieser Ankündigung aufrufen | „Ich spiele mit"-Button wieder sichtbar | ☐ |
| **BASE_URL — Redirect aus Unterordnern** |
| 35 | `seed/index.php` ohne Login aufrufen | Redirect zu `login.php` (nicht zu `seed/login.php`) — 404-frei | ☐ |
| 36 | Nach dem Redirect: URL in der Adressleiste prüfen | Zeigt `http://localhost/teetimebuddy/login.php` — kein Unterordner-Pfad | ☐ |
| **Flash-Meldungen** |
| 37 | Nach jedem erfolgreichen POST (Erstellen, Teilnehmen, Stornieren, Zurückziehen) | Flash-Meldung erscheint einmalig, verschwindet nach Reload | ☐ |
| 38 | Flash-Meldung nach Reload der Seite | Meldung ist weg — Session-Variable wurde gelöscht | ☐ |

---

## Mitglieder mit `post`-Berechtigung

```sql
SELECT vorname, nachname, email, berechtigungen
FROM mitglieder
WHERE FIND_IN_SET('post', berechtigungen) > 0;
```

## Mitglieder ohne `post`-Berechtigung (für Test #2)

```sql
SELECT vorname, nachname, email, berechtigungen
FROM mitglieder
WHERE FIND_IN_SET('post', berechtigungen) = 0
  AND FIND_IN_SET('admin', berechtigungen) = 0
LIMIT 5;
```

## Ankündigung mit max. 1 Mitspieler anlegen (für Tests #20–21)

Direkt in phpMyAdmin oder über `ankuendigung_erstellen.php` mit `max_mitspieler = 1`.
Dann als zweites Mitglied (mit `post`-Berechtigung) beitreten — Ankündigung wechselt auf `'voll'`.
