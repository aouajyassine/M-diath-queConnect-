<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/connexion.php";

$requete = $conn->prepare("SELECT * FROM categories");
$requete->execute();
$categories = $requete->fetchAll(PDO::FETCH_ASSOC);

$messageErreur = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $date_publication = $_POST['date_publication'];

    $categoriesChoisies = $_POST['categories'] ?? [];

    // Validation du titre
$titreValide = filter_var( $titre, FILTER_VALIDATE_REGEXP, [ "options" => [ "regexp" => "/^[\p{L}\p{M}0-9\s'’.,:;!?()\-]+$/u" ] ]);

// Validation d'auteur
$auteurValide = filter_var( $auteur, FILTER_VALIDATE_REGEXP, [ "options" => [ "regexp" => "/^[\p{L}\p{M}\s'’.-]+$/u" ] ]);

// Validation de la date
$dateValide = filter_var( $date_publication, FILTER_VALIDATE_REGEXP, [ "options" => [ "regexp" => "/^\d{4}-\d{2}-\d{2}$/" ]]);

// Vérifier si la date existe réellement
$dateValide = $dateValide && DateTime::createFromFormat('!Y-m-d', $date_publication) !== false && DateTime::createFromFormat('!Y-m-d', $date_publication)->format('Y-m-d') === $date_publication;

    // Vérifier les champs obligatoires
 if ( empty($titre) || empty($auteur) || empty($date_publication) || empty($categoriesChoisies) ||$titreValide === false || $auteurValide === false || $dateValide === false) { 
    $messageErreur = "Veuillez saisir des informations valides.";
    } else {

        try {

            $conn->beginTransaction();

            // Récupérer le dernier ID
            $requeteId = $conn->query("SELECT MAX(id_ouvrage) AS dernier_id FROM ouvrages");
            $resultatId = $requeteId->fetch(PDO::FETCH_ASSOC);

            $id_ouvrage = (int) $resultatId['dernier_id'] + 1;

            $requete = $conn->prepare(" INSERT INTO ouvrages (id_ouvrage, titre, auteur, date_publication) VALUES (:id, :titre, :auteur, :date)");

            $requete->execute([ "id" => $id_ouvrage, "titre" => $titre, "auteur" => $auteur, "date" => $date_publication ]);

            $requeteCategorie = $conn->prepare(" INSERT INTO ouvrage_categories (id_ouvrage, id_categorie) VALUES (:id_ouvrage, :id_categorie)");

            foreach ($categoriesChoisies as $id_categorie) {
                $requeteCategorie->execute([ "id_ouvrage" => $id_ouvrage, "id_categorie" => $id_categorie ]);
            }

            // Valider la transaction
            $conn->commit();

            header("Location: ouvrages.php?success=1");
            exit;

        } catch (PDOException $e) {

            $conn->rollBack();
            $messageErreur = "Erreur lors de l'ajout de l'ouvrage.";

        }
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un ouvrage</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0D0A16] text-white min-h-screen p-6">

    <div class="max-w-2xl mx-auto">

        <h1 class="text-3xl font-bold mb-8">
            Ajouter un ouvrage
        </h1>
         <?php if (!empty($messageErreur)) : ?>
         <p class="text-red-400 mb-4"> <?= htmlspecialchars($messageErreur, ENT_QUOTES, 'UTF-8') ?> </p>
        <?php endif; ?>
        <form method="POST" action="" class="bg-[#19152A] border border-purple-400/20 rounded-2xl p-6 space-y-6">

            <!-- Titre -->
            <div>
                <label class="block mb-2">Titre</label>
                <input type="text" name="titre" required class="w-full bg-[#0D0A16] border border-white/10 rounded-xl px-4 py-3 outline-none" placeholder="Titre du livre">
            </div>

            <!-- Auteur -->
            <div>
                <label class="block mb-2">Auteur</label>
                <input
                    type="text"
                    name="auteur"
                    required
                    class="w-full bg-[#0D0A16] border border-white/10 rounded-xl px-4 py-3 outline-none"
                    placeholder="Nom de l'auteur"
                >
            </div>

            <!-- Date de publication -->
            <div>
                <label class="block mb-2">Date de publication</label>
                <input type="date" name="date_publication" required class="w-full bg-[#0D0A16] border border-white/10 rounded-xl px-4 py-3 outline-none">
            </div>

            <!-- Catégories -->
            <div>
                <label class="block mb-3">Catégories</label>

                <?php foreach ($categories as $categorie) : ?>

                    <div class="flex items-center gap-3 mb-3">

                        <input type="checkbox" name="categories[]" value="<?= $categorie['id_categorie'] ?>" >

                        <span>
                            <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

            <button type="submit" class="w-full bg-violet-600 hover:bg-violet-700 rounded-xl py-3 font-semibold transition"> Enregistrer </button>
                 <a href="ouvrages.php"
                class="inline-block mb-6 text-purple-400 hover:text-purple-300 transition">
                ← Retour aux ouvrages
    </a>
        </form>

    </div>



</body>
</html>
