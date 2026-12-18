<?php
session_start();
require "db.php";

// Prüfen, ob der Benutzer angemeldet ist
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Prüfen, ob das Formular abgeschickt wurde
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Formulardaten auslesen
    $title = $_POST["title"];
    $content = $_POST["content"];
    $userId = $_SESSION["user_id"];

    // Thema in der Datenbank speichern
    $sql = "INSERT INTO topics (user_id, title, content) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$userId, $title, $content]);

    // ID des neu erstellten Themas ermitteln
    $topicId = $conn->lastInsertId();

    // Zum neu erstellten Thema weiterleiten
    header("Location: topic.php?id=" . $topicId);
    exit;
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neues Thema erstellen - StudyConnect</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/components.css">
</head>

<body>
<?php require "navigation.php"; ?>

<div class="main">

    <h1>Neues Thema erstellen</h1>

    <form method="POST" class="fields">

        <label>Titel des Themas:</label>
        <input type="text" name="title" maxlength="200" required>

        <label>Dein Beitrag:</label>
        <textarea name="content" required></textarea>

        <button type="submit">Thema erstellen</button>

    </form>

    <br>
    <a href="forum.php" class="zurueck-link">Zurück zur Forumsübersicht</a>
</div>

</body>
</html>