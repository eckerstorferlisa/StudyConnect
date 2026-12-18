<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require "db.php";

// Themen-ID aus der URL auslesen
$topicId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// Prüfen, ob eine gültige ID vorhanden ist
if (!$topicId) {
    exit("Ungültiges Thema.");
}

// Passendes Thema aus der Datenbank laden
$sql = "SELECT topics.*, users.username FROM topics 
        JOIN users ON topics.user_id = users.user_id 
        WHERE topics.topic_id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$topicId]);

$topic = $stmt->fetch(PDO::FETCH_ASSOC);

// Prüfen, ob das Thema existiert
if (!$topic) {
    exit("Thema nicht gefunden.");
}

// Neue Antwort speichern
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SESSION["user_id"])) {

    $content = trim($_POST["content"] ?? "");

    if ($content !== "") {

        $sql = "INSERT INTO posts (topic_id, user_id, content) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$topicId, $_SESSION["user_id"], $content]);

        // Zurück zum entsprechenden Thema weiterleiten
        header("Location: topic.php?id=" . $topicId);
        exit;
    }
}


// Antworten aus der Datenbank laden
$sql = "SELECT posts.*, users.username FROM posts
        JOIN users ON posts.user_id = users.user_id 
        WHERE posts.topic_id = ?
        ORDER BY posts.created_at ASC";

$stmt = $conn->prepare($sql);
$stmt->execute([$topicId]);

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($topic["title"]); ?> - StudyConnect</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/components.css?v=2">
</head>

<body>
<?php require "navigation.php"; ?>

<div class="main">

    <h1>
        <?php echo htmlspecialchars($topic["title"]); ?>
    </h1>

    <p>
        <?php echo nl2br(htmlspecialchars($topic["content"])); ?>
    </p>

    <p class="ersteller">
        Erstellt von: <?php echo htmlspecialchars($topic["username"]); ?>
    </p>

    
    <div class="thema-aktionen">

        <!-- Thema bearbeiten: Ersteller und Administrator -->
        <?php if (isset($_SESSION["user_id"]) && (
                $_SESSION["user_id"] == $topic["user_id"] ||
                $_SESSION["role"] == "Administrator"
            )): ?>
            
            <a class="thema-bearbeiten" href="edit_topic.php?id=<?php echo $topic["topic_id"]; ?>">
                Thema bearbeiten
            </a>

        <?php endif; ?>


        <!-- Thema löschen: Ersteller, Moderator und Administrator -->
        <?php if (isset($_SESSION["user_id"]) && (
                $_SESSION["user_id"] == $topic["user_id"] ||
                $_SESSION["role"] == "Moderator" ||
                $_SESSION["role"] == "Administrator"
            )): ?>

            <form method="POST" action="delete_topic.php"
                    onsubmit="return confirm('Möchtest du dieses Thema wirklich löschen?');">

                <input type="hidden" name="topic_id" value="<?php echo $topic["topic_id"]; ?>">

                <button type="submit" class="thema-loeschen">Thema löschen</button>
            </form>

        <?php endif; ?>
    
    </div>


<!-- Antworten zum Thema anzeigen -->
<h2>Antworten</h2>

<?php if (count($posts) > 0): ?>
    <?php foreach ($posts as $post): ?>

    <div class="thema">

        <p>
            <?php echo nl2br(htmlspecialchars($post["content"])); ?>
        </p>

        <p class="ersteller">
            Antwort von: <?php echo htmlspecialchars($post["username"]); ?>
        </p>


        <div class="antwort-aktionen">

            <!-- Antwort bearbeiten: Ersteller -->
            <?php if (isset($_SESSION["user_id"]) && $_SESSION["user_id"] == $post["user_id"]): ?>

                <a class="antwort-bearbeiten" href="edit_post.php?id=<?php echo $post["post_id"]; ?>">
                    Antwort bearbeiten
                </a> 
                |
            <?php endif; ?>

       

            <!-- Antwort löschen: Ersteller, Moderator und Administrator -->
            <?php if (isset($_SESSION["user_id"]) && (
                $_SESSION["user_id"] == $post["user_id"] ||
                $_SESSION["role"] == "Moderator" ||
                $_SESSION["role"] == "Administrator"
            )): ?>

                    <form method="POST" action="delete_post.php"
                        onsubmit="return confirm('Möchtest du diese Antwort wirklich löschen?');" class="loeschen-form">

                        <input type="hidden" name="post_id" value="<?php echo $post["post_id"]; ?>">

                        <button type="submit" class="antwort-loeschen">Antwort löschen</button>
                    </form>

            <?php endif; ?>
        </div>

    </div>

    <?php endforeach; ?>

<?php else: ?>
    <p>Noch keine Antworten vorhanden.</p>
<?php endif; ?>


<!-- Antwortformular für angemeldete Benutzer anzeigen -->
<?php if (isset($_SESSION["user_id"])): ?>

    <h2>Deine Antwort</h2>

    <form method="POST" class="fields">
        <textarea name="content" required></textarea>
        <button type="submit" class="speichern">Antwort senden</button>
    </form>

<?php else: ?>
    <p>Bitte melde dich an, um eine Antwort zu schreiben.</p>
<?php endif; ?>


    <br>
    <a href="forum.php" class="zurueck-link">Zurück zur Forumsübersicht</a>

</div>

</body>
</html>