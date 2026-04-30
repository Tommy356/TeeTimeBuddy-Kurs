## Schritt-für-Schritt-Plan  
### Schritt 1 – Datenbank & Setup (entspricht Tag 6)  
Zuerst das SQL-Schema mit den drei Tabellen mitglieder, ankuendigungen, teilnahmen — plus sinnvolle Testdaten (5–6 Mitglieder, ein paar Ankündigungen).
### Schritt 2 – Grundgerüst & Hilfsfunktionen (Tag 1–3)  
index.php mit PHP-Einbettung, functions.php mit formatHandicap(), formatDatum(), countFreiePlaetze().
### Schritt 3 – Formulare (Tag 4)  
Ankündigungs-Formular mit GET/POST, Validierung, Fehleranzeige — zunächst ohne DB.
### Schritt 4 – Login & Sessions (Tag 5)  
Login-Seite, $_SESSION, Zugriffsschutz via auth.php, Logout.  
### Schritt 5 – Datenbankanbindung (Tag 7)  
Alle Formulare gegen die DB verdrahten: INSERT, JOIN-Abfragen, dynamische Platz-Berechnung.  
### Schritt 6 – Sicherheit (Tag 8)  
Prepared Statements überall, htmlspecialchars() für alle Ausgaben, password_hash() / password_verify().  
### Schritt 7 – Profilbild-Upload (Tag 9)  
$_FILES, Validierung (nur JPG/PNG, max. 2 MB), sichere Speicherung, Anzeige im Profil.  
### Schritt 8 – Politur & README (Tag 10)  
Setup-Anleitung, Kommentare vervollständigen, Testlauf.  

## Projektstruktur:  

teetimebuddy/ 

├── db/  
│   └── teetimebuddy.sql          ← Datenbankschema + Testdaten  
├── includes/  
│   ├── db.php                    ← PDO-Verbindung  
│   ├── functions.php             ← Hilfsfunktionen (Tag 3)  
│   └── auth.php                  ← Session-Schutz (Tag 5)  
├── uploads/  
│   └── profile_pics/             ← Profilbilder (Tag 9)  
├── css/  
│   └── style.css  
├── index.php                     ← Startseite / Spielliste  
├── login.php                     ← Login-Formular  
├── logout.php  
├── ankuendigung_erstellen.php    ← Formular (Tag 4+7)  
├── teilnahme.php                 ← Teilnahme-Button (Tag 7)  
├── profil.php                    ← Mitgliederprofil + Foto (Tag 9)  
└── README.md                     ← Setup-Anleitung  
