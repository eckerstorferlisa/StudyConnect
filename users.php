<?php
session_start();
require "db.php";

// Prüfen, ob der Benutzer Administrator ist
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "Administrator") {
    exit("Du hast keine Berechtigung für diese Seite.");
}

// Benutzer aus der Datenbank laden
$sql = "SELECT users.user_id, users.username, users.email, users.role_id, roles.role_name FROM users
        JOIN roles ON users.role_id = roles.role_id
        ORDER BY users.username ASC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Verfügbare Benutzerrollen laden
$sql = "SELECT role_id, role_name FROM roles";
$stmt = $conn->prepare($sql);
$stmt->execute();

$roles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Rollenänderung verarbeiten
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $userId = $_POST["user_id"];
    $roleId = $_POST["role_id"];

    // Verhindern, dass der Administrator seine eigene Rolle ändert
    if ($userId == $_SESSION["user_id"]) {
        exit("Du kannst deine eigene Rolle nicht ändern.");
    }

    // Prüfen, ob die ausgewählte Rolle existiert
    $roleCheck = $conn->prepare("SELECT COUNT(*) FROM roles WHERE role_id = ?");
    $roleCheck->execute([$roleId]);

    if (!$roleCheck->fetchColumn()) {
        exit("Ungültige Benutzerrolle.");
    }

    // Benutzerrolle aktualisieren
    $sql = "UPDATE users SET role_id = ? WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$roleId, $userId]);

    // Seite neu laden
    header("Location: users.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benutzerverwaltung - StudyConnect</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/components.css?v=3">
</head>

<body>
<?php require "navigation.php"; ?>

<div class="main">
    
    <h1>Benutzerverwaltung</h1>
    <p>Hier kannst du alle registrierten Benutzer verwalten.</p>

    <table class="benutzer-tabelle">
        <thead>
            <tr>
                <th>Benutzer-ID</th>
                <th>Benutzername</th>
                <th>E-Mail-Adresse</th>
                <th>Benutzerrolle</th>
                <th>Rolle ändern</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($users as $user): ?>  

            <tr>
                <td><?php echo $user["user_id"]; ?></td>
                <td><?php echo htmlspecialchars($user["username"]); ?></td>
                <td><?php echo htmlspecialchars($user["email"]); ?></td>
                <td><?php echo htmlspecialchars($user["role_name"]); ?></td>
                
                <!-- Auswahlfeld für die Rollen -->
                <td>
                    <form method="POST">
                        <input type="hidden" name="user_id" value="<?php echo $user["user_id"]; ?>">

                        <select name="role_id">
                            <?php foreach ($roles as $role): ?>

                                <option value="<?php echo $role["role_id"]; ?>"
                                    <?php if ($role["role_id"] == $user["role_id"]) echo "selected"; ?>>
                                    <?php echo htmlspecialchars($role["role_name"]); ?>
                                </option>

                            <?php endforeach; ?>
                        </select>

                        <button type="submit" class="rolle-aendern">Speichern</button>
                    </form>
                </td>
            </tr>

        <?php endforeach; ?>
        </tbody>
    </table>

</div>

</body>
</html>