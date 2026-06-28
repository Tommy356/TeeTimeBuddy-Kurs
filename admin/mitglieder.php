<?php
require_once '../init.php';
nurMitBerechtigung('admin');

// ── POST: Berechtigung ändern ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['mitglied_id'])) {
    $mid_upd  = (int)$_POST['mitglied_id'];
    $neue_ber = $_POST['berechtigungen'] ?? 'join';
    $redirect_qs = $_POST['redirect_qs'] ?? '';

    $erlaubt = ['join', 'join,post', 'join,post,seed', 'join,post,seed,admin'];
    if (in_array($neue_ber, $erlaubt, true)) {
        $stmt = $pdo->prepare('UPDATE mitglieder SET berechtigungen = :b WHERE id = :id');
        $stmt->execute([':b' => $neue_ber, ':id' => $mid_upd]);
        $_SESSION['meldung']     = 'Berechtigung aktualisiert.';
        $_SESSION['meldung_typ'] = 'success';
    } else {
        $_SESSION['meldung']     = 'Ungültige Berechtigung.';
        $_SESSION['meldung_typ'] = 'danger';
    }
    $ziel = BASE_URL . '/admin/mitglieder.php' . ($redirect_qs ? '?' . $redirect_qs : '');
    header('Location: ' . $ziel);
    exit;
}

// ── GET-Parameter ─────────────────────────────────────────────────────────────
$page     = max(1, (int)($_GET['page']     ?? 1));
$per_page_input = (int)($_GET['per_page'] ?? 25);
$per_page = in_array($per_page_input, [25, 50, 100], true) ? $per_page_input : 25;

$sort_map = [
    'name'  => 'm.nachname ASC, m.vorname ASC',
    'email' => 'm.email ASC',
    'datum' => 'm.erstellt_am DESC',
    'club'  => 'g.name ASC, m.nachname ASC',
];
$sort     = array_key_exists($_GET['sort'] ?? '', $sort_map) ? $_GET['sort'] : 'name';
$order_by = $sort_map[$sort];

$filter_name = trim($_GET['filter_name'] ?? '');
$filter_club = (int)($_GET['filter_club'] ?? 0);
$filter_ber  = $_GET['filter_ber'] ?? '';
$erlaubte_ber = ['join', 'join,post', 'join,post,seed', 'join,post,seed,admin'];
if (!in_array($filter_ber, $erlaubte_ber, true)) $filter_ber = '';

// ── WHERE-Klausel ─────────────────────────────────────────────────────────────
$where  = [];
$params = [];

if ($filter_name !== '') {
    $q = '%' . $filter_name . '%';
    $where[] = '(m.vorname LIKE :q1 OR m.nachname LIKE :q2 OR m.email LIKE :q3)';
    $params += [':q1' => $q, ':q2' => $q, ':q3' => $q];
}
if ($filter_club > 0) {
    $where[]            = 'm.club_id = :club_id';
    $params[':club_id'] = $filter_club;
}
if ($filter_ber !== '') {
    $where[]        = 'm.berechtigungen = :ber';
    $params[':ber'] = $filter_ber;
}
$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// ── Gesamtanzahl ──────────────────────────────────────────────────────────────
$cnt_stmt = $pdo->prepare(
    "SELECT COUNT(*)
       FROM mitglieder m
       JOIN golfclubs g ON g.id = m.club_id
     $where_sql"
);
$cnt_stmt->execute($params);
$total       = (int)$cnt_stmt->fetchColumn();
$total_pages = max(1, (int)ceil($total / $per_page));
$page        = min($page, $total_pages);
$offset      = ($page - 1) * $per_page;

// ── Mitglieder laden ──────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    "SELECT m.id, m.vorname, m.nachname, m.email, m.berechtigungen, m.erstellt_am,
            g.name AS club_name
       FROM mitglieder m
       JOIN golfclubs g ON g.id = m.club_id
     $where_sql
      ORDER BY $order_by
      LIMIT $per_page OFFSET $offset"
);
$stmt->execute($params);
$mitglieder = $stmt->fetchAll();

