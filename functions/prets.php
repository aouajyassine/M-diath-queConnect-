<?php

function getAllPrets($conn) {

    $requete = $conn->prepare("SELECT * FROM prets");

    $requete->execute();

    $prets = $requete->fetchAll();
    
    return $prets;
}

?>