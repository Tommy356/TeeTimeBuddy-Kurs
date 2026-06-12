<?php
// =============================================================================
// TeeTimeBuddy · Datenbank-Seeder (Funktionsbaustein)
// Datei   : seed/seed.php
// Zweck   : Stellt seed_datenbank() bereit – kein direkter HTML-Output.
//           Wird von seed/index.php per require eingebunden.
//
// Lernziele (ab Tag 5):
//   · PDO-Verbindung aufbauen (new PDO, Optionen)
//   · JSON-Datei einlesen und dekodieren (file_get_contents, json_decode)
//   · Prepared Statements: prepare() / execute()
//   · password_hash() für sichere Passwörter
//   · Zufallswerte: array_rand(), rand(), date() + strtotime()
// =============================================================================


// -----------------------------------------------------------------------------
// Konfiguration
// -----------------------------------------------------------------------------
require_once __DIR__ . '/../config.php';

define('SEED_SCHEMA_DATEI', __DIR__ . '/../db/schema_v1.5.sql');

// -----------------------------------------------------------------------------
// Hilfsfunktionen (intern)
// -----------------------------------------------------------------------------

/**
 * Gibt ein zufälliges Datum relativ zu heute zurück (±$tage).
 * Positive Werte = Zukunft, negative = Vergangenheit.
 */
function _seed_zufalls_datum(int $tage_min, int $tage_max): string {
    $offset = rand($tage_min, $tage_max);
    return date('Y-m-d', strtotime("$offset days"));
}

/**
 * Gibt eine zufällige Startzeit zwischen 07:00 und 16:00 zurück,
 * auf 10-Minuten-Schritte gerundet.
 */
function _seed_zufalls_startzeit(): string {
    $stunde  = rand(7, 15);
    $minuten = [0, 10, 20, 30, 40, 50][rand(0, 5)];
    return sprintf('%02d:%02d:00', $stunde, $minuten);
}

/**
 * Erzeugt eine eindeutige E-Mail-Adresse aus Vor- und Nachname.
 * Umlaute werden vereinfacht, Leerzeichen entfernt.
 */
function _seed_email(string $vorname, string $nachname, int $index): string {
    $map = ['ä'=>'ae','ö'=>'oe','ü'=>'ue','Ä'=>'Ae','Ö'=>'Oe','Ü'=>'Ue','ß'=>'ss'];
    $v = strtolower(strtr($vorname, $map));
    $n = strtolower(strtr($nachname, $map));
    $v = preg_replace('/[^a-z]/', '', $v);
    $n = preg_replace('/[^a-z]/', '', $n);
    return "{$v}.{$n}{$index}@teetimebuddy.test";
}


/**
 * Liest SEED_SCHEMA_DATEI ein und führt alle SQL-Statements aus (DROP + CREATE).
 * Gibt false zurück wenn die Datei fehlt oder ein Statement scheitert.
 */
function _seed_schema_anwenden(PDO $pdo, array &$log): bool {
    if (!file_exists(SEED_SCHEMA_DATEI)) {
        $log[] = ['status' => 'fehler', 'meldung' => 'Schema-Datei nicht gefunden: ' . SEED_SCHEMA_DATEI];
        return false;
    }
    $sql = file_get_contents(SEED_SCHEMA_DATEI);

    // Kommentare entfernen, bevor wir auf Semikolons aufteilen –
    // sonst würde ein ';' innerhalb eines Kommentars als Statement-Grenze erkannt.
    $sql = preg_replace('/--[^\n]*/', '', $sql);          // Zeilenkommentare entfernen
    $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);      // Block-Kommentare entfernen

    // PDO::exec() führt immer nur ein Statement aus; deshalb die Datei
    // am Semikolon aufteilen und jedes Statement einzeln senden.
    $statements = array_filter(array_map('trim', explode(';', $sql)), fn($s) => $s !== '');
    try {
        foreach ($statements as $stmt) {
            $pdo->exec($stmt);
        }
        $log[] = ['status' => 'ok', 'meldung' => 'Schema v1.4 eingespielt (' . count($statements) . ' Statements).'];
        return true;
    } catch (PDOException $e) {
        $log[] = ['status' => 'fehler', 'meldung' => 'Schema-Fehler: ' . $e->getMessage()];
        return false;
    }
}


