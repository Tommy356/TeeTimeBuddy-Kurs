# TeeTimeBuddy

Webanwendung für Golfclubs, mit der Mitglieder spontane Mitspieler für Golfrunden finden können.

Entwickelt als Lehrprojekt im Rahmen des PHP-Kurses  
„Interaktive Gestaltung von Webseiten mit Datenbankanbindung"  
Golfclub Grün-Weiss · Version 1.0 · Mai 2025

---

## Voraussetzungen

| Software | Version | Download |
|---|---|---|
| XAMPP | 8.x | https://www.apachefriends.org |
| PHP | 8.1 oder höher | (in XAMPP enthalten) |
| MySQL/MariaDB | 10.x | (in XAMPP enthalten) |
| Browser | aktuell | Chrome, Firefox, Safari |

---

## Installation

### 1. Dateien kopieren

Den gesamten Projektordner `teetimebuddy` in den XAMPP-Webroot kopieren:

**Windows:**
```
C:\xampp\htdocs\teetimebuddy\
```

**macOS:**
```
/Applications/XAMPP/xamppfiles/htdocs/teetimebuddy/
```

### 2. XAMPP starten

Im XAMPP Control Panel:
- **Apache** → Start
- **MySQL** → Start

Beide Dienste müssen grün leuchten.

### 3. Datenbankschema einspielen

Browser öffnen → `http://localhost/phpmyadmin`

1. Links oben auf **„Neu"** klicken (oberste Ebene, nicht innerhalb einer Datenbank)
2. Oben auf **„Importieren"** klicken
3. Datei `db/schema.sql` auswählen → **„OK"**

Die Datenbank `teetimebuddy` mit vier Tabellen wird angelegt.

### 4. Testdaten einspielen

1. Links in der Baumstruktur auf **„teetimebuddy"** klicken
2. Oben auf **„Importieren"** klicken
3. Datei `db/testdaten.sql` auswählen → **„OK"**

### 5. Upload-Ordner anlegen und Rechte setzen

**Windows:** Ordner `uploads/profile_pics/` manuell anlegen — Rechte werden automatisch gesetzt.

**macOS:** Im Terminal:
```bash
sudo mkdir -p /Applications/XAMPP/xamppfiles/htdocs/teetimebuddy/uploads/profile_pics
sudo chmod 755 /Applications/XAMPP/xamppfiles/htdocs/teetimebuddy/uploads/profile_pics
```

> **Hinweis Produktion:** Im echten Betrieb den Apache-Benutzer als Eigentümer setzen
> statt `chmod 777` zu verwenden:
> ```bash
> sudo chown -R _www /Applications/XAMPP/xamppfiles/htdocs/teetimebuddy/uploads/
> ```

### 6. Dateiberechtigungen setzen (macOS)

```bash
sudo chmod -R 644 /Applications/XAMPP/xamppfiles/htdocs/teetimebuddy/
sudo find /Applications/XAMPP/xamppfiles/htdocs/teetimebuddy/ -type d -exec chmod 755 {} \;
```

### 7. App aufrufen

```
http://localhost/teetimebuddy/
```

---

## Testaccounts

Alle Accounts haben das Passwort **`test1234`**.

| Name | E-Mail | HCP | Typ |
|---|---|---|---|
| Lena Brinkmann | lena.brinkmann@example.de | 28,4 | Neumitglied |
| Jonas Kettler | jonas.kettler@example.de | 36,0 | Neumitglied |
| Sophie Wanders | sophie.wanders@example.de | 42,5 | Neumitglied |
| Thomas Verhülsdonk | thomas.verhuelsdonk@example.de | 12,1 | Erfahren |
| Martina Schäfer | martina.schaefer@example.de | 18,6 | Erfahren |
| Klaus Oppermann | klaus.oppermann@example.de | 5,3 | Erfahren |
| Anna Feldkötter | anna.feldkoetter@example.de | 22,0 | Erfahren |
| Bernd Hülsberg | bernd.huelsberg@example.de | 9,8 | Erfahren |

---

## Projektstruktur

