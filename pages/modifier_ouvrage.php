<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/connexion.php";

// Récupérer l'ID de l'ouvrage
$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    header("Location: ouvrages.php");
    exit;
}

$requete = $conn->prepare(" SELECT * FROM ouvrages WHERE id_ouvrage = :id");

$requete->execute([
    "id" => $id
]);

$ouvrage = $requete->fetch(PDO::FETCH_ASSOC);

// Vérifier si l'ouvrage existe
if (!$ouvrage) {
    header("Location: ouvrages.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $date_publication = $_POST['date_publication'];

    // Vérifier les champs obligatoires
    if (empty($titre) || empty($auteur) || empty($date_publication)) {

        $messageErreur = "Veuillez remplir tous les champs.";

    } else {

        // Modifier l'ouvrage
        $requete = $conn->prepare(" UPDATE ouvrages SET titre = :titre, auteur = :auteur, date_publication = :date WHERE id_ouvrage = :id");

        $requete->execute([ "titre" => $titre, "auteur" => $auteur, "date" => $date_publication, "id" => $id]);

        header("Location: ouvrages.php?modified=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un ouvrage</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0D0A16] text-white min-h-screen p-6">

    <div class="max-w-2xl mx-auto">

        <h1 class="text-3xl font-bold mb-6"> Modifier un ouvrage </h1>

        <a href="ouvrages.php" class="inline-block mb-6 text-purple-400 hover:text-purple-300"> ← Retour aux ouvrages </a>

        <form method="POST" action="" class="bg-[#19152A] border border-purple-400/20 rounded-2xl p-6 space-y-6">

            <div>
                <label class="block mb-2">Titre</label>

                <input type="text" name="titre" value="<?= htmlspecialchars($ouvrage['titre'], ENT_QUOTES, 'UTF-8') ?>" required class="w-full bg-[#0D0A16] border border-white/10 rounded-xl px-4 py-3">
            </div>

            <div>
                <label class="block mb-2">Auteur</label>

                <input
                    type="text" name="auteur" value="<?= htmlspecialchars($ouvrage['auteur'], ENT_QUOTES, 'UTF-8') ?>" required class="w-full bg-[#0D0A16] border border-white/10 rounded-xl px-4 py-3">
            </div>

            <div>
                <label class="block mb-2">Date de publication</label>

                <input type="date" name="date_publication" value="<?= htmlspecialchars($ouvrage['date_publication'], ENT_QUOTES, 'UTF-8') ?>" required class="w-full bg-[#0D0A16] border border-white/10 rounded-xl px-4 py-3">
            </div>

            <button type="submit" class="w-full bg-violet-600 hover:bg-violet-700 rounded-xl py-3 font-semibold transition" >Enregistrer les modifications
            </button>

        </form>

    </div>

</body>
</html>