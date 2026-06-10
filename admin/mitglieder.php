<?php
require_once '../init.php';
nurMitBerechtigung('admin');

// ── Berechtigung ändern ───────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['mitglied_id'])) {
    $mid_upd  = (int)$_POST['mitglied_id'];
    $neue_ber = $_POST['berechtigungen'] ?? 'join';

    $erlaubt = ['join', 'join,post', 'join,post,seed', 'join,post,seed,admin'];
    if (in_array($neue_ber, $erlaubt, true)) {
        $stmt = $pdo->prepare(
            'UPDATE mitglieder SET berechtigungen = :b WHERE id = :id'
        );
        $stmt->execute([':b' => $neue_ber, ':id' => $mid_upd]);
        $_SESSION['meldung']     = 'Berechtigung aktualisiert.';
        $_SESSION['meldung_typ'] = 'success';
    } else {
        $_SESSION['meldung']     = 'Ungültige Berechtigung.';
        $_SESSION['meldung_typ'] = 'danger';
    }
    header('Location: ' . BASE_URL . '/admin/mitglieder.php');
    exit;
}

// ── Mitglieder laden ──────────────────────────────────────────────────────────
$mitglieder = $pdo->query(
    'SELECT m.id, m.vorname, m.nachname, m.email, m.berechtigungen, m.erstellt_am,
            g.name AS club_name
       FROM mitglieder m
       JOIN golfclubs g ON g.id = m.club_id
      ORDER BY m.nachname ASC, m.vorname ASC'
)->fetchAll();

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
</head>
<body>

<?php require_once 'partials/navbar.php'; ?>

<div class="container-fluid mt-4">

    <?php require_once '../partials/flash.php'; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Mitglieder (<?= count($mitglieder) ?>)</h1>
    </div>

    <table class="table table-sm table-bordered table-hover align-middle">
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
            <tr>
                <td class="text-muted"><?= $m['id'] ?></td>
                <td><?= h($m['vorname'] . ' ' . $m['nachname']) ?></td>
                <td><?= h($m['email']) ?></td>
                <td><?= h($m['club_name']) ?></td>
                <td><?= formatDatum(substr($m['erstellt_am'], 0, 10)) ?></td>
                <td>
                    <form method="post" class="d-flex gap-2">
                        <input type="hidden" name="mitglied_id" value="<?= $m['id'] ?>">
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
        </tbody>
    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
