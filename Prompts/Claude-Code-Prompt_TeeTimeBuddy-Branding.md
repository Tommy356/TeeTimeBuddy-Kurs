# Prompt für Claude Code (VS Code Plugin) – TeeTimeBuddy Rebranding

Ich möchte die komplette Webseite **TeeTimeBuddy** (eine PHP-Webanwendung für einen
Golfclub, mit Login, Spielankündigungen, Spielliste und Mitgliederprofil) auf ein neues
Branding umstellen. Geh dabei strukturiert vor: **zuerst Bestandsaufnahme, dann Plan
vorlegen, erst nach meiner Bestätigung Dateien ändern.**

## 1. Bestandsaufnahme (zuerst, ohne etwas zu ändern)

- Durchsuche das gesamte Projekt nach allen CSS-/SCSS-/LESS-Dateien und nach
  Inline-Styles mit hartcodierten Farbwerten (Hex, `rgb()`, benannte Farben).
- Finde alle Stellen, an denen aktuell ein Logo, ein Favicon oder ein Schriftzug
  eingebunden ist (HTML-`<img>`-Tags, `<link rel="icon">`, CSS-`background-image`, etc.).
- Liste alle Templates/Partials/Seiten auf, die ein Layout mit Header/Navigation
  besitzen (z. B. Login, Startseite/Spielliste, Ankündigung erstellen, Profil,
  Fehlerseiten, Footer-Include).
- Stelle fest, ob ein CSS-Framework genutzt wird (reines CSS, Bootstrap, Tailwind o. ä.)
  und wo die zentrale Stelle für globale Styles liegt.

Fasse das Ergebnis kurz zusammen, bevor du weitermachst.

## 2. Bereitgestellte Markenelemente

Im Projektordner liegt: `/assets/img/`

| Datei | Format | Maße | Verwendungszweck |
| --- | --- | --- | --- |
| `logo-icon.svg` / `logo-icon.png` | Icon allein (Golfball auf Tee mit Welle) | 1024×1024, quadratisch | Favicon, App-Icon, kleine quadratische Slots |
| `logo-horizontal.svg` / `logo-horizontal.png` | Icon + Schriftzug nebeneinander | 1200×896 | Header / Navigationsleiste auf allen Seiten |
| `logo-stacked.svg` / `logo-stacked.png` | Icon über Schriftzug | 1024×1024, quadratisch | Login-Seite, große Hero-/Splash-Bereiche |

**Wichtige Einschränkungen der Dateien (bitte beachten):**

- Die PNGs haben einen **weißen, nicht transparenten Hintergrund** (kein Alphakanal).
  Auf weißen/hellen Flächen unproblematisch – auf farbigen oder dunklen Hintergründen
  (z. B. dunkler Header) entsteht ein sichtbarer weißer Kasten. Bitte für solche Fälle
  entweder die SVG-Variante einsetzen oder mich vorher informieren, dass eine
  freigestellte Version nötig wäre.
- Die SVGs sind **automatisch aus den PNGs nachgezeichnete Vektorpfade** (Raster-zu-
  Vektor-Tracing), keine handgepflegten cleanen Vektor-Logos. Sie enthalten viele kleine
  Antialiasing-Flächen in Beinahe-Weiß-Tönen. Sie skalieren zwar verlustfrei, sind aber
  nicht "clean" editierbar (z. B. nicht einfach in Einzelfarben aufzuteilen).

## 3. Farbpalette

Aus den Logo-Pixeln exakt gemessen:

- **Primärfarbe (dunkles Blau):** `#0760A4` – Tee/Stiel, linke Ballhälfte, ein Teil des Schriftzugs
- **Akzentfarbe (helles Blau):** `#08A1DA` – rechte Ballhälfte, Welle, anderer Teil des Schriftzugs
- **Weiß:** `#FFFFFF` – Punkte auf dem Ball, Hintergrund

Bitte daraus ein vollständiges, konsistentes Farbschema ableiten:

- CSS-Custom-Properties (oder SCSS-Variablen, je nachdem was im Projekt verwendet wird)
  zentral definieren, z. B.:
  ```css
  :root {
    --ttb-color-primary: #0760A4;
    --ttb-color-primary-dark: ...   /* abgeleitet, für Hover/Active */
    --ttb-color-primary-light: ...
    --ttb-color-accent: #08A1DA;
    --ttb-color-accent-dark: ...
    --ttb-color-accent-light: ...
    --ttb-color-text-on-primary: ...   /* Kontrast prüfen, WCAG AA */
    --ttb-color-text-on-accent: ...
  }
  ```
- Helligkeits-Varianten (Hover-/Active-States, leichte Hintergrundtönungen für Karten/
  Badges) konsistent aus den beiden Grundfarben ableiten, nicht frei erfinden.
- Kontrast von Text auf farbigen Flächen gegen WCAG-AA prüfen (mind. 4.5:1 für
  Fließtext) und ggf. anpassen.

## 4. Umsetzung (erst nach meiner Bestätigung des Plans aus Schritt 1)

1. Lege die Farbvariablen zentral an (neue Datei z. B. `brand-colors.css` oder Ergänzung
   im bestehenden globalen Stylesheet – je nachdem, was zur Projektstruktur passt).
2. Ersetze **alle** in Schritt 1 gefundenen hartcodierten Farbwerte in den Stylesheets
   durch die neuen Variablen.
3. Binde die Logos ein:
   - Favicon (`logo-icon`) in `<head>` aller Templates/Layout-Includes verlinken.
   - `logo-horizontal` in Header/Navigation auf allen Seiten (eingeloggter Bereich
     und öffentliche Seiten), verlinkt zur Startseite/Spielliste.
   - `logo-stacked` groß auf der Login-Seite oberhalb des Formulars.
   - Falls ein Footer existiert: passendes Logo/Icon dort ebenfalls einsetzen.
4. Responsives Verhalten: Auf schmalen Breakpoints (Mobile) in der Navigationsleiste
   ggf. auf `logo-icon` statt `logo-horizontal` wechseln, wenn der Platz nicht reicht.
5. Gehe **alle** unter Schritt 1 gelisteten Templates/Partials durch und stelle sicher,
   dass Farbgebung und Logo-Nutzung überall identisch und vollständig sind – keine
   Restfarben oder alten Logo-Referenzen aus dem bisherigen Design.
6. Fasse am Ende zusammen, welche Dateien geändert wurden, und weise auf Stellen hin,
   an denen du wegen der weißen Hintergründe der PNGs Kompromisse machen musstest.

## 5. Vorgehensweise

- Bitte **nicht** alles in einem Schritt blind durchpatchen. Erst Bestandsaufnahme +
  Plan zeigen, dann nach meinem OK umsetzen.
- Halte das Rebranding in einem eigenen, klar abgegrenzten Commit (keine Vermischung
  mit anderen Änderungen).
- Wenn unklar ist, welches Logo-Format an einer bestimmten Stelle am besten passt,
  frag kurz nach statt zu raten.
