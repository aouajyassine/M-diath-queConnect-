<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/connexion.php";

$requete = $conn->prepare("SELECT * FROM adherents");
$requete->execute();
$adherents = $requete->fetchAll(PDO::FETCH_ASSOC);

// Récupérer la liste des ouvrages
$requete = $conn->prepare("SELECT * FROM ouvrages");
$requete->execute();
$ouvrages = $requete->fetchAll(PDO::FETCH_ASSOC);


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_adherent = $_POST['id_adherent'];
    $id_ouvrage = $_POST['id_ouvrage'];
    $date_emprunt = $_POST['date_emprunt'];
    $date_retour_prevue = $_POST['date_retour_prevue'];

    // Récupérer le prochain ID
     $requeteId = $conn->prepare(" SELECT COALESCE(MAX(id_pret), 0) + 1 FROM prets");

$requeteId->execute();

$id_pret = $requeteId->fetchColumn();

   $requete = $conn->prepare(" INSERT INTO prets ( id_pret, date_emprunt, date_retour_prevue, id_adherent, id_ouvrage)VALUES (
        :id_pret,
        :date_emprunt,
        :date_retour_prevue,
        :id_adherent,
        :id_ouvrage
    )
");

$requete->execute([
    "id_pret" => $id_pret,
    "date_emprunt" => $date_emprunt,
    "date_retour_prevue" => $date_retour_prevue,
    "id_adherent" => $id_adherent,
    "id_ouvrage" => $id_ouvrage
]);


    header("Location: ajouter_pret.php?success=1");
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau prêt</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0D0A16] text-white min-h-screen p-6">

    <main class="max-w-2xl mx-auto mt-10">

        <h1 class="text-3xl font-bold mb-8">Créer un nouveau prêt</h1>

        <form method="POST" action="" class="bg-[#19152A] border border-purple-400/20 rounded-2xl p-6 space-y-6">

            <!-- Sélection de l'adhérent -->
            <div>
                <label class="block mb-2">Adhérent</label>

                <select name="id_adherent" required
                    class="w-full bg-[#0D0A16] border border-white/10 rounded-xl px-4 py-3">

                    <option value="">Choisir un adhérent</option>

                    <?php foreach ($adherents as $adherent) : ?>
                        <option value="<?= $adherent['id_adherent'] ?>">
                            <?= htmlspecialchars($adherent['nom'] . " " . $adherent['prenom'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Sélection de l'ouvrage -->
            <div>
                <label class="block mb-2">Ouvrage</label>

                <select name="id_ouvrage" required
                    class="w-full bg-[#0D0A16] border border-white/10 rounded-xl px-4 py-3">

                    <option value="">Choisir un ouvrage</option>

                    <?php foreach ($ouvrages as $ouvrage) : ?>
                        <option value="<?= $ouvrage['id_ouvrage'] ?>">
                            <?= htmlspecialchars($ouvrage['titre'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

             <div>
             <label class="block mb-2">Date d'emprunt</label>

           <input type="date" name="date_emprunt" required class="w-full bg-[#0D0A16] border border-white/10 rounded-xl px-4 py-3">
             </div>
             
             <div>
            <label class="block mb-2">Date de retour prévue</label>

           <input type="date" name="date_retour_prevue" required class="w-full bg-[#0D0A16] border border-white/10 rounded-xl px-4 py-3">
            </div>

            <button type="submit" class="w-full bg-violet-600 hover:bg-violet-700 rounded-xl py-3 font-medium"> Créer le prêt </button>

            <a href="dashboard.php" class="block text-center text-violet-400 hover:text-violet-300"> Retour au Dashboard  </a>

        </form>

    </main>

</body>
</html>