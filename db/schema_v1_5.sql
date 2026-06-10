-- =============================================================
--  TeeTimeBuddy – Datenbankschema
--  Datei   : db/schema_v1.5.sql
--  Version : 1.5
--  Zweck   : Erzeugt Datenbank und alle Tabellen (ohne Testdaten)
--  Aufruf  : mysql -u root -p < db/schema_v1.5.sql
--            oder: phpMyAdmin → SQL-Tab → Datei importieren
--
--  Änderungen v1.2:
--    - Neue Tabelle 'plaetze' (mit lat/lng) ersetzt ENUM in ankuendigungen
--    - ankuendigungen.platz_id (FK → plaetze) statt ENUM-Spalte
--    - DROP-Reihenfolge um plaetze ergänzt
--  Änderungen v1.3:
--    - mitglieder.geschlecht: ENUM('maennlich','weiblich','divers','unbestimmt') NULL
--      gemäß § 22 PStG; NULL = keine Angabe
--  Änderungen v1.4:
--    - mitglieder.berechtigungen: SET('join','post','seed','admin') NOT NULL DEFAULT 'join'
--      Kombinierbare Berechtigungen; Prüfung per FIND_IN_SET()
--  Änderungen v1.5:
--    - golfclubs.logo_pfad: VARCHAR(255) NULL
--      Relativer Pfad zum Club-Logo, z.B. uploads/club_logos/club_1.jpg
--      Wird über admin/clubs.php verwaltet
-- =============================================================

-- Datenbank anlegen (falls nicht vorhanden) und auswählen
CREATE DATABASE IF NOT EXISTS teetimebuddy
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE teetimebuddy;

-- Fremdschlüsselprüfung kurz deaktivieren (für sauberes DROP bei Neustart)
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS teilnahmen;
DROP TABLE IF EXISTS ankuendigungen;
DROP TABLE IF EXISTS mitglieder;
DROP TABLE IF EXISTS plaetze;
DROP TABLE IF EXISTS golfclubs;

SET FOREIGN_KEY_CHECKS = 1;

-- -------------------------------------------------------------
--  Tabelle: golfclubs
--  Enthält alle Clubs, die TeeTimeBuddy nutzen.
--  Aktuell: ein Datensatz (Heimclub). Struktur ist auf
--  künftige Mehrclub-Erweiterung ausgelegt.
-- -------------------------------------------------------------
CREATE TABLE golfclubs (
  id            INT            NOT NULL AUTO_INCREMENT,
  name          VARCHAR(120)   NOT NULL,               -- z.B. "Golfclub Hösel e.V."
  strasse       VARCHAR(120)   NOT NULL,
  plz           CHAR(5)        NOT NULL,               -- CHAR, nicht INT (führende Nullen!)
  ort           VARCHAR(80)    NOT NULL,
  website       VARCHAR(255)   NULL,
  telefon       VARCHAR(30)    NULL,
  lat           DECIMAL(9,6)   NULL,                   -- GPS-Breitengrad, z.B. 51.234567
  lng           DECIMAL(9,6)   NULL,                   -- GPS-Längengrad,  z.B.  6.987654
  plaetze       TINYINT        NOT NULL DEFAULT 1,     -- Anzahl Plätze (Nord, Süd, …)
  loch_anzahl   SMALLINT       NOT NULL DEFAULT 18,    -- Gesamtlöcher im Club
  logo_pfad     VARCHAR(255)   NULL,                   -- relativer Pfad, z.B. uploads/club_logos/club_1.jpg
  erstellt_am   TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (id)
) ENGINE=InnoDB
  COMMENT='Golfclubs, die TeeTimeBuddy einsetzen';

