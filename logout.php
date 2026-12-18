<?php

// Session starten
session_start();

// Alle Session-Variablen löschen
session_unset();

// Session beenden
session_destroy();

// Zur Startseite weiterleiten
header("Location: index.php");
exit;

?>