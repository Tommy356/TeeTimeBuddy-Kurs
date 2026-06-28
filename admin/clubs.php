<?php
require_once '../init.php';
nurMitBerechtigung('admin');

// ── POST-Verarbeitung ─────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aktion      = $_POST['aktion']      ?? '';
    $club_id     = (int)($_POST['club_id'] ?? 0);
    $redirect_qs = $_POST['redirect_qs'] ?? '';

    // ── Neuen Club anlegen ────────────────────────────────────────────────────
    if ($aktion === 'neu') {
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
            header('Location: ' . BASE_URL . '/admin/clubs.php?new=1');
            exit;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO golfclubs (name, strasse, plz, ort, website, telefon)
             VALUES (:n, :s, :plz, :o, :w, :t)'
        );
        $stmt->execute([
            ':n'   => $name,
            ':s'   => $strasse,
            ':plz' => $plz,
            ':o'   => $ort,
            ':w'   => $website ?: null,
            ':t'   => $telefon ?: null,
        ]);
        $new_id = $pdo->lastInsertId();
        $_SESSION['meldung']     = 'Club «' . $name . '» angelegt.';
        $_SESSION['meldung_typ'] = 'success';
        header('Location: ' . BASE_URL . '/admin/clubs.php?id=' . $new_id);
        exit;
    }

    if (!$club_id) {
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
        } else {
            $stmt = $pdo->prepare(
                'UPDATE golfclubs
                    SET name = :n, strasse = :s, plz = :plz, ort = :o,
                        website = :w, telefon = :t
                  WHERE id = :id'
            );
            $stmt->execute([
                ':n'   => $name, ':s'  => $strasse, ':plz' => $plz,
                ':o'   => $ort,  ':w'  => $website ?: null,
                ':t'   => $telefon ?: null, ':id' => $club_id,
            ]);
            $_SESSION['meldung']     = '«' . $name . '» gespeichert.';
            $_SESSION['meldung_typ'] = 'success';
        }
        $qs = 'id=' . $club_id . ($redirect_qs ? '&' . $redirect_qs : '');
        header('Location: ' . BASE_URL . '/admin/clubs.php?' . $qs);
        exit;
    }

    // ── Logo hochladen ────────────────────────────────────────────────────────
    if ($aktion === 'logo') {
        $upload = $_FILES['logo'] ?? null;
        $qs     = 'id=' . $club_id . ($redirect_qs ? '&' . $redirect_qs : '');

        if (!$upload || $upload['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['meldung']     = 'Kein Bild hochgeladen oder Upload-Fehler.';
            $_SESSION['meldung_typ'] = 'danger';
            header('Location: ' . BASE_URL . '/admin/clubs.php?' . $qs);
            exit;
        }
        if ($upload['size'] > 2097152) {
            $_SESSION['meldung']     = 'Bild zu groß (max. 2 MB).';
            $_SESSION['meldung_typ'] = 'danger';
            header('Location: ' . BASE_URL . '/admin/clubs.php?' . $qs);
            exit;
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
        if (!in_array($mime, ['image/jpeg', 'image/png'], true)) {
            $_SESSION['meldung']     = 'Nur JPG und PNG sind erlaubt.';
            $_SESSION['meldung_typ'] = 'danger';
            header('Location: ' . BASE_URL . '/admin/clubs.php?' . $qs);
            exit;
        }
        $ziel = __DIR__ . '/../uploads/club_logos/club_' . $club_id . '.jpg';
        if (!move_uploaded_file($upload['tmp_name'], $ziel)) {
            $_SESSION['meldung']     = 'Speichern fehlgeschlagen.';
            $_SESSION['meldung_typ'] = 'danger';
            header('Location: ' . BASE_URL . '/admin/clubs.php?' . $qs);
            exit;
        }
        $pdo->prepare('UPDATE golfclubs SET logo_pfad = :p WHERE id = :id')
            ->execute([':p' => 'uploads/club_logos/club_' . $club_id . '.jpg', ':id' => $club_id]);
        $_SESSION['meldung']     = 'Logo hochgeladen.';
        $_SESSION['meldung_typ'] = 'success';
        header('Location: ' . BASE_URL . '/admin/clubs.php?' . $qs);
        exit;
    }

    // ── Club löschen ──────────────────────────────────────────────────────────
    if ($aktion === 'loeschen') {
        $s = $pdo->prepare('SELECT COUNT(*) FROM mitglieder WHERE club_id = :id');
        $s->execute([':id' => $club_id]);
        $cnt_m = (int)$s->fetchColumn();

        $s = $pdo->prepare('SELECT COUNT(*) FROM plaetze WHERE club_id = :id');
        $s->execute([':id' => $club_id]);
        $cnt_p = (int)$s->fetchColumn();

        if ($cnt_m > 0 || $cnt_p > 0) {
            $_SESSION['meldung'] = 'Club kann nicht gelöscht werden — '
                . ($cnt_m > 0 ? $cnt_m . ' Mitglied(er)' : '')
                . ($cnt_m > 0 && $cnt_p > 0 ? ' und ' : '')
                . ($cnt_p > 0 ? $cnt_p . ' Platz/Plätze' : '')
                . ' sind noch zugeordnet.';
            $_SESSION['meldung_typ'] = 'danger';
            $qs = 'id=' . $club_id . ($redirect_qs ? '&' . $redirect_qs : '');
            header('Location: ' . BASE_URL . '/admin/clubs.php?' . $qs);
            exit;
        }

        $pdo->prepare('DELETE FROM golfclubs WHERE id = :id')->execute([':id' => $club_id]);
        $_SESSION['meldung']     = 'Club gelöscht.';
        $_SESSION['meldung_typ'] = 'success';
        header('Location: ' . BASE_URL . '/admin/clubs.php' . ($redirect_qs ? '?' . $redirect_qs : ''));
        exit;
    }
}

// ── GET-Parameter ─────────────────────────────────────────────────────────────
$page     = max(1, (int)($_GET['page'] ?? 1));
$per_page_input = (int)($_GET['per_page'] ?? 25);
$per_page = in_array($per_page_input, [25, 50, 100], true) ? $per_page_input : 25;

$sort_map = [
    'name'      => 'g.name ASC',
    'ort'       => 'g.ort ASC, g.name ASC',
    'plaetze'   => 'anzahl_plaetze DESC, g.name ASC',
    'mitglieder'=> 'anzahl_mitglieder DESC, g.name ASC',
];
$sort     = array_key_exists($_GET['sort'] ?? '', $sort_map) ? $_GET['sort'] : 'name';
$order_by = $sort_map[$sort];

$filter_name = trim($_GET['filter_name'] ?? '');

// ── WHERE-Klausel ─────────────────────────────────────────────────────────────
$where  = [];
$params = [];
if ($filter_name !== '') {
    $q = '%' . $filter_name . '%';
    $where[] = '(g.name LIKE :q1 OR g.ort LIKE :q2)';
    $params += [':q1' => $q, ':q2' => $q];
}
$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// ── Gesamtanzahl ──────────────────────────────────────────────────────────────
$cnt_stmt = $pdo->prepare("SELECT COUNT(*) FROM golfclubs g $where_sql");
$cnt_stmt->execute($params);
$total       = (int)$cnt_stmt->fetchColumn();
$total_pages = max(1, (int)ceil($total / $per_page));
$page        = min($page, $total_pages);
$offset      = ($page - 1) * $per_page;

// ── Clubs laden ───────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    "SELECT g.id, g.name, g.strasse, g.plz, g.ort, g.website, g.telefon,
            g.logo_pfad, g.erstellt_am,
            COUNT(DISTINCT p.id) AS anzahl_plaetze,
            COUNT(DISTINCT m.id) AS anzahl_mitglieder
       FROM golfclubs g
       LEFT JOIN plaetze    p ON p.club_id = g.id
       LEFT JOIN mitglieder m ON m.club_id = g.id
     $where_sql
      GROUP BY g.id
      ORDER BY $order_by
      LIMIT $per_page OFFSET $offset"
);
$stmt->execute($params);
$clubs = $stmt->fetchAll();

