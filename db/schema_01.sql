-- teetimebuddy.sql
-- Zeichensatz: utf8mb4 für Umlaute und Sonderzeichen

CREATE DATABASE IF NOT EXISTS teetimebuddy
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE teetimebuddy;

-- -------------------------------------------------------
-- Tabelle: mitglieder  (GEÄNDERT: club_id hinzugefügt)
-- -------------------------------------------------------
CREATE TABLE mitglieder (
  id              INT           NOT NULL AUTO_INCREMENT,
  club_id         INT           NOT NULL,            -- FK → golfclubs
  vorname         VARCHAR(80)   NOT NULL,
  nachname        VARCHAR(80)   NOT NULL,
  email           VARCHAR(120)  NOT NULL,
  passwort_hash   VARCHAR(255)  NOT NULL,
  handicap        DECIMAL(4,1)  NOT NULL DEFAULT 54.0,
  spieltempo      ENUM('entspannt','normal','zuegig') NOT NULL DEFAULT 'normal',
  ist_neumitglied TINYINT(1)    NOT NULL DEFAULT 1,
  profilbild_pfad VARCHAR(255)  NULL,
  erstellt_am     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (id),
  UNIQUE KEY uq_email (email),
  CONSTRAINT fk_mitglied_club
    FOREIGN KEY (club_id) REFERENCES golfclubs(id)
    ON DELETE RESTRICT   -- Club nicht löschbar, solange Mitglieder existieren
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Tabelle: ankuendigungen
-- -------------------------------------------------------
CREATE TABLE ankuendigungen (
  id              INT           NOT NULL AUTO_INCREMENT,
  ersteller_id    INT           NOT NULL,
  datum           DATE          NOT NULL,
  startzeit       TIME          NOT NULL,
  platz           ENUM('nord','sued','kurzplatz') NOT NULL,
  loch_anzahl     TINYINT       NOT NULL DEFAULT 18, -- 9 oder 18
  max_mitspieler  TINYINT       NOT NULL DEFAULT 3,  -- max. 3 (4er-Flight)
  bemerkung       VARCHAR(200)  NULL,
  status          ENUM('offen','voll','archiviert') NOT NULL DEFAULT 'offen',
  erstellt_am     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (id),
  CONSTRAINT fk_ank_ersteller
    FOREIGN KEY (ersteller_id) REFERENCES mitglieder(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Tabelle: teilnahmen
-- -------------------------------------------------------
CREATE TABLE teilnahmen (
  id                INT       NOT NULL AUTO_INCREMENT,
  ankuendigung_id   INT       NOT NULL,
  mitglied_id       INT       NOT NULL,
  status            ENUM('angemeldet','abgesagt') NOT NULL DEFAULT 'angemeldet',
  angemeldet_am     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (id),
  UNIQUE KEY uq_teilnahme (ankuendigung_id, mitglied_id), -- kein Doppeleintrag
  CONSTRAINT fk_teil_ankuendigung
    FOREIGN KEY (ankuendigung_id) REFERENCES ankuendigungen(id)
    ON DELETE CASCADE,
  CONSTRAINT fk_teil_mitglied
    FOREIGN KEY (mitglied_id) REFERENCES mitglieder(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;
-- -------------------------------------------------------
-- Tabelle: golfclubs  (NEU)
-- -------------------------------------------------------
CREATE TABLE golfclubs (
  id            INT            NOT NULL AUTO_INCREMENT,
  name          VARCHAR(120)   NOT NULL,
  strasse       VARCHAR(120)   NOT NULL,
  plz           CHAR(5)        NOT NULL,
  ort           VARCHAR(80)    NOT NULL,
  website       VARCHAR(255)   NULL,
  telefon       VARCHAR(30)    NULL,
  lat           DECIMAL(9,6)   NULL,   -- z.B. 51.234567
  lng           DECIMAL(9,6)   NULL,   -- z.B.  6.987654
  plaetze       TINYINT        NOT NULL DEFAULT 1,  -- Anzahl Plätze (Nord/Süd/…)
  loch_anzahl   SMALLINT       NOT NULL DEFAULT 18, -- Gesamtlöcher im Club
  erstellt_am   TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (id)
) ENGINE=InnoDB;
