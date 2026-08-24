# TeeTimeBuddy – Testfallkatalog

**Version:** 1.0
**Stand:** Juli 2026
**Zweck:** Funktionale und sicherheitsrelevante Testfälle für die Live-Version von TeeTimeBuddy (Golfclub Hösel e.V.)

---

## Legende

| Kürzel | Bedeutung |
| --- | --- |
| **Priorität Hoch** | Kernfunktion, muss vor jedem Release funktionieren |
| **Priorität Mittel** | Wichtige Funktion, aber keine Blockade für Release |
| **Priorität Niedrig** | Komfort-/Randfunktion |
| 🤖 | Über UI vollautomatisierbar (Formulare ausfüllen, klicken, Text prüfen) |
| ⚙️ | Automatisierbar, aber benötigt vorbereitete Testdaten (z. B. bestimmter Flight-Zustand) |
| 👥 | Benötigt zwei parallele Sitzungen/Nutzer |
| 🔍 | Benötigt Prüfung auf Datenbank- oder HTTP-Ebene, nicht rein visuell über die UI erkennbar |

---

## 1. Registrierung

#### TC-REG-01 – Erfolgreiche Registrierung mit Pflichtfeldern
- **Priorität:** Hoch | **Automatisierbarkeit:** 🤖
- **Vorbedingungen:** E-Mail-Adresse ist noch nicht registriert
- **Schritte:**
  1. Registrierungsseite öffnen
  2. Vorname, Nachname, E-Mail, Passwort (≥ 8 Zeichen) und Passwortwiederholung ausfüllen
  3. Absenden
- **Erwartetes Ergebnis:** Neues Mitglied wird angelegt, automatisch eingeloggt, Weiterleitung zur Startseite. Mitglied ist Golfclub Hösel (club_id = 1) zugeordnet.

#### TC-REG-02 – Registrierung inkl. optionaler Felder
- **Priorität:** Mittel | 🤖
- **Schritte:** Zusätzlich Eintrittsdatum, Handicap, Spieltempo ausfüllen
- **Erwartetes Ergebnis:** Alle Werte werden korrekt gespeichert und im Profil angezeigt

#### TC-REG-03 – Pflichtfeld fehlt
- **Priorität:** Hoch | 🤖
- **Schritte:** Formular ohne Vorname absenden
- **Erwartetes Ergebnis:** Fehlermeldung, keine Kontoerstellung

#### TC-REG-04 – E-Mail bereits vergeben
- **Priorität:** Hoch | 🤖
- **Vorbedingungen:** Ein Mitglied mit derselben E-Mail existiert bereits
- **Erwartetes Ergebnis:** Verständliche Fehlermeldung, keine doppelte Registrierung, kein stiller Überschreib-Effekt

#### TC-REG-05 – Passwort zu kurz
- **Priorität:** Hoch | 🤖
- **Schritte:** Passwort mit 7 Zeichen eingeben
- **Erwartetes Ergebnis:** Formular wird abgelehnt mit entsprechendem Hinweis

#### TC-REG-06 – Passwort und Wiederholung stimmen nicht überein
- **Priorität:** Hoch | 🤖
- **Erwartetes Ergebnis:** Fehlermeldung, kein Konto wird angelegt

#### TC-REG-07 – Eintrittsdatum in der Zukunft
- **Priorität:** Mittel | 🤖
- **Schritte:** Datum morgen oder später eintragen
- **Erwartetes Ergebnis:** Validierungsfehler, da Eintrittsdatum nicht in der Zukunft liegen darf

#### TC-REG-08 – Handicap außerhalb des gültigen Bereichs
- **Priorität:** Mittel | 🤖
- **Schritte:** Handicap = 55 eingeben (gültiger Bereich: -10 bis 54)
- **Erwartetes Ergebnis:** Wert wird abgelehnt oder auf gültigen Bereich begrenzt

#### TC-REG-09 – Ungültiges E-Mail-Format
- **Priorität:** Mittel | 🤖
- **Schritte:** z. B. „thomas@" eingeben
- **Erwartetes Ergebnis:** Client- oder serverseitige Validierung greift

#### TC-REG-10 – Link zur Registrierung auf Login-Seite
- **Priorität:** Niedrig | 🤖
- **Erwartetes Ergebnis:** Link ist sichtbar und führt korrekt zur Registrierungsseite

---

## 2. Login / Logout / Session

