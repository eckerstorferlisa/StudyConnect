<?php
session_start();
require "db.php";

// Prüfen, ob der Benutzer angemeldet ist
if (!isset($_SESSION["user_id"])) {
    exit("Du musst angemeldet sein.");
}

// Antwort-ID aus dem Formular auslesen
$postId = filter_input(INPUT_POST, "post_id", FILTER_VALIDATE_INT);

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

// Prüfen, ob der Benutzer die Antwort löschen darf
if ($_SESSION["user_id"] != $post["user_id"]
    && $_SESSION["role"] != "Moderator"
    && $_SESSION["role"] != "Administrator"
) {
    exit("Du darfst diese Antwort nicht löschen.");
}

// Antwort löschen
$sql = "DELETE FROM posts WHERE post_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$postId]);

// Zurück zum entsprechenden Thema weiterleiten
header("Location: topic.php?id=" . $post["topic_id"]);
exit;

?>