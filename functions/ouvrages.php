<?php
  function getAllOuvrages($conn){
    $requete = $conn ->prepare("SELECT * FROM ouvrages");
    $requete -> execute();
    $ouvrage = $requete ->fetchAll();
    return $ouvrage;
  }
?>