#### TC-LOGIN-01 – Erfolgreicher Login
- **Priorität:** Hoch | 🤖
- **Erwartetes Ergebnis:** Weiterleitung in den geschützten Bereich, Name/Foto erscheinen im Header

#### TC-LOGIN-02 – Login mit falschem Passwort
- **Priorität:** Hoch | 🤖
- **Erwartetes Ergebnis:** Fehlermeldung, kein Zugriff, kein Hinweis darauf ob E-Mail oder Passwort falsch war (Schutz vor Enumeration)

#### TC-LOGIN-03 – Login mit nicht existierender E-Mail
- **Priorität:** Hoch | 🤖
- **Erwartetes Ergebnis:** Gleiche generische Fehlermeldung wie bei TC-LOGIN-02

#### TC-LOGIN-04 – Zugriff auf geschützte Seite ohne Login
- **Priorität:** Hoch | 🤖
- **Schritte:** Direkt URL einer geschützten Seite (z. B. Spielliste) ohne aktive Session aufrufen
- **Erwartetes Ergebnis:** Weiterleitung zur Login-Seite

#### TC-LOGIN-05 – Logout beendet Session
- **Priorität:** Hoch | 🤖
- **Schritte:** Einloggen, Logout klicken, danach „Zurück"-Button im Browser oder erneuter Aufruf einer geschützten URL
- **Erwartetes Ergebnis:** Kein Zugriff mehr möglich, Weiterleitung zum Login

#### TC-LOGIN-06 – Session bleibt über mehrere Seiten erhalten
- **Priorität:** Mittel | 🤖
- **Erwartetes Ergebnis:** Nutzer bleibt beim Navigieren zwischen Spielliste, Profil, Ankündigung erstellen eingeloggt

#### TC-LOGIN-07 – Session-ID wechselt nach Login (Session-Fixation-Schutz)
- **Priorität:** Mittel | 🔍
- **Schritte:** Session-Cookie-Wert vor und nach Login vergleichen
- **Erwartetes Ergebnis:** Session-ID ändert sich nach erfolgreichem Login (`session_regenerate_id()`)
- **Hinweis:** Erfordert Zugriff auf Cookie-Werte, nicht rein visuell prüfbar

---

## 3. Ankündigung erstellen

#### TC-ANK-01 – Ankündigung mit allen Pflichtfeldern erstellen
- **Priorität:** Hoch | 🤖
- **Schritte:** Datum, Startzeit, Platz, Loch-Anzahl wählen, absenden
- **Erwartetes Ergebnis:** Ankündigung erscheint in der Spielliste, Ersteller ist automatisch erster „Teilnehmer" im Flight

#### TC-ANK-02 – Erstellen ohne Login nicht möglich
- **Priorität:** Hoch | 🤖
- **Erwartetes Ergebnis:** Weiterleitung zum Login

#### TC-ANK-03 – Alle drei Platz-Optionen wählbar
- **Priorität:** Mittel | 🤖
- **Schritte:** Je eine Ankündigung für Nord, Süd, Kurzplatz erstellen
- **Erwartetes Ergebnis:** Alle drei Optionen funktionieren und werden korrekt angezeigt

#### TC-ANK-04 – 9-Loch und 18-Loch Auswahl
- **Priorität:** Mittel | 🤖
- **Erwartetes Ergebnis:** Beide Optionen wählbar und werden korrekt gespeichert/angezeigt

#### TC-ANK-05 – Maximale Flight-Größe wird eingehalten
- **Priorität:** Hoch | 🤖 ⚙️
- **Hintergrund:** Ein Flight besteht aus maximal 4 Personen (1 Ersteller + 3 Mitspieler)
- **Schritte:** Versuchen, `max_mitspieler` > 3 einzustellen (falls über UI möglich, z. B. per Zahlenfeld statt Dropdown)
- **Erwartetes Ergebnis:** Wert wird auf maximal 3 begrenzt oder abgelehnt

#### TC-ANK-06 – Ankündigung ohne Freitextbemerkung
- **Priorität:** Niedrig | 🤖
- **Erwartetes Ergebnis:** Bemerkung ist optional, Ankündigung wird trotzdem korrekt erstellt

#### TC-ANK-07 – Datum in der Vergangenheit
- **Priorität:** Mittel | 🤖
- **Erwartetes Ergebnis:** Sollte abgelehnt oder zumindest mit Warnung versehen werden (je nach Implementierung prüfen, ggf. als offene Frage an Thomas markieren)

