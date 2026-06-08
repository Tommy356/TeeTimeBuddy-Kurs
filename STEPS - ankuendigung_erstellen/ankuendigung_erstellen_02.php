<?php
// =============================================================================
// TeeTimeBuddy · Ankündigung erstellen — Stufe 02: Platz-Dropdown aus DB
// =============================================================================

require_once 'init.php';
nurMitBerechtigung('post');

// Schritt 2: Alle Plätze für das Dropdown laden.
//            JOIN auf golfclubs, damit der Clubname im Option-Text erscheint.
//            ORDER BY club, dann platz → alphabetische Gruppierung im Select.
$plaetze = $pdo->query(
    'SELECT p.id, p.name, g.name AS club_name
       FROM plaetze p
       JOIN golfclubs g ON g.id = p.club_id
      ORDER BY g.name, p.name'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeeTimeBuddy — Ankündigung erstellen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css?v=2" rel="stylesheet">
</head>

<body>

    <?php require_once 'partials/navbar.php'; ?>

    <div class="container mt-4">
        <h1>Ankündigung erstellen</h1>

        <form method="post" action="">

            <!-- Schritt 2: Platz-Dropdown — Optionen kommen aus der DB-Abfrage oben -->
            <div class="mb-3">
                <label for="platz_id" class="form-label fw-bold">Golfplatz</label>
                <select class="form-select" id="platz_id" name="platz_id">
                    <option value="">— bitte wählen —</option>
                    <?php foreach ($plaetze as $p): ?>
                        <option value="<?= $p['id'] ?>">
                            <?= htmlspecialchars($p['club_name'] . ' – ' . $p['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Weitere Felder folgen in Stufe 03 -->
            <button type="submit" class="btn btn-success">Speichern</button>

        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
