<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require "db.php";

// Antwort-ID aus der URL auslesen
$postId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// Prüfen, ob eine gültige ID vorhanden ist
if (!$postId) {
    exit("Ungültige Antwort.");
}

// Antwort aus der Datenbank laden
$sql = "SELECT * FROM posts WHERE post_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$postId]);

$post = $stmt->fetch(PDO::FETCH_ASSOC);

// Prüfen, ob die Antwort existiert
if (!$post) {
    exit("Antwort nicht gefunden.");
}

// Prüfen, ob der Benutzer die Antwort bearbeiten darf
if (!isset($_SESSION["user_id"]) || $_SESSION["user_id"] != $post["user_id"]) {
    exit("Du darfst diese Antwort nicht bearbeiten.");
}

// Änderungen speichern
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $content = trim($_POST["content"] ?? "");

    if ($content !== "") {

        $sql = "UPDATE posts SET content = ? WHERE post_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$content, $postId]);

        // Zurück zum entsprechenden Thema weiterleiten
        header("Location: topic.php?id=" . $post["topic_id"]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antwort bearbeiten - StudyConnect</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/components.css">
</head>

<body>
<?php require "navigation.php"; ?>

    <div class="main">

        <h1>Antwort bearbeiten</h1>

        <form method="POST" class="fields">

            <label>Deine Antwort:</label>
            <textarea name="content" required><?php echo htmlspecialchars($post["content"]); ?></textarea>

            <button type="submit" class="speichern">Änderungen speichern</button>

        </form>

        <br>

        <a href="topic.php?id=<?php echo $post["topic_id"]; ?>" class="zurueck-link">Zurück zum Thema</a>
        
    </div>

</body>
</html>