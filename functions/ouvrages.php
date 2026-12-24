<?php
  function getAllOuvrages($conn,$recherche = ""){
    $requete = $conn ->prepare("SELECT * FROM ouvrages WHERE titre LIKE :recherche OR auteur LIKE :recherche");
    $mot = "%" . $recherche . "%";
    $requete->execute(["recherche" => $mot]);
    $ouvrage = $requete ->fetchAll(PDO::FETCH_ASSOC);
    return $ouvrage;
  }
?>