<?php
require_once '../init.php';
nurMitBerechtigung('admin');

$cnt_mitglieder = (int)$pdo->query('SELECT COUNT(*) FROM mitglieder')->fetchColumn();
$cnt_offen      = (int)$pdo->query("SELECT COUNT(*) FROM ankuendigungen WHERE status = 'offen'")->fetchColumn();
$cnt_teilnahmen = (int)$pdo->query("SELECT COUNT(*) FROM teilnahmen WHERE status = 'angemeldet'")->fetchColumn();

$stmt = $pdo->query(
    'SELECT id, vorname, nachname, email, erstellt_am
       FROM mitglieder
      ORDER BY erstellt_am DESC
      LIMIT 5'
);
$neueste = $stmt->fetchAll();

// Detail-Ansicht: ?id=X
$md       = null;
$back_url = BASE_URL . '/admin/index.php';
if (!empty($_GET['id'])) {
    $detail_id = (int)$_GET['id'];
    $stmt_md = $pdo->prepare(
        'SELECT m.*, g.name AS club_name
           FROM mitglieder m
           JOIN golfclubs g ON g.id = m.club_id
          WHERE m.id = :id'
    );
    $stmt_md->execute([':id' => $detail_id]);
    $md = $stmt_md->fetch() ?: null;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin-Dashboard – TeeTimeBuddy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>/assets/img/logo-icon-transparent.svg">
    <link href="<?= BASE_URL ?>/css/styles.css" rel="stylesheet">
</head>
<body>

<?php require_once 'partials/navbar.php'; ?>

<div class="container mt-4">

    <?php require_once '../partials/flash.php'; ?>

    <h1 class="mb-4">Admin-Dashboard</h1>

    <div class="row g-3 mb-5">
        <div class="col-sm-4">
            <div class="card text-center border-primary">
                <div class="card-body py-4">
                    <div class="display-4 fw-bold text-primary"><?= $cnt_mitglieder ?></div>
                    <div class="text-muted mt-1">Mitglieder</div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card text-center border-success">
                <div class="card-body py-4">
                    <div class="display-4 fw-bold text-success"><?= $cnt_offen ?></div>
                    <div class="text-muted mt-1">Offene Ankündigungen</div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card text-center border-info">
                <div class="card-body py-4">
                    <div class="display-4 fw-bold text-info"><?= $cnt_teilnahmen ?></div>
                    <div class="text-muted mt-1">Aktive Teilnahmen</div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($md): ?>
        <?php require_once '../partials/mitglied_detail.php'; ?>
    <?php endif; ?>

    <h2 class="h5 mb-3">Neueste Registrierungen</h2>
    <table class="table table-sm table-bordered table-hover" style="cursor:pointer">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>E-Mail</th>
                <th>Registriert am</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($neueste as $m): ?>
            <tr onclick="location.href='?id=<?= $m['id'] ?>'"
                class="<?= isset($_GET['id']) && (int)$_GET['id'] === (int)$m['id'] ? 'table-active' : '' ?>">
                <td class="text-muted"><?= $m['id'] ?></td>
                <td><?= h($m['vorname'] . ' ' . $m['nachname']) ?></td>
                <td><?= h($m['email']) ?></td>
                <td><?= formatDatum(substr($m['erstellt_am'], 0, 10)) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($neueste)): ?>
            <tr><td colspan="4" class="text-muted text-center">Keine Einträge.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
