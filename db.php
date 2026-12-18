<?php

// Verbindungsdaten festlegen
$host = "localhost";
$dbname = "studyconnect";
$username = "root";
$password = "";


// Verbindung zur Datenbank herstellen
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

    // Fehlerbehandlung einstellen
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    // Fehlgeschlagene Verbindung; Ausführung beenden und Fehlermeldung ausgeben
    die("Datenbankverbindung fehlgeschlagen: " . $e->getMessage());
}

?>