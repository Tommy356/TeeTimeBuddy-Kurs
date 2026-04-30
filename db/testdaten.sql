-- =============================================================
--  TeeTimeBuddy – Testdaten
--  Datei   : testdaten.sql
--  Version : 1.1
--  Zweck   : Befüllt die Tabellen mit realistischen Beispieldaten
--            für Unterricht, Demo und Entwicklung.
--  Voraus  : schema.sql wurde bereits eingespielt.
--  Aufruf  : mysql -u root -p teetimebuddy < testdaten.sql
--            oder: phpMyAdmin → SQL-Tab → Datei importieren
--
--  HINWEIS : Diese Datei kann jederzeit erneut eingespielt werden,
--            um einen sauberen Ausgangszustand herzustellen.
--            Alle bestehenden Daten werden dabei gelöscht.
-- =============================================================

USE teetimebuddy;

-- Bestehende Testdaten löschen.
-- DELETE FROM statt TRUNCATE, weil phpMyAdmin SET FOREIGN_KEY_CHECKS
-- beim Import manchmal ignoriert. Reihenfolge: erst Kind-, dann Elterntabellen.
DELETE FROM teilnahmen;
DELETE FROM ankuendigungen;
DELETE FROM mitglieder;
DELETE FROM golfclubs;

-- Auto-Increment-Zähler zurücksetzen (damit IDs wieder bei 1 beginnen)
ALTER TABLE teilnahmen    AUTO_INCREMENT = 1;
ALTER TABLE ankuendigungen AUTO_INCREMENT = 1;
ALTER TABLE mitglieder    AUTO_INCREMENT = 1;
ALTER TABLE golfclubs     AUTO_INCREMENT = 1;



-- =============================================================
--  1. Golfclubs
-- =============================================================
--  Koordinaten: Golfclub Hösel liegt in Ratingen bei Düsseldorf.
--  lat/lng auf ca. 50m genau (DECIMAL(9,6) reicht für GPS).
-- =============================================================

INSERT INTO golfclubs
  (id, name, strasse, plz, ort, website, telefon, lat, lng, plaetze, loch_anzahl)
VALUES
  (1,
   'Golfclub Hösel e.V.',
   'Hochstraße 4',
   '40883',
   'Ratingen',
   'https://www.golfclub-hoesel.de',
   '+49 2102 73031',
   51.273400,
   6.930800,
   2,        -- Platz Nord und Platz Süd
   36);      -- 2 × 18 Loch

-- =============================================================
--  2. Mitglieder  (8 Datensätze)
--
--  Passwörter sind alle "test1234" – als password_hash()-Ausgabe.
--  Der Hash wurde mit PHP erzeugt:
--    echo password_hash('test1234', PASSWORD_DEFAULT);
--
--  Neumitglied-Logik: eintrittsdatum < 2 Jahre → im PHP-Code berechnen:
--    $ist_neu = strtotime($mitglied['eintrittsdatum']) > strtotime('-2 years');
--
--  Im Unterricht: Passwort nie im Klartext speichern!
-- =============================================================

INSERT INTO mitglieder
  (id, club_id, vorname, nachname, email, passwort_hash,
   handicap, spieltempo, eintrittsdatum, bemerkung, profilbild_pfad)
VALUES

  -- Neumitglieder (eintrittsdatum < 2 Jahre)
  (1, 1, 'Lena',    'Brinkmann',
   'lena.brinkmann@example.de',
   '$2y$10$8X53w6x4UFh8rOs1AH8YZeXizKZ.jZzQKVVqacUAOGsFsYdMIxE2K', -- test1234
   28.4, 'entspannt',
   DATE_SUB(CURRENT_DATE, INTERVAL 4 MONTH),
   'Freue mich über Mitspieler, die Geduld mit Anfängern haben!',
   NULL),

  (2, 1, 'Jonas',   'Kettler',
   'jonas.kettler@example.de',
   '$2y$10$8X53w6x4UFh8rOs1AH8YZeXizKZ.jZzQKVVqacUAOGsFsYdMIxE2K',
   36.0, 'normal',
   DATE_SUB(CURRENT_DATE, INTERVAL 11 MONTH),
   NULL,
   NULL),

  (3, 1, 'Sophie',  'Wanders',
   'sophie.wanders@example.de',
   '$2y$10$8X53w6x4UFh8rOs1AH8YZeXizKZ.jZzQKVVqacUAOGsFsYdMIxE2K',
   42.5, 'entspannt',
   DATE_SUB(CURRENT_DATE, INTERVAL 18 MONTH),
   'Spiele lieber 9 Loch, bin aber für 18 offen.',
   NULL),

  -- Erfahrene Mitglieder (eintrittsdatum > 2 Jahre)
  (4, 1, 'Thomas',  'Verhülsdonk',
   'thomas.verhuelsdonk@example.de',
   '$2y$10$8X53w6x4UFh8rOs1AH8YZeXizKZ.jZzQKVVqacUAOGsFsYdMIxE2K',
   12.1, 'zuegig',
   DATE_SUB(CURRENT_DATE, INTERVAL 7 YEAR),
   'Spiele meist unter der Woche früh morgens. Neumitglieder herzlich willkommen.',
   NULL),

  (5, 1, 'Martina', 'Schäfer',
   'martina.schaefer@example.de',
   '$2y$10$8X53w6x4UFh8rOs1AH8YZeXizKZ.jZzQKVVqacUAOGsFsYdMIxE2K',
   18.6, 'normal',
   DATE_SUB(CURRENT_DATE, INTERVAL 4 YEAR),
   NULL,
   NULL),

  (6, 1, 'Klaus',   'Oppermann',
   'klaus.oppermann@example.de',
   '$2y$10$8X53w6x4UFh8rOs1AH8YZeXizKZ.jZzQKVVqacUAOGsFsYdMIxE2K',
   5.3, 'zuegig',
   DATE_SUB(CURRENT_DATE, INTERVAL 12 YEAR),
   'Turnierspieler. Bevorzuge flotte Runden ohne lange Wartezeiten.',
   NULL),

  (7, 1, 'Anna',    'Feldkötter',
   'anna.feldkoetter@example.de',
   '$2y$10$8X53w6x4UFh8rOs1AH8YZeXizKZ.jZzQKVVqacUAOGsFsYdMIxE2K',
   22.0, 'normal',
   DATE_SUB(CURRENT_DATE, INTERVAL 3 YEAR),
   NULL,
   'uploads/profile_pics/7.jpg'),

  (8, 1, 'Bernd',   'Hülsberg',
   'bernd.huelsberg@example.de',
   '$2y$10$8X53w6x4UFh8rOs1AH8YZeXizKZ.jZzQKVVqacUAOGsFsYdMIxE2K',
   9.8, 'zuegig',
   DATE_SUB(CURRENT_DATE, INTERVAL 9 YEAR),
   'Immer auf der Suche nach Spielpartnern für Platz Süd.',
   NULL);

