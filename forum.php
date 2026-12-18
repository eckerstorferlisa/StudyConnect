<?php
session_start();
require "db.php";

// Themen aus der Datenbank auslesen
$sql = "SELECT topics.*, users.username FROM topics
        JOIN users ON topics.user_id = users.user_id
        ORDER BY topics.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$topics = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum - StudyConnect</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/components.css">
</head>

<body>
<?php require "navigation.php"; ?>

<div class="main">

    <!-- Button zum Erstellen eines neuen Themas -->
    <div class="forum-kopf">
        <?php if (isset($_SESSION["user_id"])): ?>
            <a href="create_topic.php" class="neues-thema">
                + Neues Thema erstellen
            </a>
        <?php endif; ?>
    </div>

    <h1>Forumsübersicht</h1>
    <p>Hier findest du alle Diskussionsthemen von StudyConnect.</p>
    <br>

    <!-- Themen auf der Webseite anzeigen -->
    <?php foreach ($topics as $topic): ?>

        <div class="thema">
            <h2>
                <a href="topic.php?id=<?php echo $topic["topic_id"]; ?>">
                    <?php echo htmlspecialchars($topic["title"]); ?>
                </a>
            </h2>

            <p><?php echo nl2br(htmlspecialchars($topic["content"])); ?></p>

            <p class="ersteller">
                Erstellt von: <?php echo htmlspecialchars($topic["username"]); ?>
            </p>
        </div>

    <?php endforeach; ?>

</div>

</body>
</html>