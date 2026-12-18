<?php
session_start();
require "db.php";

// Prüfen, ob der Benutzer angemeldet ist
if (!isset($_SESSION["user_id"])) {
    exit("Du musst angemeldet sein.");
}

// Themen-ID aus dem Formular auslesen
$topicId = filter_input(INPUT_POST, "topic_id", FILTER_VALIDATE_INT);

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

// Prüfen, ob der Benutzer das Thema löschen darf
if (
    $_SESSION["user_id"] != $topic["user_id"] &&
    $_SESSION["role"] != "Administrator" &&
    $_SESSION["role"] != "Moderator"
) {
    exit("Du darfst dieses Thema nicht löschen.");
}

// Antworten zum Thema löschen
$sql = "DELETE FROM posts WHERE topic_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$topicId]);

// Thema löschen
$sql = "DELETE FROM topics WHERE topic_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$topicId]);

// Zur Forumsübersicht weiterleiten
header("Location: forum.php");
exit;
?>