-- -------------------------------------------------------------
--  Tabelle: plaetze
--  Einzelne Golfplätze eines Clubs (z.B. Nord, Süd, Kurzplatz).
--  lat/lng ermöglichen künftige Kartenintegration je Platz.
-- -------------------------------------------------------------
CREATE TABLE plaetze (
  id            INT            NOT NULL AUTO_INCREMENT,
  club_id       INT            NOT NULL,               -- FK → golfclubs
  name          VARCHAR(50)    NOT NULL,               -- z.B. "Nord", "Süd", "Kurzplatz"
  loch_anzahl   TINYINT        NOT NULL DEFAULT 18,    -- typische Lochanzahl dieses Platzes
  lat           DECIMAL(9,6)   NULL,                   -- GPS-Breitengrad des Abschlags / Clubhauses
  lng           DECIMAL(9,6)   NULL,                   -- GPS-Längengrad

  PRIMARY KEY (id),
  CONSTRAINT fk_platz_club
    FOREIGN KEY (club_id) REFERENCES golfclubs(id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB
  COMMENT='Golfplätze (Parcours) eines Clubs';

-- -------------------------------------------------------------
--  Tabelle: mitglieder
--  Ein Mitglied gehört genau einem Club an (club_id).
--  Das Passwort wird ausschließlich als Hash gespeichert
--  (PHP: password_hash() / password_verify()).
--
--  berechtigungen: MySQL SET-Typ – mehrere Werte kombinierbar.
--  Prüfung in PHP : in_array('post', explode(',', $m['berechtigungen']))
--  Prüfung per SQL: FIND_IN_SET('post', berechtigungen)
-- -------------------------------------------------------------
CREATE TABLE mitglieder (
  id              INT            NOT NULL AUTO_INCREMENT,
  club_id         INT            NOT NULL,              -- FK → golfclubs
  vorname         VARCHAR(80)    NOT NULL,
  nachname        VARCHAR(80)    NOT NULL,
  email           VARCHAR(120)   NOT NULL,              -- Loginname; muss eindeutig sein
  passwort_hash   VARCHAR(255)   NOT NULL,              -- Ausgabe von password_hash()
  handicap        DECIMAL(4,1)   NOT NULL DEFAULT 54.0, -- DGV-Bereich: -10.0 bis 54.0
  geschlecht      ENUM('maennlich','weiblich','divers','unbestimmt')
                                 NULL DEFAULT NULL,     -- NULL = keine Angabe (§ 22 PStG)
  berechtigungen  SET('join','post','seed','admin')
                                 NOT NULL DEFAULT 'join', -- kombinierbare Berechtigungen
                                                          -- join : Flights beitreten
                                                          -- post : Flights erstellen
                                                          -- seed : Seed-Seite aufrufen
                                                          -- admin: globaler Zugriff
  spieltempo      ENUM('entspannt','normal','zuegig')
                                 NOT NULL DEFAULT 'normal',
  eintrittsdatum  DATE           NULL,                  -- Neumitglied = eintrittsdatum > NOW() - 2 YEARS
  bemerkung       VARCHAR(500)   NULL,                  -- Freitext des Mitglieds über sich selbst
  profilbild_pfad VARCHAR(255)   NULL,                  -- relativer Pfad, z.B. uploads/profile_pics/42.jpg
  erstellt_am     TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (id),
  UNIQUE  KEY uq_email      (email),
  CONSTRAINT fk_mitglied_club
    FOREIGN KEY (club_id) REFERENCES golfclubs(id)
    ON DELETE RESTRICT   -- Club nur löschbar, wenn keine Mitglieder mehr daran hängen
    ON UPDATE CASCADE
) ENGINE=InnoDB
  COMMENT='Clubmitglieder mit Login-Daten, Spielprofil und Berechtigungen';

-- -------------------------------------------------------------
--  Tabelle: ankuendigungen
--  Jede Ankündigung gehört einem Ersteller (Mitglied) und
--  definiert Datum, Platz, Lochanzahl und freie Plätze.
--  max_mitspieler: maximal 3 (4er-Flight minus Ersteller).
-- -------------------------------------------------------------
CREATE TABLE ankuendigungen (
  id              INT            NOT NULL AUTO_INCREMENT,
  ersteller_id    INT            NOT NULL,              -- FK → mitglieder
  platz_id        INT            NOT NULL,              -- FK → plaetze
  datum           DATE           NOT NULL,
  startzeit       TIME           NOT NULL,
  loch_anzahl     TINYINT        NOT NULL DEFAULT 18,   -- 9 oder 18
  max_mitspieler  TINYINT        NOT NULL DEFAULT 3,    -- 1–3 (4er-Flight: Ersteller + max. 3 Mitspieler)
  bemerkung       VARCHAR(200)   NULL,                  -- z.B. "locker", "Trainingsrunde"
  status          ENUM('offen','voll','archiviert')
                                 NOT NULL DEFAULT 'offen',
  erstellt_am     TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (id),
  CONSTRAINT chk_max_mitspieler
    CHECK (max_mitspieler BETWEEN 1 AND 3),             -- Flight: mind. 1, max. 3 Mitspieler
  CONSTRAINT fk_ank_ersteller
    FOREIGN KEY (ersteller_id) REFERENCES mitglieder(id)
    ON DELETE CASCADE    -- Mitglied gelöscht → seine Ankündigungen ebenfalls
    ON UPDATE CASCADE,
  CONSTRAINT fk_ank_platz
    FOREIGN KEY (platz_id) REFERENCES plaetze(id)
    ON DELETE RESTRICT   -- Platz nur löschbar, wenn keine Ankündigungen mehr daran hängen
    ON UPDATE CASCADE
) ENGINE=InnoDB
  COMMENT='Spielankündigungen mit Datum, Platz und verfügbaren Plätzen';

-- -------------------------------------------------------------
--  Tabelle: teilnahmen
--  Verbindungstabelle: welches Mitglied hat sich für welche
--  Ankündigung angemeldet?
--  UNIQUE-Constraint verhindert Doppelregistrierungen auf DB-Ebene,
--  unabhängig vom PHP-Code (Defense in Depth).
-- -------------------------------------------------------------
CREATE TABLE teilnahmen (
  id                INT        NOT NULL AUTO_INCREMENT,
  ankuendigung_id   INT        NOT NULL,                -- FK → ankuendigungen
  mitglied_id       INT        NOT NULL,                -- FK → mitglieder
  status            ENUM('angemeldet','abgesagt')
                               NOT NULL DEFAULT 'angemeldet',
  angemeldet_am     TIMESTAMP  NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (id),
  UNIQUE KEY uq_teilnahme (ankuendigung_id, mitglied_id), -- kein Doppeleintrag möglich
  CONSTRAINT fk_teil_ankuendigung
    FOREIGN KEY (ankuendigung_id) REFERENCES ankuendigungen(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT fk_teil_mitglied
    FOREIGN KEY (mitglied_id) REFERENCES mitglieder(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB
  COMMENT='Teilnahmemeldungen: Mitglied meldet sich für Ankündigung an';

-- =============================================================
--  Schema erfolgreich erstellt.
--  Nächster Schritt: seed/index.php aufrufen.
-- =============================================================