---

## 4. Spielliste & Filter

#### TC-LIST-01 – Chronologische Anzeige aller offenen Ankündigungen
- **Priorität:** Hoch | 🤖
- **Erwartetes Ergebnis:** Liste ist nach Datum sortiert

#### TC-LIST-02 – Filter nach Datum
- **Priorität:** Mittel | 🤖 ⚙️

#### TC-LIST-03 – Filter nach Platz (Nord/Süd/Kurzplatz)
- **Priorität:** Mittel | 🤖 ⚙️

#### TC-LIST-04 – Filter nach Loch-Anzahl (9/18)
- **Priorität:** Mittel | 🤖 ⚙️

#### TC-LIST-05 – Kombination mehrerer Filter gleichzeitig
- **Priorität:** Niedrig | 🤖 ⚙️

#### TC-LIST-06 – Karteninhalt korrekt (Name, Handicap, freie Plätze)
- **Priorität:** Hoch | 🤖
- **Erwartetes Ergebnis:** Angezeigte Werte stimmen mit den tatsächlichen Datensätzen überein

#### TC-LIST-07 – Aufklappbare Karten zeigen Detailansicht
- **Priorität:** Mittel | 🤖

#### TC-LIST-08 – Volle Ankündigung ist als „voll" markiert und nicht mehr anmeldbar
- **Priorität:** Hoch | 🤖 ⚙️
- **Vorbedingungen:** Flight ist bereits komplett (4/4)
- **Erwartetes Ergebnis:** „Ich spiele mit"-Button ist deaktiviert oder nicht sichtbar

#### TC-LIST-09 – Leere Liste korrekt dargestellt
- **Priorität:** Niedrig | 🤖 ⚙️
- **Erwartetes Ergebnis:** Sinnvoller Hinweistext statt leerer/fehlerhafter Seite

---

## 5. Teilnahme anmelden

#### TC-TEIL-01 – Erfolgreiche Anmeldung „Ich spiele mit"
- **Priorität:** Hoch | 🤖
- **Erwartetes Ergebnis:** Anzahl freier Plätze reduziert sich sofort um 1

#### TC-TEIL-02 – Doppelte Anmeldung wird verhindert
- **Priorität:** Hoch | 🤖
- **Schritte:** Bei bereits angemeldeter Runde erneut auf „Ich spiele mit" klicken (bzw. Button sollte gar nicht mehr angeboten werden)
- **Erwartetes Ergebnis:** Keine zweite Teilnahme desselben Mitglieds an derselben Ankündigung möglich

#### TC-TEIL-03 – Anmeldung bei vollem Flight nicht möglich
- **Priorität:** Hoch | 🤖 ⚙️

#### TC-TEIL-04 – Ersteller erscheint nicht doppelt in der Teilnehmerliste
- **Priorität:** Mittel | 🤖

#### TC-TEIL-05 – Anmeldung ohne Login nicht möglich
- **Priorität:** Hoch | 🤖

---

## 6. Teilnahme stornieren

#### TC-STORNO-01 – Eigene Teilnahme erfolgreich stornieren
- **Priorität:** Hoch | 🤖

#### TC-STORNO-02 – Platz wird nach Storno wieder frei
- **Priorität:** Hoch | 🤖
- **Erwartetes Ergebnis:** Freie-Plätze-Anzahl erhöht sich, Flight ist wieder anmeldbar falls zuvor voll

#### TC-STORNO-03 – Stornieren fremder Teilnahme nicht möglich
- **Priorität:** Hoch | 👥 🔍
- **Schritte:** Als Nutzer A versuchen, per direkter URL/Parameter-Manipulation die Teilnahme von Nutzer B zu stornieren
- **Erwartetes Ergebnis:** Zugriff wird verweigert (Autorisierungsprüfung serverseitig)

---

## 7. Ankündigung zurückziehen (inkl. Ersteller-Übertragung)

Dies ist die komplexeste Geschäftslogik der Anwendung und verdient besondere Testabdeckung.

#### TC-ZURUECK-01 – Zurückziehen ohne angemeldete Mitspieler
- **Priorität:** Hoch | 🤖
- **Vorbedingungen:** Ankündigung hat keine Teilnehmer außer dem Ersteller
- **Erwartetes Ergebnis:** Ankündigung wird vollständig gelöscht

