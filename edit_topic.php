<?php
session_start();
require "db.php";

// Themen-ID aus der URL auslesen
$topicId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// Prüfen, ob eine gültige ID vorhanden ist
if (!$topicId) {
    exit("Ungültiges Thema.");
}

// Thema aus der Datenbank laden
$sql = "SELECT * FROM topics WHERE topic_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$topicId]);

$topic = $stmt->fetch(PDO::FETCH_ASSOC);

// Prüfen, ob das Thema existiert
if (!$topic) {
    exit("Thema nicht gefunden.");
}

// Prüfen, ob der Benutzer das Thema bearbeiten darf
if (!isset($_SESSION["user_id"]) || (
        $_SESSION["user_id"] != $topic["user_id"] &&
        $_SESSION["role"] != "Administrator"
    )) {
    exit("Du darfst dieses Thema nicht bearbeiten.");
}

// Änderungen speichern
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title !== "" && $content !== "") {

        $sql = "UPDATE topics SET title = ?, content = ? WHERE topic_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$title, $content, $topicId]);

        // Zurück zum entsprechenden Thema weiterleiten
        header("Location: topic.php?id=" . $topicId);
        exit;
    }
}
?>


<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thema bearbeiten - StudyConnect</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/components.css">
</head>

<body>
<?php require "navigation.php"; ?>

<div class="main">

    <h1>Thema bearbeiten</h1>

    <form method="POST" class="fields">

        <label>Titel des Themas:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($topic["title"]); ?>" maxlength="200" required>

        <label>Inhalt:</label>
        <textarea name="content" required><?php echo htmlspecialchars($topic["content"]); ?></textarea>

        <button type="submit" class="speichern">Änderungen speichern</button>

    </form>
</div>

</body>
</html>