// ── Clubs für Filter-Dropdown ─────────────────────────────────────────────────
$clubs = $pdo->query('SELECT id, name FROM golfclubs ORDER BY name ASC')->fetchAll();

// ── Filter-QS (ohne page — für Paginierung + POST-Redirect) ──────────────────
$filter_qs_arr = [];
if ($per_page !== 25)    $filter_qs_arr['per_page']    = $per_page;
if ($sort !== 'name')    $filter_qs_arr['sort']        = $sort;
if ($filter_name !== '') $filter_qs_arr['filter_name'] = $filter_name;
if ($filter_club > 0)    $filter_qs_arr['filter_club'] = $filter_club;
if ($filter_ber !== '')  $filter_qs_arr['filter_ber']  = $filter_ber;
$filter_qs = http_build_query($filter_qs_arr);

$hat_filter = $filter_name !== '' || $filter_club > 0 || $filter_ber !== '';

// ── Detail-Ansicht: ?id=X ─────────────────────────────────────────────────────
$md       = null;
$back_qs  = http_build_query($filter_qs_arr + ($page > 1 ? ['page' => $page] : []));
$back_url = BASE_URL . '/admin/mitglieder.php' . ($back_qs ? '?' . $back_qs : '');
$row_qs   = $back_qs ? $back_qs . '&' : '';   // Prefix für Row-onclick-URLs

if (!empty($_GET['id'])) {
    $stmt_md = $pdo->prepare(
        'SELECT m.*, g.name AS club_name
           FROM mitglieder m
           JOIN golfclubs g ON g.id = m.club_id
          WHERE m.id = :id'
    );
    $stmt_md->execute([':id' => (int)$_GET['id']]);
    $md = $stmt_md->fetch() ?: null;
}

// Helper: URL für Seite N (mit aktuellen Filtern)
$page_url = fn(int $p) =>
    BASE_URL . '/admin/mitglieder.php?' .
    http_build_query($filter_qs_arr + ['page' => $p]);

$ber_optionen = [
    'join'                  => 'Nur Ansicht',
    'join,post'             => 'Mitglied (Standard)',
    'join,post,seed'        => 'Mit Seed',
    'join,post,seed,admin'  => 'Administrator',
];
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mitglieder – TeeTimeBuddy Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>/assets/img/logo-icon-transparent.svg">
    <link href="<?= BASE_URL ?>/css/styles.css" rel="stylesheet">
</head>
<body>

<?php require_once 'partials/navbar.php'; ?>

