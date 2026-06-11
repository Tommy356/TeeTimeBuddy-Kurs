<?php
// Erwartet: $club (array oder null), $back_url (string), $is_new (bool), $redirect_qs (string)
$is_new      = $is_new      ?? false;
$redirect_qs = $redirect_qs ?? '';
$c           = $club        ?? [];
$logo_src    = !empty($c['logo_pfad'])
             ? BASE_URL . '/' . h($c['logo_pfad']) . '?t=' . time()
             : null;
?>

<div class="card mb-4 border-<?= $is_new ? 'success' : 'primary' ?>">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>
            <?= $is_new
                ? 'Neuen Club anlegen'
                : 'Club bearbeiten: ' . h($c['name'] ?? '') ?>
        </strong>
        <a href="<?= h($back_url) ?>" class="btn btn-sm btn-outline-secondary">← Zurück</a>
    </div>

    <div class="card-body">
        <div class="row g-4">

            <!-- ── Logo (nur bei bestehenden Clubs) ───────────────────────── -->
            <?php if (!$is_new): ?>
            <div class="col-md-3 text-center">
                <?php if ($logo_src): ?>
                    <img src="<?= $logo_src ?>"
                         alt="Logo"
                         class="img-thumbnail mb-2"
                         style="max-height:100px;object-fit:contain">
                <?php else: ?>
                    <div class="border rounded d-flex align-items-center justify-content-center mb-2"
                         style="height:100px;background:#f8f9fa;color:#adb5bd;font-size:2rem">⛳</div>
                <?php endif; ?>
                <form method="post"
                      action="<?= BASE_URL ?>/admin/clubs.php"
                      enctype="multipart/form-data">
                    <input type="hidden" name="aktion"      value="logo">
                    <input type="hidden" name="club_id"     value="<?= $c['id'] ?>">
                    <input type="hidden" name="redirect_qs" value="<?= h('id=' . $c['id'] . ($redirect_qs ? '&' . $redirect_qs : '')) ?>">
                    <input type="file" name="logo" accept="image/jpeg,image/png"
                           class="form-control form-control-sm mb-2">
                    <button type="submit" class="btn btn-sm btn-outline-secondary w-100">
                        Logo hochladen
                    </button>
                    <div class="form-text">JPG/PNG · max. 2 MB</div>
                </form>
            </div>
            <?php endif; ?>

            <!-- ── Stammdaten ─────────────────────────────────────────────── -->
            <div class="col-md-<?= $is_new ? '12' : '9' ?>">
                <form method="post" action="<?= BASE_URL ?>/admin/clubs.php">
                    <input type="hidden" name="aktion"
                           value="<?= $is_new ? 'neu' : 'stammdaten' ?>">
                    <?php if (!$is_new): ?>
                        <input type="hidden" name="club_id"     value="<?= $c['id'] ?>">
                    <?php endif; ?>
                    <input type="hidden" name="redirect_qs"
                           value="<?= h($redirect_qs) ?>">

                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label form-label-sm">Name *</label>
                            <input type="text" name="name"
                                   class="form-control form-control-sm"
                                   value="<?= h($c['name'] ?? '') ?>" required>
                        </div>
                        <div class="col-sm-8">
                            <label class="form-label form-label-sm">Straße *</label>
                            <input type="text" name="strasse"
                                   class="form-control form-control-sm"
                                   value="<?= h($c['strasse'] ?? '') ?>" required>
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label form-label-sm">PLZ *</label>
                            <input type="text" name="plz"
                                   class="form-control form-control-sm"
                                   value="<?= h($c['plz'] ?? '') ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label form-label-sm">Ort *</label>
                            <input type="text" name="ort"
                                   class="form-control form-control-sm"
                                   value="<?= h($c['ort'] ?? '') ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label form-label-sm">Website</label>
                            <input type="url" name="website"
                                   class="form-control form-control-sm"
                                   value="<?= h($c['website'] ?? '') ?>">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label form-label-sm">Telefon</label>
                            <input type="text" name="telefon"
                                   class="form-control form-control-sm"
                                   value="<?= h($c['telefon'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-sm btn-success">
                            <?= $is_new ? 'Club anlegen' : 'Speichern' ?>
                        </button>
                    </div>
                </form>
            </div>

        </div><!-- row -->
    </div><!-- card-body -->

    <!-- ── Löschen (nur bei bestehenden Clubs) ───────────────────────────── -->
    <?php if (!$is_new): ?>
    <div class="card-footer d-flex justify-content-end">
        <form method="post"
              action="<?= BASE_URL ?>/admin/clubs.php"
              onsubmit="return confirm('Club «<?= h(addslashes($c['name'] ?? '')) ?>» wirklich löschen?\nDiese Aktion kann nicht rückgängig gemacht werden.')">
            <input type="hidden" name="aktion"      value="loeschen">
            <input type="hidden" name="club_id"     value="<?= $c['id'] ?>">
            <input type="hidden" name="redirect_qs" value="<?= h($redirect_qs) ?>">
            <button type="submit" class="btn btn-sm btn-outline-danger">
                Club löschen
            </button>
        </form>
    </div>
    <?php endif; ?>

</div>
