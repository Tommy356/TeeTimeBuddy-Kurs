# Ab jetzt alle Änderungen am Code hier festhalten

---

## 2026-06-28 — Rebranding abgeschlossen ✓

Alle Arbeiten aus dem Rebranding-Prompt (`/Prompts/Claude-Code-Prompt_TeeTimeBuddy-Branding.md`) umgesetzt und auf Produktivserver deployed:
- Grün-Töne vollständig durch Blau ersetzt (Buttons, Badges, Card-Header, Footer, Hero)
- Text-Schriftzüge „TeeTimeBuddy" in Navbar/Header durch SVG-Logo-Bilder ersetzt (transparent-Varianten)
- Navbar: weißer Hintergrund, Logo 42px
- Login: gestapeltes Logo über Formular
- Admin-Navbar: dunkelblaue Bar mit Icon-Logo
- Upload-Funktion auf Produktivserver bestätigt funktionsfähig

---

## 2026-06-28 — Navbar-Logo: Verkleinerung auf 42px (−25 %), Cache-Buster v=5

### css/styles.css
- **Geändert:** Logo-Höhe von 56px auf 42px (−25 %) — passt jetzt auf Web und kleine Smartphones gleichermassen

### Alle 11 Seiten
- **Geändert:** `styles.css?v=4` → `styles.css?v=5` (Cache-Buster erhöht)

### Deployment
- 64 Dateien via SFTP hochgeladen (python3 deploy.py)

---

## 2026-06-28 — Deployment #2: CSS Cache-Buster v=2 → v=3

### Alle Seiten (11 Dateien)
- **Geändert:** `styles.css?v=2` → `styles.css?v=3` um Server-Cache zu umgehen
- **Ergebnis:** Styles auf Produktivserver korrekt geladen, Upload-Funktion bestätigt funktionsfähig

---

## 2026-06-28 — FTP-Deployment: deploy.py + .env-Konfiguration

### deploy.py (NEU)
- Python-Script via paramiko/SFTP (kein externes Tool nötig)
- Liest Zugangsdaten aus `.env` (nie ins Git committed)
- Dry-Run-Modus: `python3 deploy.py --dry-run`
- Schließt aus: `.git`, `config.php`, `db/`, `docs/`, `practice/`, `seed/`, `archive/`, `uploads/`-Inhalte, `Prompts/`, `TestsAndChecks/`, `assets/img/brand-assets/`
- Legt `uploads/profile_pics/` und `uploads/club_logos/` auf dem Server an

### .env.example (NEU)
- Template mit allen nötigen SFTP-Variablen
- `.env` selbst in `.gitignore` eingetragen

### .gitignore
- `.env` ergänzt

---

## 2026-06-28 — Upload-Debugging: Bessere Fehlermeldung + Diagnose-Skript

### profil.php
- **Geändert:** Upload-Fehlerbehandlung zeigt jetzt den genauen `UPLOAD_ERR_*`-Code an statt generischer Meldung

### tools/upload_check.php (NEU — temporär!)
- Diagnose-Skript für Produktionsserver, Aufruf mit Token `?token=ttb-debug`
- Prüft: php.ini-Upload-Limits, Verzeichnisse, Schreibrechte, open_basedir, Server-User
- **Nach dem Debugging vom Server löschen!**

---

## 2026-06-28 — Navbar-Logo: Endgültige Höhe 56px

### css/styles.css
- **Geändert:** Logo-Höhe final auf 56px (nach Zwischenschritten 36→48→64→128→56px)

---

## 2026-06-28 — SVG-Logos: viewBox auf Content-Bereich beschnitten

### assets/img/logo-horizontal-transparent.svg
- **Geändert:** `viewBox="117 283 965 329"` gesetzt, `width`/`height` auf Content-Größe angepasst
- **Grund:** SVG-Canvas war 1200×896, eigentlicher Inhalt nur Y 303–592 (je ~300px Leerraum oben/unten)

