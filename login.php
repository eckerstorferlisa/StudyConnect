<?php
session_start();
require "db.php";

$error = "";

// Prüfen, ob das Formular abgeschickt wurde
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    // Benutzer in der Datenbank suchen
    $sql = "SELECT users.*, roles.role_name FROM users
            JOIN roles ON users.role_id = roles.role_id
            WHERE users.email = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Passwort überprüfen
    if ($user && password_verify($password, $user["password_hash"])) {

        // Benutzerdaten in der Session speichern
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role_name"];

        // Zur Forumsübersicht weiterleiten
        header("Location: forum.php");
        exit;
    
    } else {
        $error = "E-Mail-Adresse oder Passwort ist falsch.";
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anmelden - StudyConnect</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/components.css">
</head>

<body>
<?php require "navigation.php"; ?>

<div class="main">

    <h1>Bei StudyConnect anmelden</h1>

    <?php if ($error !== ""): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" class="fields">

        <label>E-Mail-Adresse:</label>
        <input type="email" name="email" required>

        <label>Passwort:</label>
        <input type="password" name="password" required>

        <button type="submit">Anmelden</button>

    </form>
</div>

</body>
</html>