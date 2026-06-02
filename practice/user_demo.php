<?php
// practice/user_demo.php — TeeTimeBuddy · Tag 5 · Werkbank
// Seitenschutz + Session-Inhalt anzeigen + Logout-Button

session_start();

// Seitenschutz — Vorstufe zu nurEingeloggt() in functions.php
if (!isset($_SESSION['mitglied_id'])) {
    header('Location: 05_login_demo.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>User-Demo · Werkbank Tag 5</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<nav class="navbar navbar-dark" style="background-color:#1a4a35">
    <div class="container">
        <span class="navbar-brand">
            <span class="brand-teetime">TeeTime</span><span class="brand-buddy">Buddy</span>
        </span>
        <span class="text-white-50 small">Werkbank · Tag 5 · user_demo.php</span>
    </div>
</nav>

<div class="container py-4" style="max-width:640px">

    <h4 class="mb-4">Eingeloggt als: <?= htmlspecialchars($_SESSION['vorname'] . ' ' . $_SESSION['nachname']) ?></h4>

    <div class="alert alert-success">
        ✅ Seitenschutz aktiv — diese Seite ist nur für eingeloggte Nutzer erreichbar.
    </div>

    <!-- Session-Inhalt -->
    <pre class="bg-dark text-light p-3 rounded mb-4"><?php var_dump($_SESSION); ?></pre>

    <a href="logout_demo.php" class="btn btn-danger">Logout</a>

</div>

<footer class="text-center text-muted small py-3 border-top">
    Interaktive Gestaltung von Webseiten mit Datenbankanbindung · Tag 5
</footer>

</body>
</html>
