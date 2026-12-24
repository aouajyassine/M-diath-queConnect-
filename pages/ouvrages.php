<?php

function getAllOuvrages($conn,$recherche = ""){
    $requete = $conn->prepare("SELECT * FROM ouvrages WHERE title LIKE :recherche OR auteur LIKE :recherche");
    $requete->execute([])
}