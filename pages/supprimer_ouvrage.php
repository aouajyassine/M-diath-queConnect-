<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/connexion.php";

// Récupérer l'ID
$id = $_POST['id_ouvrage'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    header("Location: ouvrages.php");
    exit;
}
    try{

    $conn->beginTransaction();

    // Supprimer les relations avec les catégories
    $requete = $conn->prepare(" DELETE FROM ouvrage_categories WHERE id_ouvrage = :id ");

    $requete->execute([
        "id" => $id
    ]);

    // Supprimer l'ouvrage
    $requete = $conn->prepare(" DELETE FROM ouvrages WHERE id_ouvrage = :id ");

    $requete->execute([
        "id" => $id
    ]);

    $conn->commit();

    header("Location: ouvrages.php?deleted=1");
    exit;

}catch (PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    header("Location: ouvrages.php?error=delete");
    exit;
}

?>