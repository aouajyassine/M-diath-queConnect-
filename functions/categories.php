<?php

function getAllCategories($conn) {

    $requete = $conn->prepare("SELECT * FROM categories ORDER BY id_categorie DESC");

    $requete->execute();

    $categories = $requete->fetchAll(PDO::FETCH_ASSOC);

    return $categories;
}