// -----------------------------------------------------------------------------
// Hauptfunktion
// -----------------------------------------------------------------------------

/**
 * Initialisiert die Datenbank mit Testdaten aus data.json.
 *
 * @return array  Log-Einträge als ['status' => 'ok'|'fehler', 'meldung' => '...']
 */
function seed_datenbank(): array {

    $log = [];

    // --- 1. Datenbankverbindung (ohne dbname – Schema-SQL legt DB an) ----------
    // Kein dbname im DSN: falls die Datenbank noch nicht existiert, würde die
    // Verbindung sonst sofort fehlschlagen. Das Schema-SQL erzeugt sie selbst.
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                // Fehler als Exception werfen statt als stille Rückgabewerte –
                // so können wir sie mit try/catch abfangen.
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                // fetchAll() gibt immer assoziative Arrays zurück (Spaltenname als Key).
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
        $log[] = ['status' => 'ok', 'meldung' => 'Datenbankverbindung aufgebaut.'];
    } catch (PDOException $e) {
        $log[] = ['status' => 'fehler', 'meldung' => 'Verbindung fehlgeschlagen: ' . $e->getMessage()];
        return $log;
    }

    // --- 2. Schema zurücksetzen und neu anlegen --------------------------------
    if (!_seed_schema_anwenden($pdo, $log)) {
        return $log;
    }
    $pdo->exec('USE ' . DB_NAME);

    // --- 3. JSON-Stammdaten laden (nach Schema-Reset) -------------------------
    $json_pfad = __DIR__ . '/data.json';
    if (!file_exists($json_pfad)) {
        $log[] = ['status' => 'fehler', 'meldung' => 'data.json nicht gefunden: ' . $json_pfad];
        return $log;
    }

    $daten = json_decode(file_get_contents($json_pfad), true);
    if ($daten === null) {
        $log[] = ['status' => 'fehler', 'meldung' => 'data.json konnte nicht geparst werden (JSON-Fehler).'];
        return $log;
    }
    $log[] = ['status' => 'ok', 'meldung' => 'data.json geladen: '
        . count($daten['clubs']) . ' Clubs, '
        . count($daten['mitglieder']) . ' Mitglieder-Vorlagen.'];

    // --- 4. Golfclubs & Plätze einfügen ---------------------------------------
    $stmt_club = $pdo->prepare(
        'INSERT INTO golfclubs (name, strasse, plz, ort, website, telefon, lat, lng)
         VALUES (:name, :strasse, :plz, :ort, :website, :telefon, :lat, :lng)'
    );
    $stmt_platz = $pdo->prepare(
        'INSERT INTO plaetze (club_id, name, loch_anzahl, lat, lng)
         VALUES (:club_id, :name, :loch_anzahl, :lat, :lng)'
    );

    $club_ids = [];   // club_name => id  (für Mitglieder-Zuordnung)
    $plaetze  = [];   // alle Plätze als ['id' => ..., 'loch_anzahl' => ...] (für Ankündigungen)

    foreach ($daten['clubs'] as $club) {
        try {
            $stmt_club->execute([
                ':name'     => $club['name'],
                ':strasse'  => $club['strasse'],
                ':plz'      => $club['plz'],
                ':ort'      => $club['ort'],
                ':website'  => $club['website']  ?? null,
                ':telefon'  => $club['telefon']  ?? null,
                ':lat'      => $club['lat']       ?? null,
                ':lng'      => $club['lng']       ?? null,
            ]);
            $club_id = (int) $pdo->lastInsertId();
            $club_ids[$club['name']] = $club_id;
            $log[] = ['status' => 'ok', 'meldung' => "Club eingefügt: {$club['name']} (ID {$club_id})"];

            foreach ($club['plaetze'] as $platz) {
                $stmt_platz->execute([
                    ':club_id'     => $club_id,
                    ':name'        => $platz['name'],
                    ':loch_anzahl' => $platz['loch_anzahl'],
                    ':lat'         => $platz['lat'] ?? null,
                    ':lng'         => $platz['lng'] ?? null,
                ]);
                $platz_id  = (int) $pdo->lastInsertId();
                // loch_anzahl merken, damit Ankündigungen nur gültige Werte verwenden
                $plaetze[] = ['id' => $platz_id, 'loch_anzahl' => (int)$platz['loch_anzahl']];
                $log[] = ['status' => 'ok', 'meldung' => "  → Platz: {$platz['name']} ({$platz['loch_anzahl']} Loch, ID {$platz_id})"];
            }
        } catch (PDOException $e) {
            $log[] = ['status' => 'fehler', 'meldung' => "Club '{$club['name']}' fehlgeschlagen: " . $e->getMessage()];
        }
    }

    // --- 5. Mitglieder einfügen -----------------------------------------------
    // Kursteilnehmer (_gruppe = 'kursteilnehmer') werden IMMER vollständig eingefügt.
    // Von den Dummy-Mitgliedern (_gruppe = 'dummy') wird zufällig gesampelt,
    // so dass die Gesamtanzahl SEED_ANZAHL_MITGLIEDER nicht überschritten wird.
    $kursteilnehmer = array_values(array_filter($daten['mitglieder'], fn($m) => ($m['_gruppe'] ?? '') === 'kursteilnehmer'));
    $dummies        = array_values(array_filter($daten['mitglieder'], fn($m) => ($m['_gruppe'] ?? '') !== 'kursteilnehmer'));

    $anzahl_dummies = max(0, SEED_ANZAHL_MITGLIEDER - count($kursteilnehmer));
    shuffle($dummies);
    $dummies = array_slice($dummies, 0, $anzahl_dummies);

    // Kursteilnehmer zuerst, dann Dummies
    $vorlagen = array_merge($kursteilnehmer, $dummies);

    $club_id_liste = array_values($club_ids);   // für zufällige Club-Zuweisung

    $stmt_mitglied = $pdo->prepare(
        'INSERT INTO mitglieder
            (club_id, vorname, nachname, email, passwort_hash,
             handicap, geschlecht, berechtigungen, spieltempo, eintrittsdatum)
         VALUES
            (:club_id, :vorname, :nachname, :email, :passwort_hash,
             :handicap, :geschlecht, :berechtigungen, :spieltempo, :eintrittsdatum)'
    );

    $mitglied_ids = [];
    // password_hash() wird nur einmal aufgerufen und für alle Mitglieder
    // wiederverwendet – bei Testdaten reicht ein Einheitspasswort,
    // und der bcrypt-Algorithmus ist bewusst langsam (Sicherheit).
    $hash         = password_hash(SEED_PASSWORT, PASSWORD_DEFAULT);

    foreach ($vorlagen as $i => $m) {
        // lcg_value() liefert einen Zufallswert zwischen 0.0 und 1.0 –
        // liegt er unter dem konfigurierten Anteil, wird das Mitglied als "neu" behandelt.
        $ist_neu = (lcg_value() < SEED_ANTEIL_NEUMITGLIEDER);
        $eintrittsdatum = $ist_neu
            ? _seed_zufalls_datum(-730, 0)      // bis zu 2 Jahre zurück
            : _seed_zufalls_datum(-3650, -731);  // älter als 2 Jahre

        try {
            // E-Mail: feste Adresse aus data.json übernehmen (Kursteilnehmer),
            // sonst automatisch aus Vor-/Nachname generieren (Dummies).
            $email = (isset($m['email']) && $m['email'] !== '')
                ? $m['email']
                : _seed_email($m['vorname'], $m['nachname'], $i + 1);

            // Berechtigungen: aus data.json übernehmen falls vorhanden,
            // sonst Standard 'join,post'. admin/seed nie automatisch setzen.
            $berechtigungen = $m['berechtigungen'] ?? 'join,post';

            // Club: numerische ID direkt aus data.json übernehmen (Kursteilnehmer),
            // oder zufällig aus den eingefügten Clubs wählen (Dummies).
            // Da das Schema bei jedem Seed neu aufgebaut wird, entspricht
            // die Position im JSON-Array immer der tatsächlichen DB-ID.
            $club_id = isset($m['club'])
                ? (int)$m['club']
                : $club_id_liste[array_rand($club_id_liste)];

            $stmt_mitglied->execute([
                ':club_id'        => $club_id,
                ':vorname'        => $m['vorname'],
                ':nachname'       => $m['nachname'],
                ':email'          => $email,
                ':passwort_hash'  => $hash,
                ':handicap'       => $m['handicap'],
                ':geschlecht'     => $m['geschlecht'] ?? null,
                ':berechtigungen' => $berechtigungen,
                ':spieltempo'     => $m['spieltempo'],
                ':eintrittsdatum' => $eintrittsdatum,
            ]);
            $mid = (int) $pdo->lastInsertId();
            $mitglied_ids[] = $mid;
            $log[] = ['status' => 'ok', 'meldung' =>
                "Mitglied: {$m['vorname']} {$m['nachname']} · {$email} · [{$berechtigungen}] · ID {$mid}"
            ];
        } catch (PDOException $e) {
            $log[] = ['status' => 'fehler', 'meldung' =>
                "Mitglied '{$m['vorname']} {$m['nachname']}' fehlgeschlagen: " . $e->getMessage()
            ];
        }
    }

    // kursteilnehmer_ids: IDs der eingetragenen Kursteilnehmer für garantierte Ankündigungen.
    // Wir merken uns Vorname+Nachname → ID während der Mitglieder-Schleife nicht,
    // deshalb laden wir sie jetzt direkt aus der DB.
    $kursteilnehmer_ids = [];
    try {
        $stmt_kt = $pdo->query(
            "SELECT id FROM mitglieder WHERE FIND_IN_SET('admin', berechtigungen) AND FIND_IN_SET('seed', berechtigungen)"
        );
        $kursteilnehmer_ids = array_column($stmt_kt->fetchAll(), 'id');
        $log[] = ['status' => 'ok', 'meldung' => count($kursteilnehmer_ids) . ' Kursteilnehmer-IDs geladen.'];
    } catch (PDOException $e) {
        $log[] = ['status' => 'fehler', 'meldung' => 'Kursteilnehmer-IDs: ' . $e->getMessage()];
    }

    // Hösel-Plätze für garantierte Ankündigungen ermitteln
    $hoesel_plaetze = [];
    try {
        $stmt_hp = $pdo->query(
            "SELECT p.id, p.loch_anzahl FROM plaetze p
             JOIN golfclubs g ON g.id = p.club_id
             WHERE g.name = 'Golfclub Hösel e.V.'"
        );
        foreach ($stmt_hp->fetchAll() as $row) {
            $hoesel_plaetze[] = ['id' => (int)$row['id'], 'loch_anzahl' => (int)$row['loch_anzahl']];
        }
        $log[] = ['status' => 'ok', 'meldung' => count($hoesel_plaetze) . ' Hösel-Plätze gefunden.'];
    } catch (PDOException $e) {
        $log[] = ['status' => 'fehler', 'meldung' => 'Hösel-Plätze: ' . $e->getMessage()];
    }

    // --- 6. Ankündigungen + Teilnahmen erzeugen --------------------------------
    if (empty($mitglied_ids) || empty($plaetze)) {
        $log[] = ['status' => 'fehler', 'meldung' => 'Keine Mitglieder oder Plätze vorhanden – Ankündigungen übersprungen.'];
        return $log;
    }

    $stmt_ank = $pdo->prepare(
        'INSERT INTO ankuendigungen
            (ersteller_id, platz_id, datum, startzeit, loch_anzahl, max_mitspieler, bemerkung, status)
         VALUES
            (:ersteller_id, :platz_id, :datum, :startzeit, :loch_anzahl, :max_mitspieler, :bemerkung, :status)'
    );
    // INSERT IGNORE: falls dieselbe (ankuendigung_id, mitglied_id)-Kombination
    // bereits existiert (UNIQUE-Constraint), wird der Eintrag stillschweigend
    // übersprungen statt einen Fehler zu werfen.
    $stmt_teil = $pdo->prepare(
        'INSERT IGNORE INTO teilnahmen (ankuendigung_id, mitglied_id, status)
         VALUES (:ankuendigung_id, :mitglied_id, :status)'
    );

    $bemerkungen = [
        'Locker und entspannt', 'Trainingsrunde', 'Zügiges Tempo erwünscht',
        'Anfänger willkommen', 'Turnierübung', null, null, null,  // null = keine Bemerkung
    ];
    $lochoptionen = [9, 18, 18, 18];  // 18 häufiger als 9

    for ($a = 0; $a < SEED_ANZAHL_ANKUENDIGUNGEN; $a++) {
        $ersteller_id  = $mitglied_ids[array_rand($mitglied_ids)];
        $platz         = $plaetze[array_rand($plaetze)];
        $platz_id      = $platz['id'];
        $max_mitspieler = rand(1, 3);
        $datum         = _seed_zufalls_datum(-SEED_TAGE_ZEITRAUM/4, SEED_TAGE_ZEITRAUM);
        // Nur Lochzahlen wählen, die der Platz auch anbietet (9-Loch-Platz → max. 9).
        // Fallback auf die tatsächliche Lochanzahl (z. B. 6-Loch-Platz).
        $gueltige_optionen = array_values(array_filter($lochoptionen, fn($l) => $l <= $platz['loch_anzahl']));
        if (empty($gueltige_optionen)) {
            $gueltige_optionen = [$platz['loch_anzahl']];
        }
        $loch_anzahl   = $gueltige_optionen[array_rand($gueltige_optionen)];
        $bemerkung     = $bemerkungen[array_rand($bemerkungen)];

        // Status: vergangene Ankündigungen meist archiviert
        $ist_vergangen = ($datum < date('Y-m-d'));
        $status = $ist_vergangen ? 'archiviert' : 'offen';

        try {
            $stmt_ank->execute([
                ':ersteller_id'   => $ersteller_id,
                ':platz_id'       => $platz_id,
                ':datum'          => $datum,
                ':startzeit'      => _seed_zufalls_startzeit(),
                ':loch_anzahl'    => $loch_anzahl,
                ':max_mitspieler' => $max_mitspieler,
                ':bemerkung'      => $bemerkung,
                ':status'         => $status,
            ]);
            $ank_id = (int) $pdo->lastInsertId();

            // Ersteller trägt sich automatisch als Teilnehmer ein
            $stmt_teil->execute([
                ':ankuendigung_id' => $ank_id,
                ':mitglied_id'     => $ersteller_id,
                ':status'          => 'angemeldet',
            ]);

            // Zufällig 0 bis max_mitspieler weitere Teilnehmer hinzufügen.
            // array_diff() entfernt den Ersteller aus der Kandidatenliste,
            // damit er sich nicht doppelt einträgt.
            $weitere = rand(0, $max_mitspieler);
            $kandidaten = array_diff($mitglied_ids, [$ersteller_id]);
            shuffle($kandidaten);
            $kandidaten = array_slice($kandidaten, 0, $weitere);

            foreach ($kandidaten as $mid) {
                $stmt_teil->execute([
                    ':ankuendigung_id' => $ank_id,
                    ':mitglied_id'     => $mid,
                    ':status'          => 'angemeldet',
                ]);
            }

            // Status auf 'voll' setzen wenn ausgebucht
            if (count($kandidaten) >= $max_mitspieler) {
                $pdo->prepare('UPDATE ankuendigungen SET status = :s WHERE id = :id')
                    ->execute([':s' => 'voll', ':id' => $ank_id]);
                $status = 'voll';
            }

            $log[] = ['status' => 'ok', 'meldung' =>
                "Ankündigung #{$ank_id}: {$datum}, {$loch_anzahl} Loch, "
                . "Status '{$status}', " . (count($kandidaten) + 1) . " Teilnehmer"
            ];

        } catch (PDOException $e) {
            $log[] = ['status' => 'fehler', 'meldung' => "Ankündigung #{$a} fehlgeschlagen: " . $e->getMessage()];
        }
    }

    // --- 7. Garantierte Ankündigungen für jeden Kursteilnehmer ------------------
    // Jeder Kursteilnehmer erhält mindestens einen Flight nach Kursende (13.06.2026+),
    // am Heimatclub Hösel, mit mindestens einem weiteren Kursteilnehmer als Mitspieler.
    if (!empty($kursteilnehmer_ids) && !empty($hoesel_plaetze)) {
        foreach ($kursteilnehmer_ids as $kt_id) {
            // Datum: 1–30 Tage nach Kursende
            $tage_nach_kurs = rand(1, 30);
            $datum = date('Y-m-d', strtotime('2026-06-12 +' . $tage_nach_kurs . ' days'));

            $platz     = $hoesel_plaetze[array_rand($hoesel_plaetze)];
            $loch_anzahl = 18;  // Hösel hat nur 18-Loch-Plätze

            try {
                $stmt_ank->execute([
                    ':ersteller_id'   => $kt_id,
                    ':platz_id'       => $platz['id'],
                    ':datum'          => $datum,
                    ':startzeit'      => _seed_zufalls_startzeit(),
                    ':loch_anzahl'    => $loch_anzahl,
                    ':max_mitspieler' => 3,
                    ':bemerkung'      => 'Nach dem Kurs – Kursteilnehmer-Flight',
                    ':status'         => 'offen',
                ]);
                $ank_id = (int) $pdo->lastInsertId();

                // Ersteller als Teilnehmer eintragen
                $stmt_teil->execute([
                    ':ankuendigung_id' => $ank_id,
                    ':mitglied_id'     => $kt_id,
                    ':status'          => 'angemeldet',
                ]);

                // Mindestens 1 weiterer zufälliger Kursteilnehmer (nicht der Ersteller)
                $weitere_kt = array_values(array_diff($kursteilnehmer_ids, [$kt_id]));
                shuffle($weitere_kt);
                $anzahl_weitere = rand(1, min(3, count($weitere_kt)));
                $weitere_kt = array_slice($weitere_kt, 0, $anzahl_weitere);

                foreach ($weitere_kt as $mid) {
                    $stmt_teil->execute([
                        ':ankuendigung_id' => $ank_id,
                        ':mitglied_id'     => $mid,
                        ':status'          => 'angemeldet',
                    ]);
                }

                $log[] = ['status' => 'ok', 'meldung' =>
                    "KT-Flight #{$ank_id}: {$datum}, Hösel, {$loch_anzahl} Loch, "
                    . (count($weitere_kt) + 1) . " Teilnehmer (Ersteller ID {$kt_id})"
                ];

            } catch (PDOException $e) {
                $log[] = ['status' => 'fehler', 'meldung' => "KT-Flight für ID {$kt_id} fehlgeschlagen: " . $e->getMessage()];
            }
        }
    } else {
        $log[] = ['status' => 'fehler', 'meldung' => 'KT-Flights übersprungen: keine Kursteilnehmer oder Hösel-Plätze.'];
    }

    $log[] = ['status' => 'ok', 'meldung' => '✓ Seed abgeschlossen.'];
    return $log;
}