<div class="container-fluid mt-4">

    <?php require_once '../partials/flash.php'; ?>

    <?php if ($md): ?>
        <?php require_once '../partials/mitglied_detail.php'; ?>
    <?php endif; ?>

    <!-- ── Filter-Sektion ──────────────────────────────────────────────────── -->
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold">Filtern</span>
            <?php if ($hat_filter): ?>
                <a href="<?= BASE_URL ?>/admin/mitglieder.php" class="btn btn-sm btn-outline-secondary">
                    ✕ Filter zurücksetzen
                </a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <form method="get" class="row g-2 align-items-end">
                <!-- per_page + sort als hidden mitschleppen -->
                <?php if ($per_page !== 25): ?>
                    <input type="hidden" name="per_page" value="<?= $per_page ?>">
                <?php endif; ?>
                <?php if ($sort !== 'name'): ?>
                    <input type="hidden" name="sort" value="<?= h($sort) ?>">
                <?php endif; ?>

                <div class="col-sm-4">
                    <label class="form-label form-label-sm">Name / E-Mail</label>
                    <input type="text" name="filter_name" class="form-control form-control-sm"
                           placeholder="Suche…" value="<?= h($filter_name) ?>">
                </div>
                <div class="col-sm-3">
                    <label class="form-label form-label-sm">Club</label>
                    <select name="filter_club" class="form-select form-select-sm">
                        <option value="">— alle Clubs —</option>
                        <?php foreach ($clubs as $c): ?>
                            <option value="<?= $c['id'] ?>"
                                <?= $filter_club === (int)$c['id'] ? 'selected' : '' ?>>
                                <?= h($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-3">
                    <label class="form-label form-label-sm">Berechtigung</label>
                    <select name="filter_ber" class="form-select form-select-sm">
                        <option value="">— alle —</option>
                        <?php foreach ($ber_optionen as $wert => $label): ?>
                            <option value="<?= $wert ?>"
                                <?= $filter_ber === $wert ? 'selected' : '' ?>>
                                <?= h($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-2 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Suchen</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ── Kopfzeile: Ergebnis + Sortierung + Seitengröße ──────────────────── -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
        <span class="text-muted small">
            <?= $total ?> Mitglied<?= $total !== 1 ? 'er' : '' ?>
            <?php if ($total_pages > 1): ?>
                · Seite <?= $page ?> / <?= $total_pages ?>
            <?php endif; ?>
        </span>

        <form method="get" class="d-flex gap-2 align-items-center">
            <!-- aktive Filter als hidden mitschleppen -->
            <?php foreach ($filter_qs_arr as $k => $v): ?>
                <?php if ($k !== 'sort' && $k !== 'per_page'): ?>
                    <input type="hidden" name="<?= h($k) ?>" value="<?= h((string)$v) ?>">
                <?php endif; ?>
            <?php endforeach; ?>

            <label class="mb-0 text-muted small">Sortierung:</label>
            <select name="sort" class="form-select form-select-sm" style="width:auto"
                    onchange="this.form.submit()">
                <option value="name"  <?= $sort === 'name'  ? 'selected' : '' ?>>Name</option>
                <option value="email" <?= $sort === 'email' ? 'selected' : '' ?>>E-Mail</option>
                <option value="datum" <?= $sort === 'datum' ? 'selected' : '' ?>>Datum</option>
                <option value="club"  <?= $sort === 'club'  ? 'selected' : '' ?>>Club</option>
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

    <!-- ── Tabelle ──────────────────────────────────────────────────────────── -->
    <table class="table table-sm table-bordered table-hover align-middle" style="cursor:pointer">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>E-Mail</th>
                <th>Club</th>
                <th>Registriert</th>
                <th style="min-width:220px">Berechtigung</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mitglieder as $m): ?>
            <tr onclick="location.href='?<?= $row_qs ?>id=<?= $m['id'] ?>'"
                class="<?= isset($_GET['id']) && (int)$_GET['id'] === (int)$m['id'] ? 'table-active' : '' ?>">
                <td class="text-muted"><?= $m['id'] ?></td>
                <td><?= h($m['vorname'] . ' ' . $m['nachname']) ?></td>
                <td><?= h($m['email']) ?></td>
                <td><?= h($m['club_name']) ?></td>
                <td><?= formatDatum(substr($m['erstellt_am'], 0, 10)) ?></td>
                <td>
                    <form method="post" class="d-flex gap-2"
                          onclick="event.stopPropagation()">
                        <input type="hidden" name="mitglied_id" value="<?= $m['id'] ?>">
                        <input type="hidden" name="redirect_qs"
                               value="<?= h($filter_qs . ($filter_qs ? '&' : '') . 'page=' . $page) ?>">
                        <select name="berechtigungen" class="form-select form-select-sm">
                            <?php foreach ($ber_optionen as $wert => $label): ?>
                                <option value="<?= $wert ?>"
                                    <?= $m['berechtigungen'] === $wert ? 'selected' : '' ?>>
                                    <?= h($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-primary">
                            Speichern
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($mitglieder)): ?>
            <tr><td colspan="6" class="text-muted text-center py-3">Keine Einträge gefunden.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- ── Paginierung ──────────────────────────────────────────────────────── -->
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