#### TC-ZURUECK-02 – Zurückziehen mit genau einem angemeldeten Mitspieler
- **Priorität:** Hoch | ⚙️
- **Vorbedingungen:** Ein Mitspieler ist angemeldet
- **Erwartetes Ergebnis:** Dieser Mitspieler wird neuer Ersteller; sein `teilnahmen`-Eintrag entfällt; Ankündigung bleibt bestehen

#### TC-ZURUECK-03 – Neuer Ersteller ist der am längsten angemeldete Mitspieler
- **Priorität:** Hoch | ⚙️
- **Vorbedingungen:** Mindestens zwei Mitspieler mit unterschiedlichem Anmeldezeitpunkt (`angemeldet_am`)
- **Erwartetes Ergebnis:** Der zuerst angemeldete Mitspieler (älteste `angemeldet_am`) wird neuer Ersteller – nicht der zuletzt angemeldete

#### TC-ZURUECK-04 – max_mitspieler wird nach Übertragung korrekt neu berechnet
- **Priorität:** Hoch | ⚙️ 🔍
- **Beispiel:** Ursprünglich `max_mitspieler = 3`, Lena und Jonas angemeldet. Thomas (Ersteller) zieht zurück, Lena wird Erstellerin. Jonas bleibt einziger Mitspieler → `max_mitspieler` muss auf 1 angepasst werden (bisherige Mitspieleranzahl minus 1 für den neuen Ersteller)
- **Erwartetes Ergebnis:** Freie-Plätze-Berechnung stimmt exakt mit der neuen Flight-Größe überein

#### TC-ZURUECK-05 – Bemerkung/Kommentar bleibt nach Übertragung erhalten
- **Priorität:** Mittel | ⚙️

#### TC-ZURUECK-06 – Status wird korrekt neu gesetzt (offen/voll)
- **Priorität:** Mittel | ⚙️

#### TC-ZURUECK-07 – Zurückziehen einer fremden Ankündigung nicht möglich
- **Priorität:** Hoch | 👥 🔍
- **Schritte:** Nutzer A versucht per URL-Manipulation, die Ankündigung von Nutzer B zurückzuziehen
- **Erwartetes Ergebnis:** Zugriff verweigert

---

## 8. Mitgliederprofil

#### TC-PROFIL-01 – Spieltempo ändern
- **Priorität:** Mittel | 🤖

#### TC-PROFIL-02 – Bemerkung im Profil ändern
- **Priorität:** Niedrig | 🤖

#### TC-PROFIL-03 – Profilbild-Upload (JPG)
- **Priorität:** Mittel | 🤖

#### TC-PROFIL-04 – Profilbild-Upload (PNG)
- **Priorität:** Mittel | 🤖

#### TC-PROFIL-05 – Upload einer nicht erlaubten Dateiart wird abgelehnt
- **Priorität:** Hoch | 🤖
- **Schritte:** Datei mit Endung `.php` oder `.exe`, ggf. umbenannt mit `.jpg`-Endung, hochladen
- **Erwartetes Ergebnis:** Nur echte Bilddateien werden akzeptiert (Prüfung des tatsächlichen Dateityps, nicht nur der Endung)
- **Hinweis:** Sicherheitsrelevanter Fall – prüfen, ob nur die Dateiendung oder auch der MIME-Type/Inhalt validiert wird

#### TC-PROFIL-06 – Upload einer Datei > 2 MB wird abgelehnt
- **Priorität:** Mittel | 🤖

#### TC-PROFIL-07 – Profilbild erscheint im Header auf allen Seiten
- **Priorität:** Niedrig | 🤖

---

## 9. Sicherheit

#### TC-SEC-01 – SQL-Injection im Login-Formular
- **Priorität:** Hoch | 🤖
- **Testdaten:** z. B. `' OR '1'='1` als E-Mail oder Passwort
- **Erwartetes Ergebnis:** Kein Login, keine Fehlermeldung mit SQL-Bezug, kein Systemfehler (Prepared Statements greifen)

#### TC-SEC-02 – SQL-Injection in Filter-/Suchfeldern
- **Priorität:** Hoch | 🤖

#### TC-SEC-03 – XSS in Freitextfeldern (Bemerkung)
- **Priorität:** Hoch | 🤖
- **Testdaten:** `<script>alert(1)</script>` in Bemerkungsfeld einer Ankündigung oder des Profils
- **Erwartetes Ergebnis:** Text wird als reiner Text angezeigt (escaped durch `htmlspecialchars()`), kein Skript wird ausgeführt

