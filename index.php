<?php
session_start();
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyConnect</title>

    <link rel="stylesheet" href="css/style.css?v=2">
</head>


<body>
<?php require "navigation.php"; ?>

<div class="willkommen">
    <h1>Willkommen bei StudyConnect</h1>
    <p>Tausche dich mit anderen Studierenden aus, stelle Fragen und teile deine Erfahrungen rund ums Studium.</p>

    <?php if (!isset($_SESSION["user_id"])): ?>

        <div class="willkommen-aktionen">
            <a href="login.php" id="anmelden">Anmelden</a>
            <a href="register.php" id="registrieren">Registrieren</a>
        </div>

    <?php else: ?>

        <div class="willkommen-aktionen">
            <p class="willkommen-hinweis">Schön, dass du wieder da bist,
                <?php echo htmlspecialchars($_SESSION["username"]); ?>!
            </p>
        </div>

    <?php endif; ?>
</div>


<div class="was-bietet-das-forum">Was bietet das Forum?</div>


<footer>
    <div class="fragen">
        <h3>Fragen stellen</h3>
        <p>Offene Fragen mit anderen klären</p>
    </div>

    <div class="wissen">
        <h3>Wissen teilen</h3>
        <p>Lerninhalte und Erfahrungen austauschen</p>
    </div>

    <div class="diskutieren">
        <h3>Diskutieren</h3>
        <p>An Diskussionen teilnehmen</p>
    </div>
</footer>

</body>
</html>