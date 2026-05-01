<?php
// =============================================================
//  TeeTimeBuddy – Startseite / Spielliste
//  Datei   : index.php
//  Zweck   : Zeigt alle offenen Ankündigungen als Kartenliste.
//            Eingeloggte Mitglieder können sich direkt anmelden.
//            Nicht eingeloggte sehen die Liste, aber keinen Button.
//
//  Lernziele (Kursplan):
//    Tag 1  – PHP in HTML einbetten, echo, Grundstruktur
//    Tag 2  – Arrays, foreach, Bedingungen
//    Tag 3  – Hilfsfunktionen aus functions.php verwenden
//    Tag 5  – Session auslesen (wer ist eingeloggt?)
//    Tag 6  – SELECT-Abfrage mit PDO
//    Tag 7  – JOIN, COUNT(), freie Plätze berechnen
// =============================================================

session_start();

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// -------------------------------------------------------------
//  Filter aus GET-Parametern auslesen (Tag 2 / Tag 4)
//  Werte werden bereinigt, um unerwartete Eingaben abzufangen.
// -------------------------------------------------------------
$filterDatum = get('datum');           // YYYY-MM-DD oder leer
$filterPlatz = get('platz');           // 'nord' | 'sued' | 'kurzplatz' | leer
$filterLoch  = get('loch');            // '9' | '18' | leer

// -------------------------------------------------------------
//  Datenbankabfrage: offene Ankündigungen laden (Tag 6 / Tag 7)
//
//  Warum LEFT JOIN für teilnahmen?
//  → Ankündigungen ohne Teilnehmer würden bei INNER JOIN
//    nicht erscheinen. LEFT JOIN gibt immer alle Ankündigungen
//    zurück; COUNT() liefert dann 0, wenn niemand teilnimmt.
//
//  HAVING statt WHERE für COUNT():
//  → WHERE filtert vor der Aggregation, HAVING danach.
//    Wir brauchen HAVING, weil wir auf das Ergebnis von
//    COUNT() filtern wollen (freie_plaetze > 0 wäre möglich).
// -------------------------------------------------------------
// Seite nur für eingeloggte Mitglieder
nurEingeloggt();

// -------------------------------------------------------------
//  Hilfsvariable: Ist der aktuelle Nutzer eingeloggt?
//  Muss VOR der SQL-Abfrage stehen, da $meineMitgliedId
//  als Parameter :mein_id in der Abfrage gebraucht wird.
// -------------------------------------------------------------
$eingeloggt      = istEingeloggt();
$meineMitgliedId = eingeloggteMitgliedId();

$sql = "
    SELECT
        a.id,
        a.ersteller_id,
        a.datum,
        a.startzeit,
        a.platz,
        a.loch_anzahl,
        a.max_mitspieler,
        a.bemerkung,
        a.status,
        m.vorname,
        m.nachname,
        m.handicap,
        m.spieltempo,
        m.eintrittsdatum,
        m.profilbild_pfad,
        COUNT(t.id) AS angemeldete,
        MAX(CASE WHEN t.mitglied_id = :mein_id THEN 1 ELSE 0 END) AS ich_angemeldet
    FROM   ankuendigungen a
    JOIN   mitglieder     m ON m.id = a.ersteller_id
    LEFT   JOIN teilnahmen t
           ON  t.ankuendigung_id = a.id
           AND t.status = 'angemeldet'
    WHERE  a.status IN ('offen', 'voll')
      AND  a.datum >= CURDATE()
";

// Dynamische Filter anhängen (nur wenn angegeben)
$params = [':mein_id' => $meineMitgliedId ?? 0];

if ($filterDatum !== '') {
    $sql    .= " AND a.datum = :datum";
    $params[':datum'] = $filterDatum;
}

if (in_array($filterPlatz, ['nord', 'sued', 'kurzplatz'], true)) {
    $sql    .= " AND a.platz = :platz";
    $params[':platz'] = $filterPlatz;
}

