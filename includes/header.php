<?php
// =============================================================
//  TeeTimeBuddy – Gemeinsamer Header
//  Datei   : includes/header.php
//  Zweck   : Einheitlicher Seitenkopf für alle geschützten
//            Seiten. Zeigt Logo, Navigation und eingeloggten
//            User mit Profilbild oder Initialen-Platzhalter.
//
//  Voraussetzung: session_start() und nurEingeloggt() müssen
//  bereits aufgerufen worden sein.
//
//  Verwendung:
//    require_once __DIR__ . '/includes/header.php';
//
//  Parameter (optional, per Variable vor dem Include setzen):
//    $aktiveSeite  z.B. 'spielliste' | 'ankuendigung' | 'profil'
// =============================================================

$_vorname        = $_SESSION['vorname']        ?? '';
$_nachname       = $_SESSION['nachname']       ?? '';
$_profilbildPfad = $_SESSION['profilbild_pfad'] ?? null;
$_initiale       = mb_substr($_vorname, 0, 1);
$_aktiveSeite    = $aktiveSeite ?? '';
?>
<header class="site-header">
    <div class="logo">Tee<span>Time</span>Buddy ⛳</div>

    <nav class="site-nav">
        <a href="index.php"
           <?= $_aktiveSeite === 'spielliste' ? 'class="aktiv"' : '' ?>>
            Spielliste
        </a>
        <a href="ankuendigung_erstellen.php"
           <?= $_aktiveSeite === 'ankuendigung' ? 'class="aktiv"' : '' ?>>
            + Ankündigung
        </a>
        <a href="profil.php"
           <?= $_aktiveSeite === 'profil' ? 'class="aktiv"' : '' ?>
           style="display:flex; align-items:center; gap:.5rem;">

            <!-- Profilbild oder Initialen -->
            <?php if (!empty($_profilbildPfad)): ?>
                <img
                    src="<?= h($_profilbildPfad) ?>"
                    alt="Profilbild"
                    style="width:28px; height:28px; border-radius:50%;
                           object-fit:cover; border:2px solid rgba(255,255,255,0.4);"
                >
            <?php else: ?>
                <div style="width:28px; height:28px; border-radius:50%;
                            background:rgba(255,255,255,0.2);
                            display:flex; align-items:center; justify-content:center;
                            font-size:.85rem; font-weight:700; color:#fff;
                            border:2px solid rgba(255,255,255,0.4); flex-shrink:0;">
                    <?= h($_initiale) ?>
                </div>
            <?php endif; ?>

            <?= h($_vorname) ?> <?= h($_nachname) ?>
        </a>

        <a href="logout.php">Abmelden</a>
    </nav>
</header>