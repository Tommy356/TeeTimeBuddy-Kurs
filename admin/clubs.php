<?php
require_once '../init.php';
nurMitBerechtigung('admin');

// ── POST-Verarbeitung ─────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aktion   = $_POST['aktion']   ?? '';
    $club_id  = (int)($_POST['club_id'] ?? 0);

    if (!$club_id) {
        $_SESSION['meldung']     = 'Ungültige Club-ID.';
        $_SESSION['meldung_typ'] = 'danger';
        header('Location: ' . BASE_URL . '/admin/clubs.php');
        exit;
    }

    // ── Stammdaten speichern ──────────────────────────────────────────────────
    if ($aktion === 'stammdaten') {
        $name    = trim($_POST['name']    ?? '');
        $strasse = trim($_POST['strasse'] ?? '');
        $plz     = trim($_POST['plz']     ?? '');
        $ort     = trim($_POST['ort']     ?? '');
        $website = trim($_POST['website'] ?? '');
        $telefon = trim($_POST['telefon'] ?? '');

        $fehler = [];
        if (empty($name))    $fehler[] = 'Name';
        if (empty($strasse)) $fehler[] = 'Straße';
        if (empty($plz))     $fehler[] = 'PLZ';
        if (empty($ort))     $fehler[] = 'Ort';

        if (!empty($fehler)) {
            $_SESSION['meldung']     = 'Pflichtfelder fehlen: ' . implode(', ', $fehler) . '.';
            $_SESSION['meldung_typ'] = 'danger';
            header('Location: ' . BASE_URL . '/admin/clubs.php#club-' . $club_id);
            exit;
        }

        $stmt = $pdo->prepare(
            'UPDATE golfclubs
                SET name = :n, strasse = :s, plz = :plz, ort = :o,
                    website = :w, telefon = :t
              WHERE id = :id'
        );
        $stmt->execute([
            ':n'   => $name,
            ':s'   => $strasse,
            ':plz' => $plz,
            ':o'   => $ort,
            ':w'   => $website ?: null,
            ':t'   => $telefon ?: null,
            ':id'  => $club_id,
        ]);
        $_SESSION['meldung']     = h($name) . ' gespeichert.';
        $_SESSION['meldung_typ'] = 'success';
        header('Location: ' . BASE_URL . '/admin/clubs.php#club-' . $club_id);
        exit;
    }

    // ── Logo hochladen ────────────────────────────────────────────────────────
    if ($aktion === 'logo') {
        $upload = $_FILES['logo'] ?? null;

        if (!$upload || $upload['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['meldung']     = 'Kein Bild hochgeladen oder Upload-Fehler.';
            $_SESSION['meldung_typ'] = 'danger';
            header('Location: ' . BASE_URL . '/admin/clubs.php#club-' . $club_id);
            exit;
        }

        if ($upload['size'] > 2097152) {
            $_SESSION['meldung']     = 'Bild zu groß (max. 2 MB).';
            $_SESSION['meldung_typ'] = 'danger';
            header('Location: ' . BASE_URL . '/admin/clubs.php#club-' . $club_id);
            exit;
        }

        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mime     = $finfo->file($upload['tmp_name']);
        $erlaubte = ['image/jpeg', 'image/png'];

        if (!in_array($mime, $erlaubte, true)) {
            $_SESSION['meldung']     = 'Nur JPG und PNG sind erlaubt.';
            $_SESSION['meldung_typ'] = 'danger';
            header('Location: ' . BASE_URL . '/admin/clubs.php#club-' . $club_id);
            exit;
        }

        $zieldir = __DIR__ . '/../uploads/club_logos/';
        $datei   = 'club_' . $club_id . '.jpg';
        $ziel    = $zieldir . $datei;

        if (!move_uploaded_file($upload['tmp_name'], $ziel)) {
            $_SESSION['meldung']     = 'Speichern fehlgeschlagen.';
            $_SESSION['meldung_typ'] = 'danger';
            header('Location: ' . BASE_URL . '/admin/clubs.php#club-' . $club_id);
            exit;
        }

        $pfad = 'uploads/club_logos/' . $datei;
        $stmt = $pdo->prepare(
            'UPDATE golfclubs SET logo_pfad = :pfad WHERE id = :id'
        );
        $stmt->execute([':pfad' => $pfad, ':id' => $club_id]);
        $_SESSION['meldung']     = 'Logo hochgeladen.';
        $_SESSION['meldung_typ'] = 'success';
        header('Location: ' . BASE_URL . '/admin/clubs.php#club-' . $club_id);
        exit;
    }
}

// ── Clubs laden ───────────────────────────────────────────────────────────────
$clubs = $pdo->query(
    'SELECT g.id, g.name, g.strasse, g.plz, g.ort, g.website, g.telefon, g.logo_pfad,
            COUNT(p.id) AS anzahl_plaetze
       FROM golfclubs g
       LEFT JOIN plaetze p ON p.club_id = g.id
      GROUP BY g.id
      ORDER BY g.name ASC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clubs – TeeTimeBuddy Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php require_once 'partials/navbar.php'; ?>

<div class="container mt-4">

    <?php require_once '../partials/flash.php'; ?>

    <h1 class="h3 mb-4">Clubs (<?= count($clubs) ?>)</h1>

    <?php foreach ($clubs as $c): ?>
    <div class="card mb-4" id="club-<?= $c['id'] ?>">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong><?= h($c['name']) ?></strong>
            <span class="text-muted small"><?= (int)$c['anzahl_plaetze'] ?> Platz/Plätze</span>
        </div>
        <div class="card-body">
            <div class="row g-4">

                <!-- Logo-Spalte -->
                <div class="col-md-3 text-center">
                    <?php if (!empty($c['logo_pfad'])): ?>
                        <img src="<?= BASE_URL . '/' . h($c['logo_pfad']) ?>?t=<?= time() ?>"
                             alt="Logo <?= h($c['name']) ?>"
                             class="img-thumbnail mb-2"
                             style="max-height:100px;object-fit:contain">
                    <?php else: ?>
                        <div class="border rounded d-flex align-items-center justify-content-center mb-2"
                             style="height:100px;background:#f8f9fa;color:#adb5bd;font-size:2rem">
                            ⛳
                        </div>
                    <?php endif; ?>
                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="aktion"   value="logo">
                        <input type="hidden" name="club_id"  value="<?= $c['id'] ?>">
                        <input type="file"   name="logo" accept="image/jpeg,image/png"
                               class="form-control form-control-sm mb-2">
                        <button type="submit" class="btn btn-sm btn-outline-secondary w-100">
                            Logo hochladen
                        </button>
                    </form>
                </div>

                <!-- Stammdaten-Formular -->
                <div class="col-md-9">
                    <form method="post">
                        <input type="hidden" name="aktion"  value="stammdaten">
                        <input type="hidden" name="club_id" value="<?= $c['id'] ?>">

                        <div class="row g-2">
                            <div class="col-sm-12">
                                <label class="form-label form-label-sm">Name *</label>
                                <input type="text" name="name"
                                       class="form-control form-control-sm"
                                       value="<?= h($c['name']) ?>" required>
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
                                Speichern
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <?php endforeach; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
