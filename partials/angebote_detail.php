<?php
// Interface: $angebote[], $current_index, $filter_qs — von angebote.php bereitgestellt
$filter_qs     ??= '';
$current_index ??= 0;

if (empty($angebote)) {
    echo '<div class="alert alert-info">Keine Spielangebote vorhanden.</div>';
    return;
}

$total         = count($angebote);
$current_index = max(0, min((int)$current_index, $total - 1));
$a             = $angebote[$current_index];
$frei          = $a['max_mitspieler'] - ($a['anzahl_teilnehmer'] - 1);

$from_view = $_GET['from_view'] ?? 'karte';
$from_qs   = '&from_view=' . urlencode($from_view);

$prev_url = $current_index > 0
    ? 'angebote.php?view=detail&index=' . ($current_index - 1) . ($filter_qs ? '&' . $filter_qs : '') . $from_qs
    : null;
$next_url = $current_index < $total - 1
    ? 'angebote.php?view=detail&index=' . ($current_index + 1) . ($filter_qs ? '&' . $filter_qs : '') . $from_qs
    : null;

$back_url = $from_view === 'dashboard'
    ? 'index.php'
    : 'angebote.php?view=' . $from_view . ($filter_qs ? '&' . $filter_qs : '');
?>

<!-- Breadcrumb / Zurück-Link -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= htmlspecialchars($back_url) ?>" class="text-success">
                &larr; Zurück zur Übersicht
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            Angebot <?= $current_index + 1 ?> von <?= $total ?>
        </li>
    </ol>
</nav>

<!-- Navigations-Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <?php if ($prev_url): ?>
        <a href="<?= htmlspecialchars($prev_url) ?>" class="btn btn-outline-success">
            &lsaquo; Vorheriges
        </a>
    <?php else: ?>
        <span class="btn btn-outline-secondary disabled">&lsaquo; Vorheriges</span>
    <?php endif; ?>

    <span class="text-muted small">
        <?= $current_index + 1 ?> / <?= $total ?>
    </span>

    <?php if ($next_url): ?>
        <a href="<?= htmlspecialchars($next_url) ?>" class="btn btn-outline-success">
            Nächstes &rsaquo;
        </a>
    <?php else: ?>
        <span class="btn btn-outline-secondary disabled">Nächstes &rsaquo;</span>
    <?php endif; ?>
</div>

