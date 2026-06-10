-- Schema-Erweiterung v1.5 — einmalig ausführen
ALTER TABLE golfclubs
    ADD COLUMN logo_pfad VARCHAR(255) NULL AFTER telefon;
