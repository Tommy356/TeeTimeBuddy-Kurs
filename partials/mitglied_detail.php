<?php
// Erwartet: $md (Mitglied-Array mit club_name), $back_url (Zurück-Link)
$tempos = ['entspannt' => 'Entspannt', 'normal' => 'Normal', 'zuegig' => 'Zügig'];
$bild   = !empty($md['profilbild_pfad'])
        ? BASE_URL . '/' . $md['profilbild_pfad']
        : BASE_URL . '/uploads/profile_pics/default.png';
?>

<div class="card mb-4 border-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Mitglied #<?= $md['id'] ?></strong>
        <a href="<?= h($back_url) ?>" class="btn btn-sm btn-outline-secondary">← Zurück</a>
    </div>
    <div class="card-body">
        <div class="d-flex align-items-center gap-4 mb-4">
            <img src="<?= h($bild) ?>?t=<?= time() ?>"
                 alt="Profilbild"
                 class="rounded-circle border"
                 style="width:72px;height:72px;object-fit:cover">
            <div>
                <h2 class="h4 mb-0"><?= h($md['vorname'] . ' ' . $md['nachname']) ?></h2>
                <p class="text-muted mb-0"><?= h($md['email']) ?></p>
            </div>
        </div>

        <dl class="row mb-0">
            <dt class="col-sm-3">Club</dt>
            <dd class="col-sm-9"><?= h($md['club_name']) ?></dd>

            <dt class="col-sm-3">Handicap</dt>
            <dd class="col-sm-9"><?= h((string)$md['handicap']) ?></dd>

            <dt class="col-sm-3">Spieltempo</dt>
            <dd class="col-sm-9"><?= h($tempos[$md['spieltempo']] ?? $md['spieltempo']) ?></dd>

            <dt class="col-sm-3">Berechtigung</dt>
            <dd class="col-sm-9"><code><?= h($md['berechtigungen']) ?></code></dd>

            <?php if (!empty($md['bemerkung'])): ?>
            <dt class="col-sm-3">Bemerkung</dt>
            <dd class="col-sm-9"><?= h($md['bemerkung']) ?></dd>
            <?php endif; ?>

            <dt class="col-sm-3">Registriert am</dt>
            <dd class="col-sm-9"><?= formatDatum(substr($md['erstellt_am'], 0, 10)) ?></dd>
        </dl>
    </div>
    <div class="card-footer text-end">
        <a href="<?= BASE_URL ?>/admin/mitglieder.php"
           class="btn btn-sm btn-outline-primary">
            Berechtigung ändern →
        </a>
    </div>
</div>