-- =============================================================
--  3. Ankündigungen  (6 Datensätze)
--
--  HINWEIS: Datum CURRENT_DATE + N Tage nutzen, damit die
--  Testdaten auch nach dem Kursdatum noch "aktuell" wirken.
--  Für ältere Datensätze verwenden wir konkrete Daten in der
--  Vergangenheit (status = 'archiviert').
-- =============================================================

INSERT INTO ankuendigungen
  (id, ersteller_id, datum, startzeit, platz, loch_anzahl,
   max_mitspieler, bemerkung, status)
VALUES

  -- Offene Ankündigungen (für Demo der Spielliste)
  (1, 4, CURRENT_DATE + INTERVAL 1 DAY, '09:00:00',
   'nord', 18, 3, 'Entspannte Runde, gerne Neumitglieder', 'offen'),

  (2, 5, CURRENT_DATE + INTERVAL 1 DAY, '13:30:00',
   'sued', 18, 3, 'Zügiges Tempo, HCP unter 30', 'offen'),

  (3, 7, CURRENT_DATE + INTERVAL 2 DAY, '08:00:00',
   'nord', 9,  3, 'Kurzrunde vor der Arbeit', 'offen'),

  (4, 6, CURRENT_DATE + INTERVAL 2 DAY, '11:00:00',
   'kurzplatz', 9, 2, 'Pitching & Chipping üben', 'offen'),

  -- Volle Ankündigung (zeigt, wie status='voll' dargestellt wird)
  (5, 8, CURRENT_DATE + INTERVAL 3 DAY, '10:00:00',
   'sued', 18, 3, 'Trainingsrunde', 'voll'),

  -- Archivierte Ankündigung (vergangenes Datum)
  (6, 4, CURRENT_DATE - INTERVAL 7 DAY, '09:30:00',
   'nord', 18, 3, 'Letzte Woche', 'archiviert');

-- =============================================================
--  4. Teilnahmen  (7 Datensätze)
--
--  Regeln:
--  - Ersteller taucht NICHT in teilnahmen auf (er ist der Host)
--  - Ankündigung 5 (voll) hat max. 2 Mitspieler → status='voll'
--  - Ankündigung 6 (archiviert) hat historische Einträge
-- =============================================================

INSERT INTO teilnahmen
  (ankuendigung_id, mitglied_id, status)
VALUES

  -- Ankündigung 1 (max 3): 2 Mitspieler angemeldet → noch 1 Platz frei
  (1, 1, 'angemeldet'),   -- Lena meldet sich bei Thomas an
  (1, 2, 'angemeldet'),   -- Jonas ebenfalls

  -- Ankündigung 2 (max 2): 1 Mitspieler angemeldet → noch 1 Platz frei
  (2, 8, 'angemeldet'),   -- Bernd meldet sich bei Martina an

  -- Ankündigung 3 (max 3): 1 Mitspieler angemeldet
  (3, 3, 'angemeldet'),   -- Sophie meldet sich bei Anna an

  -- Ankündigung 5 (max 3, voll): 3 Mitspieler → kein Platz mehr
  (5, 1, 'angemeldet'),
  (5, 3, 'angemeldet'),
  (5, 2, 'angemeldet'),

  -- Ankündigung 6 (archiviert): historische Teilnahme
  (6, 5, 'angemeldet');

-- =============================================================
--  Kontrollabfragen (optional ausführen zur Überprüfung)
--
--  SELECT * FROM golfclubs;
--  SELECT id, vorname, nachname, handicap, ist_neumitglied FROM mitglieder;
--  SELECT a.id, m.vorname, m.nachname, a.datum, a.platz, a.status,
--         (a.max_mitspieler - COUNT(t.id)) AS freie_plaetze
--  FROM   ankuendigungen a
--  JOIN   mitglieder m ON m.id = a.ersteller_id
--  LEFT   JOIN teilnahmen t ON t.ankuendigung_id = a.id AND t.status = 'angemeldet'
--  WHERE  a.status = 'offen'
--  GROUP  BY a.id
--  ORDER  BY a.datum, a.startzeit;
-- =============================================================

-- Testdaten erfolgreich eingespielt.
-- Alle Passwörter: test1234