### assets/img/logo-icon-transparent.svg
- **Geändert:** `viewBox="225 186 576 644"` gesetzt, `width`/`height` angepasst
- **Grund:** SVG-Canvas 1024×1024, Inhalt nur X 245–781, Y 206–810

---

## 2026-06-28 — Navbar: Heller Hintergrund (weißes Logo-Problem)

### partials/navbar.php
- **Geändert:** `navbar-dark` → `navbar-light`, Hintergrund von `var(--ttb-color-primary)` auf `#ffffff`
- **Neu:** `border-bottom` + leichter `box-shadow` für Tiefe
- **Geändert:** Admin-Link von `text-warning` auf `--ttb-color-accent-dark` + `fw-semibold`
- **Geändert:** Profillink — `text-white` entfernt (war auf weißer Navbar unsichtbar)
- **Geändert:** Logout-Button von `btn-outline-light` auf `btn-outline-primary`

---

## 2026-06-28 — Rebranding: Grün → Blau, Logos einbinden

### css/styles.css
- **Neu:** CSS Custom Properties `:root` eingefügt (`--ttb-color-primary: #0760A4`, `--ttb-color-primary-dark`, `--ttb-color-primary-light`, `--ttb-color-accent: #08A1DA`, `--ttb-color-accent-dark`, `--ttb-color-accent-light`, `--ttb-color-text-on-primary`, `--ttb-color-text-on-accent`)
- **Geändert:** `.navbar.bg-dark` — Hintergrundfarbe von `#1a4a35` auf `var(--ttb-color-primary)`
- **Entfernt:** `.brand-teetime` und `.brand-buddy` (Text-Schriftzug-Klassen, da durch Logo-Bild ersetzt)
- **Neu:** CSS-Regeln für `.navbar-brand img.logo-horizontal` und `.logo-icon`

### partials/navbar.php
- **Geändert:** Navbar-Inline-Style von `#1a4a35` auf `var(--ttb-color-primary)`
- **Ersetzt:** Text-Schriftzug `<span>TeeTime</span><span>Buddy</span>` durch `<img logo-horizontal-transparent.svg>` (Navbar) + `<img logo-icon-transparent.svg>` (Fallback)

### partials/footer.php
- **Geändert:** Footer-Hintergrund von `#f0f4f1` (grün) auf `var(--ttb-color-primary-light)` (#e8f1f9, blau)
- **Geändert:** Footer-Border von `#c8d8cc` auf `#b8d0e8` (blau-grau)

### welcome.php
- **Geändert:** Hero-Hintergrund von `#1a4a35` auf `var(--ttb-color-primary)`
- **Geändert:** 3× Feature-Box-Hintergrund von `#eaf4ee` (grün) auf `var(--ttb-color-accent-light)` (#e5f6fd, blau)
- **Neu:** Favicon-Link in `<head>`

### login.php
- **Neu:** `logo-stacked-transparent.svg` über dem Login-Formular (180px, zentriert)
- **Neu:** Favicon-Link in `<head>`

### admin/partials/navbar.php
- **Geändert:** Navbar-Bg von `#1a2e3b` auf `var(--ttb-color-primary-dark)` (#054d82)
- **Neu:** `logo-icon-transparent.svg` (28px) vor "Admin"-Text

### Alle Seiten (15 Dateien)
- **Neu:** Favicon `<link rel="icon" type="image/svg+xml" href="assets/img/logo-icon-transparent.svg">` in `<head>` aller Seiten

### Admin-Seiten (4 Dateien)
- **Neu:** `<link href="<?= BASE_URL ?>/css/styles.css">` ergänzt (fehlte bisher)

### Grüne Buttons/Kacheln/Badges → Blau (17 Fundstellen in 14 Dateien)
- `btn-success` → `btn-primary`
- `btn-outline-success` → `btn-outline-primary`
- `card-header bg-success` → `card-header bg-primary`
- `badge bg-success` → `badge bg-primary`
