<?php
$filter_qs ??= '';
?>
<?php if (empty($angebote)): ?>
    <div class="alert alert-info">Keine Spielangebote für die gewählten Filter gefunden.</div>
<?php else: ?>
    <div class="row">
        <?php foreach ($angebote as $index => $a):
            $frei       = $a['max_mitspieler'] - ($a['anzahl_teilnehmer'] - 1);
            $detail_url = 'angebote.php?view=detail&from_view=karte&index=' . $index . ($filter_qs ? '&' . $filter_qs : '');
        ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm" style="cursor:pointer"
                     onclick="location.href='<?= htmlspecialchars($detail_url) ?>'">
                    <div class="card-header bg-primary text-white">
                        <strong><?= htmlspecialchars($a['platz']) ?></strong>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Datum:</strong> <?= formatDatum($a['datum']) ?></p>
                        <p class="mb-1"><strong>Uhrzeit:</strong> <?= htmlspecialchars(substr($a['startzeit'], 0, 5)) ?> Uhr</p>
                        <p class="mb-1"><strong>Löcher:</strong> <?= (int)$a['loch_anzahl'] ?></p>
                        <p class="mb-1"><strong>Ankündiger:</strong> <?= htmlspecialchars($a['vorname'] . ' ' . $a['nachname']) ?></p>
                        <p class="mb-1"><strong>HCP:</strong> <?= htmlspecialchars($a['handicap']) ?></p>
                        <p class="mb-1"><strong>Tempo:</strong> <?= htmlspecialchars($a['spieltempo']) ?></p>
                    </div>
                    <div class="card-footer">
                        <?php if ($frei <= 0): ?>
                            <span class="badge bg-danger">Voll</span>
                            <p class="text-danger small mt-1 mb-0">Dieser Flight ist leider voll.</p>
                        <?php elseif ($frei <= 3): ?>
                            <span class="badge bg-warning text-dark"><?= $frei ?> Platz/Plätze frei</span>
                        <?php else: ?>
                            <span class="badge bg-primary"><?= $frei ?> Plätze frei</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
