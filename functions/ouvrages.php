
<?php
function getAllOuvrages($conn, $recherche = "") {
    $requete = $conn->prepare("
        SELECT * FROM ouvrages
        WHERE titre LIKE :recherche
        OR auteur LIKE :recherche
    ");
    $mot = "%" . $recherche . "%";
    $requete->execute([
        "recherche" => $mot
    ]);
    $ouvrages = $requete->fetchAll(PDO::FETCH_ASSOC);

    return $ouvrages;
}