#### TC-SEC-04 – Passwörter nicht im Klartext einsehbar
- **Priorität:** Hoch | 🔍
- **Erwartetes Ergebnis:** In keiner Ansicht, keinem Seitenquelltext und keiner Fehlermeldung erscheint das Klartextpasswort; in der DB liegt nur der bcrypt-Hash

#### TC-SEC-05 – Zugriff auf fremde Datensätze per URL-Manipulation (IDOR)
- **Priorität:** Hoch | 👥
- **Schritte:** In der URL die `ankuendigung_id` oder `mitglied_id` eines anderen Nutzers eintragen und versuchen, dessen Daten einzusehen oder zu verändern
- **Erwartetes Ergebnis:** Zugriff wird serverseitig verweigert, nicht nur clientseitig ausgeblendet

#### TC-SEC-06 – Session-Cookie-Schutz
- **Priorität:** Mittel | 🔍
- **Erwartetes Ergebnis:** Cookie sollte möglichst mit `HttpOnly` gesetzt sein (nicht per JavaScript auslesbar)

---

## 10. Edge Cases & Grenzwerte

#### TC-EDGE-01 – Handicap-Grenzwerte exakt -10 und 54
- **Priorität:** Mittel | 🤖

#### TC-EDGE-02 – Eintrittsdatum = heutiges Datum
- **Priorität:** Niedrig | 🤖

#### TC-EDGE-03 – Flight exakt voll (letzter freier Platz wird belegt)
- **Priorität:** Hoch | ⚙️
- **Erwartetes Ergebnis:** Status wechselt exakt beim vierten Teilnehmer auf „voll"

#### TC-EDGE-04 – Gleichzeitige Anmeldung zweier Nutzer auf letzten freien Platz
- **Priorität:** Hoch | 👥
- **Schritte:** Zwei Sitzungen gleichzeitig auf „Ich spiele mit" klicken, wenn nur noch 1 Platz frei ist
- **Erwartetes Ergebnis:** Nur einer der beiden wird angemeldet, kein Überbuchen des Flights (Race Condition, oft ein Schwachpunkt bei einfachen Prototypen)

#### TC-EDGE-05 – Sehr lange Eingabe in Freitextfeldern
- **Priorität:** Niedrig | 🤖

#### TC-EDGE-06 – Umlaute und Sonderzeichen in Namen/Bemerkungen
- **Priorität:** Mittel | 🤖
- **Testdaten:** z. B. „Müller-Größ, Bemerkung: „Locker & zügig, gerne auch Küstenwind""
- **Erwartetes Ergebnis:** Korrekte Speicherung und Anzeige ohne Zeichensalat (Unicode-Handling)

---

## 11. Cross-Browser

#### TC-BROWSER-01 – Konsistente Darstellung in Safari, Chrome, Firefox
- **Priorität:** Mittel | 🤖 (falls das Testsystem mehrere Browser-Engines unterstützt)

#### TC-BROWSER-02 – Dropdown/Select-Elemente in Safari korrekt dargestellt
- **Priorität:** Niedrig | 🤖
- **Hintergrund:** Safari benötigt `-webkit-appearance: none` für konsistente Höhe bei `<select>`-Elementen; hier trat in der Vergangenheit ein bekanntes Problem auf

---

## Anhang: Fragen an das Testsystem vor dem Einsatz

Diese Testfälle sind nur so gut wie die Fähigkeit des Testsystems, sie auszuführen. Vor dem produktiven Einsatz lohnt sich die Klärung folgender Punkte:

1. Kann das System sich einloggen und eine Session über mehrere Seiten hinweg halten?
2. Kann es Testdaten in einem bestimmten Zustand vorbereiten (z. B. „ein Flight mit genau 3 von 4 Plätzen belegt")?
3. Kann es zwei parallele Nutzer-Sitzungen simulieren (für Race-Condition- und Autorisierungstests)?
4. Prüft es nur sichtbare UI-Zustände oder auch HTTP-Antworten/Statuscodes und Cookie-Eigenschaften?
5. Wie geht es mit clientseitig deaktivierten Buttons um, wenn die serverseitige Prüfung fehlen könnte (IDOR-Tests)?
6. Sind die Testergebnisse deterministisch reproduzierbar oder eher heuristisch/KI-generiert bei jedem Lauf?
