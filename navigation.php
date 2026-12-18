<?php
// Session starten, falls noch keine aktiv ist
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header>
    <div class="logo">StudyConnect</div>

    <nav>
        <a href="index.php">Startseite</a>
        <a href="forum.php">Forum</a>

        <!-- Benutzerverwaltung nur für Administratoren anzeigen -->
        <?php if (isset($_SESSION["user_id"]) && $_SESSION["role"] === "Administrator"): ?>
            <a href="users.php">Benutzerverwaltung</a>
        <?php endif; ?> 
    </nav>

    <div class="nav-benutzer">

        <!-- Navigation abhängig vom Anmeldestatus anzeigen -->
        <?php if (isset($_SESSION["user_id"])): ?>

            Willkommen, <?php echo htmlspecialchars($_SESSION["username"]); ?> 
            <div class="symbol">|</div>
            <a href="logout.php">Abmelden</a>

        <?php else: ?>

            <a href="login.php">Anmelden</a>
            <div class="symbol">|</div>
            <a href="register.php">Registrieren</a>

        <?php endif; ?>

    </div>
</header>