```
teetimebuddy/
├── db/
│   ├── schema.sql              Datenbankschema (einmalig einspielen)
│   └── testdaten.sql           Testdaten (jederzeit neu einspielen)
├── includes/
│   ├── db.php                  PDO-Datenbankverbindung
│   ├── functions.php           Hilfsfunktionen (Formatierung, Sicherheit, Session)
│   └── header.php              Gemeinsamer Seitenkopf für alle geschützten Seiten
├── css/
│   └── style.css               Stylesheet (ohne externes Framework)
├── uploads/
│   └── profile_pics/           Profilbilder (manuell anlegen, siehe Installation)
├── index.php                   Startseite: Spielliste mit Filter
├── login.php                   Login-Formular
├── logout.php                  Session beenden
├── ankuendigung_erstellen.php  Neue Spielrunde ankündigen
├── teilnahme.php               Teilnahme anmelden
├── stornierung.php             Teilnahme stornieren
├── zurueckziehen.php           Ankündigung zurückziehen (mit Ersteller-Übertragung)
├── profil.php                  Profil anzeigen, bearbeiten, Bild hochladen
└── README.md                   Diese Datei
```

---

## Funktionsumfang

| Funktion | Beschreibung |
|---|---|
| Login / Logout | Session-basierte Authentifizierung mit `password_verify()` |
| Spielliste | Offene Ankündigungen mit Filter nach Datum, Platz, Loch |
| Details aufklappen | Ersteller, Mitspieler und Bemerkung per Klick sichtbar |
| Profilbilder in Karten | Bild des Erstellers und der Mitspieler in der Detailansicht |
| Ankündigung erstellen | Datum, Zeit, Platz, Loch, Mitspieler, Bemerkung |
| Ankündigung zurückziehen | Ohne Mitspieler: löschen. Mit Mitspielern: ältester Mitspieler übernimmt automatisch den Lead |
| Teilnahme anmelden | „Ich spiele mit" — mit Doppeleintrag-Schutz |
| Teilnahme stornieren | „Anmeldung stornieren" — Flight öffnet sich wieder |
| Profil bearbeiten | Spieltempo und „Über mich" bearbeitbar |
| Profilbild | Upload (JPG/PNG, max. 2 MB), sichere Speicherung |
| Gemeinsamer Header | Name und Profilbild des eingeloggten Users in der Navigation |

---

## Testdaten zurücksetzen

Zum sauberen Neustart `db/testdaten.sql` erneut in phpMyAdmin einspielen
(teetimebuddy auswählen → Importieren). Alle Daten werden dabei gelöscht
und neu befüllt. Das Schema bleibt unverändert.

---

## Bekannte Einschränkungen (bewusst, für Unterrichtszwecke)

- **N+1-Abfrage** in `index.php`: Mitspieler werden pro Ankündigung einzeln geladen.
  Optimierung mit `GROUP_CONCAT` als Übungsaufgabe für Tag 7.
- **Keine Benachrichtigung bei Ersteller-Übertragung**: Wenn ein Ankündiger zurückzieht
  und ein Mitspieler automatisch den Lead übernimmt, wird dieser nicht informiert.
  E-Mail-Benachrichtigung als mögliche Erweiterung.
- **Kein Passwort-Reset**: Passwörter können nur direkt in der DB geändert werden.
- **Kein Admin-Bereich**: HCP und Name nur über phpMyAdmin änderbar.
- **Keine E-Mail-Benachrichtigung**: Teilnahmen werden nicht per E-Mail bestätigt.

---

## Sicherheitshinweise für den Unterricht

| Thema | Umsetzung | Tag |
|---|---|---|
| SQL-Injection | Prepared Statements mit PDO überall | Tag 8 |
| XSS | `htmlspecialchars()` via `h()` bei allen Ausgaben | Tag 8 |
| Passwörter | `password_hash()` / `password_verify()` | Tag 8 |
| Session-Fixation | `session_regenerate_id(true)` nach Login | Tag 8 |
| Datei-Upload | MIME-Typ-Prüfung, Größenbegrenzung, sicherer Dateiname | Tag 9 |
| Zugriffsschutz | `nurEingeloggt()` auf allen geschützten Seiten | Tag 5 |

---

*TK IT-Consulting · Intern & vertraulich*