<?php
session_start();
require "db.php";

$error = "";

// Prüfen, ob das Formular abgeschickt wurde
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    
    // Passwort-Hash erzeugen
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // ID der Standardrolle "Nutzer" aus der Datenbank auslesen
    $roleQuery = $conn->prepare(
        "SELECT role_id FROM roles WHERE role_name = ?"
    );

    $roleQuery->execute(["Nutzer"]);
    $roleId = $roleQuery->fetchColumn();

    // Benutzer in der Datenbank speichern
    $sql = "INSERT INTO users (role_id, username, email, password_hash) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    try {
        $stmt->execute([$roleId, $username, $email, $passwordHash]);

        // Zur Bestätigungsseite weiterleiten
        header("Location: register_success.php");
        exit;

    } catch (PDOException $e) {
        $error = "Benutzername oder E-Mail-Adresse ist bereits vergeben.";
    }  
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrierung - StudyConnect</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/components.css">
</head>

<body>
<?php require "navigation.php"; ?>

<div class="main">

    <h1>Registrierung bei StudyConnect</h1>

    <?php if ($error !== ""): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" class="fields">

        <label>Benutzername:</label>
        <input type="text" name="username" maxlength="50" required>

        <label>E-Mail-Adresse:</label>
        <input type="email" name="email" maxlength="100" required>

        <label>Passwort:</label>
        <input type="password" name="password" required>

        <button type="submit">Registrieren</button>

    </form>
</div>

</body>
</html>