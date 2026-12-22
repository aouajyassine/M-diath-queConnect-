<?php

function getAllAdherents($conn) {
    $requete = $conn->prepare(" SELECT * FROM adherents");
    $requete->execute();
    $adherents = $requete->fetchAll();
    return $adherents;
}

?>