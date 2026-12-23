<?php
  function getAllOuvrages($conn){
    $requete = $conn ->prepare("SELECT * FROM ouvrages");
    $requete -> execute();
    $ouvrage = $requete ->fetchAll(PDO::FETCH_ASSOC);
    return $ouvrage;
  }
?>