if (in_array($filterLoch, ['9', '18'], true)) {
    $sql    .= " AND a.loch_anzahl = :loch";
    $params[':loch'] = (int) $filterLoch;
}

$sql .= "
    GROUP  BY a.id
    ORDER  BY a.datum ASC, a.startzeit ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ankuendigungen = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy – Mitspieler finden</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- ============================================================
     HEADER & NAVIGATION
     ============================================================ -->
<?php $aktiveSeite = 'spielliste';
require_once __DIR__ . '/includes/header.php'; ?>

<!-- ============================================================
     HAUPTINHALT
     ============================================================ -->
<main class="container">

    <h1 class="seiten-titel">Offene Spielrunden</h1>

    <!-- ----------------------------------------------------------
         FLASH-MELDUNG (z.B. nach Teilnahme-Anmeldung)
         Wird über $_SESSION['meldung'] gesetzt und einmalig
         angezeigt – danach aus der Session gelöscht.
    ---------------------------------------------------------- -->
    <?php if (!empty($_SESSION['meldung'])): ?>
        <div class="meldung meldung-<?= h($_SESSION['meldung']['typ']) ?>">
            <?= h($_SESSION['meldung']['text']) ?>
        </div>
        <?php unset($_SESSION['meldung']); ?>
    <?php endif; ?>

    <!-- ----------------------------------------------------------
         FILTER-LEISTE
         GET-Formular: Filterwerte bleiben in der URL sichtbar →
         Seite kann direkt verlinkt oder als Lesezeichen gespeichert
         werden. Guter Kontrast zu POST (Tag 4).
    ---------------------------------------------------------- -->
    <form method="get" action="index.php" class="filter-leiste">

        <!-- Zeile 1: Labels -->
        <div class="filter-leiste-labels">
            <label for="datum" style="width:160px; min-width:160px; max-width:160px; display:block;">Datum</label>
            <label for="platz" style="width:160px; min-width:160px; max-width:160px; display:block;">Platz</label>
            <label for="loch"  style="width:160px; min-width:160px; max-width:160px; display:block;">Loch</label>
        </div>

        <!-- Zeile 2: Inputs + Button -->
        <div class="filter-leiste-inputs">
            <input
                type="date"
                id="datum"
                name="datum"
                value="<?= h($filterDatum) ?>"
                min="<?= date('Y-m-d') ?>"
                style="width:160px; min-width:160px; max-width:160px; height:2.4rem; box-sizing:border-box;"
            >
            <select id="platz" name="platz"
                style="width:160px; min-width:160px; max-width:160px; height:2.4rem; box-sizing:border-box;">
                <option value="">Alle Plätze</option>
                <option value="nord"      <?= $filterPlatz === 'nord'      ? 'selected' : '' ?>>Platz Nord</option>
                <option value="sued"      <?= $filterPlatz === 'sued'      ? 'selected' : '' ?>>Platz Süd</option>
                <option value="kurzplatz" <?= $filterPlatz === 'kurzplatz' ? 'selected' : '' ?>>Kurzplatz</option>
            </select>
            <select id="loch" name="loch"
                style="width:160px; min-width:160px; max-width:160px; height:2.4rem; box-sizing:border-box;">
                <option value="">9 & 18</option>
                <option value="9"  <?= $filterLoch === '9'  ? 'selected' : '' ?>>9 Loch</option>
                <option value="18" <?= $filterLoch === '18' ? 'selected' : '' ?>>18 Loch</option>
            </select>
            <button type="submit" class="btn btn-sekundaer"
                style="height:2.4rem; box-sizing:border-box; display:flex; align-items:center;">
                Filtern
            </button>
            <?php if ($filterDatum || $filterPlatz || $filterLoch): ?>
                <a href="index.php" class="btn btn-sekundaer btn-klein"
                   style="height:2.4rem; box-sizing:border-box; display:flex; align-items:center;">
                   × Filter zurücksetzen
                </a>
            <?php endif; ?>
        </div>

    </form>

    <!-- ----------------------------------------------------------
         ANKÜNDIGUNGSLISTE
    ---------------------------------------------------------- -->
    <?php if (empty($ankuendigungen)): ?>

        <div class="leer-zustand">
            <div class="leer-icon">🏌️</div>
            <p>Aktuell sind keine offenen Spielrunden eingetragen.</p>
            <?php if ($eingeloggt): ?>
                <a href="ankuendigung_erstellen.php" class="btn btn-primaer">
                    Erste Runde ankündigen
                </a>
            <?php endif; ?>
        </div>

    <?php else: ?>

        <?php foreach ($ankuendigungen as $a):
            // Hilfswerte berechnen
            $freie    = countFreiePlaetze((int) $a['max_mitspieler'], (int) $a['angemeldete']);
            $istVoll  = $freie === 0;
            $istMeins       = $meineMitgliedId !== null
                              && (int) $a['ersteller_id'] === $meineMitgliedId;
            $ichAngemeldet  = (int) $a['ich_angemeldet'] === 1;

            // CSS-Klasse für Freie-Plätze-Anzeige
            $platzKlasse = match(true) {
                $freie === 0 => 'voll',
                $freie === 1 => 'knapp',
                default      => 'frei',
            };

            // -------------------------------------------------
            //  Mitspieler laden (zweite Abfrage pro Ankündigung)
            //  Bewusst einfach gehalten (N+1) – guter Diskussions-
            //  punkt für Tag 7: Optimierung mit GROUP_CONCAT.
            // -------------------------------------------------
            $stmtM = $pdo->prepare("
                SELECT m.vorname, m.nachname, m.handicap, m.eintrittsdatum, m.profilbild_pfad
                FROM   teilnahmen t
                JOIN   mitglieder m ON m.id = t.mitglied_id
                WHERE  t.ankuendigung_id = :id
                AND    t.status = 'angemeldet'
                ORDER  BY t.angemeldet_am ASC
            ");
            $stmtM->execute([':id' => (int) $a['id']]);
            $mitspieler = $stmtM->fetchAll();

            // Eindeutige ID für JS-Toggle
            $detailId = 'detail-' . (int) $a['id'];
        ?>

        <article class="card">

            <!-- BASISINFO: immer sichtbar -->
            <div class="card-header">
                <div>
                    <div class="card-titel">
                        <?= formatDatum($a['datum']) ?> &middot;
                        <?= formatZeit($a['startzeit']) ?>
                    </div>
                    <div class="card-meta">
                        <?= formatPlatz($a['platz']) ?> &middot;
                        <?= h($a['loch_anzahl']) ?> Loch &middot;
                        <?= (int) $a['angemeldete'] ?>/<?= (int) $a['max_mitspieler'] ?> Mitspieler
                    </div>
                </div>

                <div class="d-flex gap-s align-center" style="flex-shrink:0; margin-left:1rem;">
                    <?php if ($a['status'] === 'voll'): ?>
                        <span class="badge badge-voll">Flight voll</span>
                    <?php else: ?>
                        <span class="freie-plaetze <?= $platzKlasse ?>">
                            <?= $freie ?> Platz<?= $freie !== 1 ? 'e' : '' ?> frei
                        </span>
                    <?php endif; ?>

                    <button
                        class="btn btn-sekundaer btn-klein toggle-btn"
                        data-target="<?= $detailId ?>"
                        aria-expanded="false"
                    >Details ▼</button>
                </div>
            </div>

            <!-- DETAILBEREICH: standardmäßig ausgeblendet -->
            <div id="<?= $detailId ?>" hidden>
                <div style="border-top:1px solid var(--farbe-rahmen); margin-top:var(--abstand-s); padding-top:var(--abstand-s);">

                    <!-- Ersteller -->
                    <div class="text-klein text-leise" style="margin-bottom:.4rem;">Ankündiger</div>
                    <div class="d-flex gap-s align-center" style="margin-bottom:var(--abstand-s);">
                    <?= profilbildHtml($a['profilbild_pfad'], $a['vorname'], $a['nachname'], 38) ?>
                        <div>
                            <div class="text-fett">
                                <?= h($a['vorname']) ?> <?= h($a['nachname']) ?>
                                <?php if (istNeumiglied($a['eintrittsdatum'])): ?>
                                    <span class="badge badge-neu" style="margin-left:.3rem;">Neumitglied</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-klein text-leise">
                                HCP <?= formatHandicap((float) $a['handicap']) ?> &middot;
                                <?= formatSpieltempo($a['spieltempo']) ?>
                            </div>
                        </div>
                    </div>

                    <!-- Bemerkung -->
                    <?php if (!empty($a['bemerkung'])): ?>
                        <p class="text-klein text-leise" style="margin-bottom:var(--abstand-s);">
                            „<?= h($a['bemerkung']) ?>"
                        </p>
                    <?php endif; ?>

                    <!-- Mitspieler -->
                    <div class="text-klein text-leise" style="margin-bottom:.4rem;">Angemeldete Mitspieler</div>
                    <?php if (!empty($mitspieler)): ?>
                        <?php foreach ($mitspieler as $ms): ?>
                            <div class="d-flex gap-s align-center" style="margin-bottom:.4rem;">
                                <?= profilbildHtml($ms['profilbild_pfad'], $ms['vorname'], $ms['nachname'], 30) ?>
                                <div class="text-klein">
                                    <?= h($ms['vorname']) ?> <?= h($ms['nachname']) ?>
                                    <?php if (istNeumiglied($ms['eintrittsdatum'])): ?>
                                        <span class="badge badge-neu" style="margin-left:.3rem;">Neumitglied</span>
                                    <?php endif; ?>
                                    <span class="text-leise">&middot; HCP <?= formatHandicap((float) $ms['handicap']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-klein text-leise" style="margin-bottom:var(--abstand-s);">
                            Noch keine Mitspieler angemeldet.
                        </p>
                    <?php endif; ?>

                    <!-- Teilnahme-Button -->
                    <div style="margin-top:var(--abstand-m);">
                        <?php if ($istMeins): ?>
                            <form method="post" action="zurueckziehen.php"
                                  onsubmit="return confirm('Spielrunde wirklich zurückziehen? Das kann nicht rückgängig gemacht werden.');">
                                <input type="hidden" name="ankuendigung_id" value="<?= (int) $a['id'] ?>">
                                <button type="submit" class="btn btn-gefahr btn-klein">
                                    Ankündigung zurückziehen
                                </button>
                            </form>
                        <?php elseif ($ichAngemeldet): ?>
                            <form method="post" action="stornierung.php">
                                <input type="hidden" name="ankuendigung_id" value="<?= (int) $a['id'] ?>">
                                <button type="submit" class="btn btn-gefahr btn-klein">
                                    Anmeldung stornieren
                                </button>
                            </form>
                        <?php elseif ($eingeloggt && !$istVoll): ?>
                            <form method="post" action="teilnahme.php">
                                <input type="hidden" name="ankuendigung_id" value="<?= (int) $a['id'] ?>">
                                <button type="submit" class="btn btn-primaer btn-klein">
                                    Ich spiele mit ⛳
                                </button>
                            </form>
                        <?php elseif ($eingeloggt && $istVoll): ?>
                            <button class="btn btn-primaer btn-klein" disabled>Flight voll</button>
                        <?php endif; ?>
                    </div>

                </div>
            </div>

        </article>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer class="site-footer">
    TeeTimeBuddy &middot; <?= date('Y') ?> &middot; Golfclub Hösel e.V.
</footer>

<script>
// Details-Toggle: Button klappt den Detailbereich auf/zu
// Läuft ohne Framework – gutes Beispiel für einfaches DOM-JS
document.querySelectorAll('.toggle-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var ziel    = document.getElementById(btn.dataset.target);
        var offen   = !ziel.hidden;
        ziel.hidden = offen;
        btn.textContent      = offen ? 'Details ▼' : 'Details ▲';
        btn.setAttribute('aria-expanded', String(!offen));
    });
});
</script>

</body>
</html>