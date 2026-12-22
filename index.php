<?php
require_once __DIR__ . "/config/connexion.php";

// Tester la connexion avec une requête SQL
$requete = $conn->query("SELECT COUNT(*) FROM ouvrages");
$nombreOuvrages = $requete->fetchColumn();
?>