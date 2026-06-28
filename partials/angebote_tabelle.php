<?php
// Interface: $angebote[] und $filter_qs — werden von angebote.php bereitgestellt.
$filter_qs ??= '';
?>
<?php if (empty($angebote)): ?>
    <div class="alert alert-info">Keine Spielangebote für die gewählten Filter gefunden.</div>
<?php else: ?>
    <p class="text-muted small"><?= count($angebote) ?> Angebote gefunden</p>
    <table class="table table-striped table-hover align-middle">
        <thead class="table-success">
            <tr>
                <th>Datum</th>
                <th>Uhrzeit</th>
                <th>Platz</th>
                <th>Löcher</th>
                <th>Freie Plätze</th>
                <th>HCP</th>
                <th>Tempo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($angebote as $index => $a):
                $frei       = $a['max_mitspieler'] - ($a['anzahl_teilnehmer'] - 1);
                $detail_url = 'angebote.php?view=detail&from_view=tabelle&index=' . $index . ($filter_qs ? '&' . $filter_qs : '');
            ?>
                <tr style="cursor:pointer" onclick="location.href='<?= htmlspecialchars($detail_url) ?>'">
                    <td><?= formatDatum($a['datum']) ?></td>
                    <td><?= htmlspecialchars(substr($a['startzeit'], 0, 5)) ?> Uhr</td>
                    <td><?= htmlspecialchars($a['platz']) ?></td>
                    <td><?= (int)$a['loch_anzahl'] ?></td>
                    <td>
                        <?php if ($frei <= 0): ?>
                            <span class="badge bg-danger">Voll</span>
                        <?php elseif ($frei === 1): ?>
                            <span class="badge bg-warning text-dark">1 Platz frei</span>
                        <?php else: ?>
                            <span class="badge bg-primary"><?= $frei ?> Plätze frei</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($a['handicap']) ?></td>
                    <td><?= htmlspecialchars($a['spieltempo']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