// ── Filter-QS ─────────────────────────────────────────────────────────────────
$filter_qs_arr = [];
if ($per_page !== 25)    $filter_qs_arr['per_page']    = $per_page;
if ($sort !== 'name')    $filter_qs_arr['sort']        = $sort;
if ($filter_name !== '') $filter_qs_arr['filter_name'] = $filter_name;
$filter_qs  = http_build_query($filter_qs_arr);
$hat_filter = $filter_name !== '';

$page_url = fn(int $p) =>
    BASE_URL . '/admin/clubs.php?' .
    http_build_query($filter_qs_arr + ['page' => $p]);

$back_qs  = http_build_query($filter_qs_arr + ($page > 1 ? ['page' => $page] : []));
$back_url = BASE_URL . '/admin/clubs.php' . ($back_qs ? '?' . $back_qs : '');
$row_qs   = $back_qs ? $back_qs . '&' : '';

// ── Detail: ?id=X oder ?new=1 ─────────────────────────────────────────────────
$club    = null;
$is_new  = isset($_GET['new']);

if (!$is_new && !empty($_GET['id'])) {
    $stmt_c = $pdo->prepare(
        'SELECT g.*, COUNT(DISTINCT p.id) AS anzahl_plaetze,
                COUNT(DISTINCT m.id) AS anzahl_mitglieder
           FROM golfclubs g
           LEFT JOIN plaetze    p ON p.club_id = g.id
           LEFT JOIN mitglieder m ON m.club_id = g.id
          WHERE g.id = :id
          GROUP BY g.id'
    );
    $stmt_c->execute([':id' => (int)$_GET['id']]);
    $club = $stmt_c->fetch() ?: null;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clubs – TeeTimeBuddy Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>/assets/img/logo-icon-transparent.svg">
    <link href="<?= BASE_URL ?>/css/styles.css" rel="stylesheet">
</head>
<body>

<?php require_once 'partials/navbar.php'; ?>

<div class="container mt-4">

    <?php require_once '../partials/flash.php'; ?>

    <!-- ── Detail / Neu-Formular ─────────────────────────────────────────── -->
    <?php if ($club || $is_new): ?>
        <?php require_once '../partials/club_detail.php'; ?>
    <?php endif; ?>

    <!-- ── Filter-Sektion ────────────────────────────────────────────────── -->
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold">Filtern</span>
            <?php if ($hat_filter): ?>
                <a href="<?= BASE_URL ?>/admin/clubs.php"
                   class="btn btn-sm btn-outline-secondary">✕ Filter zurücksetzen</a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <form method="get" class="row g-2 align-items-end">
                <?php if ($per_page !== 25): ?>
                    <input type="hidden" name="per_page" value="<?= $per_page ?>">
                <?php endif; ?>
                <?php if ($sort !== 'name'): ?>
                    <input type="hidden" name="sort" value="<?= h($sort) ?>">
                <?php endif; ?>

                <div class="col-sm-5">
                    <label class="form-label form-label-sm">Name / Ort</label>
                    <input type="text" name="filter_name"
                           class="form-control form-control-sm"
                           placeholder="Suche…" value="<?= h($filter_name) ?>">
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Suchen</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ── Kopfzeile ─────────────────────────────────────────────────────── -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
        <span class="text-muted small">
            <?= $total ?> Club<?= $total !== 1 ? 's' : '' ?>
            <?php if ($total_pages > 1): ?>
                · Seite <?= $page ?> / <?= $total_pages ?>
            <?php endif; ?>
        </span>

        <div class="d-flex gap-2 align-items-center">
            <a href="<?= BASE_URL ?>/admin/clubs.php?new=1<?= $back_qs ? '&' . $back_qs : '' ?>"
               class="btn btn-sm btn-primary">+ Neuer Club</a>

            <form method="get" class="d-flex gap-2 align-items-center">
                <?php foreach ($filter_qs_arr as $k => $v): ?>
                    <?php if ($k !== 'sort' && $k !== 'per_page'): ?>
                        <input type="hidden" name="<?= h($k) ?>" value="<?= h((string)$v) ?>">
                    <?php endif; ?>
                <?php endforeach; ?>

                <label class="mb-0 text-muted small">Sortierung:</label>
                <select name="sort" class="form-select form-select-sm" style="width:auto"
                        onchange="this.form.submit()">
                    <option value="name"       <?= $sort === 'name'       ? 'selected' : '' ?>>Name</option>
                    <option value="ort"        <?= $sort === 'ort'        ? 'selected' : '' ?>>Ort</option>
                    <option value="plaetze"    <?= $sort === 'plaetze'    ? 'selected' : '' ?>>Plätze</option>
                    <option value="mitglieder" <?= $sort === 'mitglieder' ? 'selected' : '' ?>>Mitglieder</option>
                </select>

                <label class="mb-0 text-muted small">Einträge:</label>
                <select name="per_page" class="form-select form-select-sm" style="width:auto"
                        onchange="this.form.submit()">
                    <option value="25"  <?= $per_page === 25  ? 'selected' : '' ?>>25</option>
                    <option value="50"  <?= $per_page === 50  ? 'selected' : '' ?>>50</option>
                    <option value="100" <?= $per_page === 100 ? 'selected' : '' ?>>100</option>
                </select>
            </form>
        </div>
    </div>

    <!-- ── Tabelle ───────────────────────────────────────────────────────── -->
    <table class="table table-sm table-bordered table-hover align-middle"
           style="cursor:pointer">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Logo</th>
                <th>Name</th>
                <th>Ort</th>
                <th>Plätze</th>
                <th>Mitglieder</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clubs as $c): ?>
            <tr onclick="location.href='?<?= $row_qs ?>id=<?= $c['id'] ?>'"
                class="<?= isset($_GET['id']) && (int)$_GET['id'] === (int)$c['id'] ? 'table-active' : '' ?>">
                <td class="text-muted"><?= $c['id'] ?></td>
                <td>
                    <?php if (!empty($c['logo_pfad'])): ?>
                        <img src="<?= BASE_URL . '/' . h($c['logo_pfad']) ?>"
                             alt="" style="height:32px;object-fit:contain">
                    <?php else: ?>
                        <span class="text-muted small">—</span>
                    <?php endif; ?>
                </td>
                <td><?= h($c['name']) ?></td>
                <td><?= h($c['ort']) ?></td>
                <td><?= (int)$c['anzahl_plaetze'] ?></td>
                <td><?= (int)$c['anzahl_mitglieder'] ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($clubs)): ?>
            <tr><td colspan="6" class="text-muted text-center py-3">Keine Einträge gefunden.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- ── Paginierung ───────────────────────────────────────────────────── -->
    <?php if ($total_pages > 1): ?>
    <nav>
        <ul class="pagination pagination-sm justify-content-center">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $page_url(1) ?>">«</a>
            </li>
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $page_url($page - 1) ?>">‹</a>
            </li>
            <?php
            $from = max(1, $page - 2);
            $to   = min($total_pages, $page + 2);
            if ($from > 1): ?>
                <li class="page-item disabled"><span class="page-link">…</span></li>
            <?php endif;
            for ($p = $from; $p <= $to; $p++): ?>
                <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= $page_url($p) ?>"><?= $p ?></a>
                </li>
            <?php endfor;
            if ($to < $total_pages): ?>
                <li class="page-item disabled"><span class="page-link">…</span></li>
            <?php endif; ?>
            <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $page_url($page + 1) ?>">›</a>
            </li>
            <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $page_url($total_pages) ?>">»</a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