<!-- Detail-Karte -->
<div class="card shadow-sm">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><?= htmlspecialchars($a['platz']) ?></h5>
        <?php if ($frei <= 0): ?>
            <span class="badge bg-danger fs-6">Voll</span>
        <?php elseif ($frei === 1): ?>
            <span class="badge bg-warning text-dark fs-6">1 Platz frei</span>
        <?php else: ?>
            <span class="badge bg-light text-success fs-6"><?= $frei ?> Plätze frei</span>
        <?php endif; ?>
    </div>

    <div class="card-body">
        <div class="row g-4">

            <!-- Linke Spalte: Termin & Platz -->
            <div class="col-md-6">
                <h6 class="text-muted text-uppercase fw-bold mb-3">Termin</h6>
                <dl class="row mb-0">
                    <dt class="col-5">Datum</dt>
                    <dd class="col-7"><?= formatDatum($a['datum']) ?></dd>

                    <dt class="col-5">Uhrzeit</dt>
                    <dd class="col-7"><?= htmlspecialchars(substr($a['startzeit'], 0, 5)) ?> Uhr</dd>

                    <dt class="col-5">Löcher</dt>
                    <dd class="col-7"><?= (int)$a['loch_anzahl'] ?></dd>

                    <dt class="col-5">Club</dt>
                    <dd class="col-7"><?= htmlspecialchars($a['clubname']) ?></dd>

                    <dt class="col-5">Platz</dt>
                    <dd class="col-7"><?= htmlspecialchars($a['platzname']) ?></dd>

                    <dt class="col-5">Status</dt>
                    <dd class="col-7">
                        <?php
                        $status_map = [
                            'offen'      => ['success', 'Offen'],
                            'voll'       => ['danger',  'Voll'],
                            'archiviert' => ['secondary','Archiviert'],
                        ];
                        [$badge, $label] = $status_map[$a['status']] ?? ['secondary', $a['status']];
                        ?>
                        <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($label) ?></span>
                    </dd>
                </dl>
            </div>

            <!-- Rechte Spalte: Ankündiger & Spieler -->
            <div class="col-md-6">
                <h6 class="text-muted text-uppercase fw-bold mb-3">Ankündiger</h6>
                <dl class="row mb-0">
                    <dt class="col-5">Name</dt>
                    <dd class="col-7"><?= htmlspecialchars($a['vorname'] . ' ' . $a['nachname']) ?></dd>

                    <dt class="col-5">Handicap</dt>
                    <dd class="col-7"><?= htmlspecialchars($a['handicap']) ?></dd>

                    <dt class="col-5">Spieltempo</dt>
                    <dd class="col-7"><?= htmlspecialchars($a['spieltempo']) ?></dd>

                    <dt class="col-5">Max. Mitspieler</dt>
                    <dd class="col-7"><?= (int)$a['max_mitspieler'] ?></dd>

                    <dt class="col-5">Angemeldet</dt>
                    <dd class="col-7"><?= (int)$a['anzahl_teilnehmer'] ?></dd>

                    <dt class="col-5">Freie Plätze</dt>
                    <dd class="col-7">
                        <?php if ($frei <= 0): ?>
                            <span class="text-danger fw-bold">0 (voll)</span>
                        <?php elseif ($frei <= 3): ?>
                            <span class="text-warning fw-bold"><?= $frei ?></span>
                        <?php else: ?>
                            <span class="text-success fw-bold"><?= $frei ?></span>
                        <?php endif; ?>
                    </dd>
                </dl>
            </div>

        </div>

        <!-- Bemerkung -->
        <?php if (!empty($a['bemerkung'])): ?>
            <hr>
            <h6 class="text-muted text-uppercase fw-bold">Bemerkung</h6>
            <!-- SAFE: nl2br + htmlspecialchars zum Schutz vor XSS-Angriffen 
            <p class="mb-0"><?= nl2br(htmlspecialchars($a['bemerkung'])) ?></p>
            -->
            <!-- UNSAFE: Ohne htmlspecialchars könnte bösartiger HTML-/JS-Code in der Bemerkung ausgeführt werden -->
            <p class="mb-0"><?= nl2br($a['bemerkung']) ?></p>
        <?php endif; ?>

        <!-- Mitspieler-Liste -->
        <?php
        $stmt_tn = $pdo->prepare(
            'SELECT m.vorname, m.nachname, m.handicap, m.spieltempo, m.profilbild_pfad'
            . ' FROM teilnahmen t'
            . ' JOIN mitglieder m ON t.mitglied_id = m.id'
            . " WHERE t.ankuendigung_id = :id AND t.status = 'angemeldet'"
            . ' ORDER BY t.angemeldet_am ASC'
        );
        $stmt_tn->execute([':id' => $a['id']]);
        $teilnehmer = $stmt_tn->fetchAll();
        ?>
        <hr>
        <h6 class="text-muted text-uppercase fw-bold mb-3">
            Mitspieler (<?= count($teilnehmer) ?>)
        </h6>
        <?php if (empty($teilnehmer)): ?>
            <p class="text-muted small">Noch niemand angemeldet.</p>
        <?php else: ?>
            <div class="d-flex flex-wrap gap-3">
                <?php foreach ($teilnehmer as $tn):
                    $bild = $tn['profilbild_pfad'] ?? 'uploads/profile_pics/default.png';
                ?>
                    <div class="d-flex align-items-center gap-2">
                        <img src="<?= htmlspecialchars($bild) ?>"
                             alt=""
                             class="rounded-circle"
                             style="width:36px;height:36px;object-fit:cover">
                        <div class="lh-sm">
                            <div class="fw-semibold small"><?= htmlspecialchars($tn['vorname'] . ' ' . $tn['nachname']) ?></div>
                            <div class="text-muted" style="font-size:.75rem">
                                HCP <?= htmlspecialchars($tn['handicap']) ?> · <?= htmlspecialchars($tn['spieltempo']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Card Footer: Aktionen -->
    <div class="card-footer d-flex justify-content-between align-items-center">
        <a href="<?= htmlspecialchars($back_url) ?>" class="btn btn-outline-secondary btn-sm">
            &larr; Zur Übersicht
        </a>
        <div class="d-flex gap-2 align-items-center">
            <?php if ($_SESSION['mitglied_id'] == $a['ersteller_id']): ?>
                <!-- Ersteller: kann seine Ankündigung stornieren -->
                <form method="post" action="<?= BASE_URL ?>/stornierung.php"
                      onsubmit="return confirm('Ankündigung wirklich stornieren?')">
                    <input type="hidden" name="ankuendigung_id" value="<?= (int)$a['id'] ?>">
                    <input type="hidden" name="herkunft"
                           value="<?= htmlspecialchars($back_url) ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Stornieren</button>
                </form>
            <?php elseif ($a['ist_angemeldet'] > 0): ?>
                <!-- Bereits angemeldet: Badge + Zurückziehen -->
                <span class="badge bg-success fs-6">&#10003; Du bist angemeldet</span>
                <form method="post" action="<?= BASE_URL ?>/zurueckziehen.php">
                    <input type="hidden" name="ankuendigung_id" value="<?= (int)$a['id'] ?>">
                    <input type="hidden" name="herkunft"
                           value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
                    <button type="submit" class="btn btn-warning btn-sm">Zurückziehen</button>
                </form>
            <?php elseif ($a['status'] === 'offen' && $frei > 0): ?>
                <!-- Anmelde-Formular: echtes POST an teilnahme.php -->
                <form method="post" action="<?= BASE_URL ?>/teilnahme.php">
                    <input type="hidden" name="ankuendigung_id" value="<?= (int)$a['id'] ?>">
                    <input type="hidden" name="herkunft"
                           value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
                    <button type="submit" class="btn btn-success btn-sm">
                        &#10003; Ich spiele mit
                    </button>
                </form>
            <?php else: ?>
                <button class="btn btn-secondary btn-sm" disabled>Voll belegt</button>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Keyboard-Navigation -->
<script>
document.addEventListener('keydown', function(e) {
    if (e.target.tagName === 'INPUT' || e.target.tagName === 'SELECT') return;
    <?php if ($prev_url): ?>
    if (e.key === 'ArrowLeft') location.href = '<?= addslashes(htmlspecialchars($prev_url)) ?>';
    <?php endif; ?>
    <?php if ($next_url): ?>
    if (e.key === 'ArrowRight') location.href = '<?= addslashes(htmlspecialchars($next_url)) ?>';
    <?php endif; ?>
    if (e.key === 'Escape') location.href = '<?= addslashes(htmlspecialchars($back_url)) ?>';
});
</script>
