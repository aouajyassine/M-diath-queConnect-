<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/connexion.php";
require_once __DIR__ . "/../functions/ouvrages.php";

$recherche = $_GET['recherche'] ?? "";

$ouvrages = getAllOuvrages($conn, $recherche);

$nom = htmlspecialchars($_SESSION['nom'], ENT_QUOTES, 'UTF-8');

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ouvrages | MédiathèqueConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0D0A16] text-white">

    <main class="max-w-7xl mx-auto p-6 lg:p-10">

        <header class="flex flex-wrap items-center justify-between gap-4 mb-10">
            <div>
                <p class="text-sm text-gray-400">Bienvenue, <?= $nom ?></p>
                <h1 class="text-3xl font-bold mt-2">Gestion des ouvrages</h1>
            </div>

            <a href="ajouter_ouvrage.php" class="px-5 py-3 bg-violet-600 hover:bg-violet-700 rounded-xl font-medium transition">+ Ajouter un ouvrage </a>
        </header>
         
        <?php if (isset($_GET['success'])) : ?>

         <div id="message-success" class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-xl mb-6"> Ouvrage ajouté avec succès !
         </div>

    <script>
        setTimeout(function() {
            document.getElementById('message-success').remove();
        }, 3000);
    </script>
    <?php endif; ?>
     <!-- Message de modification d'ouvreage -->
         <?php if (isset($_GET['modified'])) : ?>

    <div id="message-modified" class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-xl mb-6">Ouvrage modifié avec succès !
    </div>

    <script>
        setTimeout(function() {
            document.getElementById('message-modified').remove();
        }, 3000);
    </script>

       <?php endif; ?>

       <!-- Message de suppression -->
        <?php if (isset($_GET['deleted'])) : ?>

            <div id="message-deleted" class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-xl mb-6">  Ouvrage supprimé avec succès !
            </div>
            <script>
                setTimeout(function() {
                    document.getElementById('message-deleted').remove();
                }, 3000);
            </script>

        <?php endif; ?>

        <!-- Liste des ouvrages -->
        <section class="bg-[#19152A] border border-purple-400/20 rounded-2xl p-6">

            <h2 class="text-xl font-bold mb-5">Liste des ouvrages</h2>

            <form method="GET" action="" class="flex flex-col sm:flex-row gap-3 mb-6">

                <input type="text" name="recherche" value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>" placeholder="Rechercher par titre ou auteur..." class="w-full bg-[#0D0A16] border border-white/10 rounded-xl px-4 py-3 text-white" >

                <button type="submit" class="px-6 py-3 bg-violet-600 hover:bg-violet-700 rounded-xl font-medium"> Rechercher </button>

            </form>

            <?php if (!empty($ouvrages)) : ?>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left text-gray-300">

                        <thead class="text-xs uppercase text-violet-400 border-b border-white/10">
                            <tr>
                                <th class="px-4 py-3">ID</th>
                                <th class="px-4 py-3">Titre</th>
                                <th class="px-4 py-3">Auteur</th>
                                <th class="px-4 py-3">Date de publication</th>
                                <th class="px-4 py-3">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($ouvrages as $ouvrage) : ?>

                                <tr class="border-b border-white/5 hover:bg-white/5">
                                    

                                    <td class="px-4 py-3">
                                        <?= htmlspecialchars($ouvrage['id_ouvrage'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td class="px-4 py-3 text-white">
                                        <?= htmlspecialchars($ouvrage['titre'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td class="px-4 py-3">
                                        <?= htmlspecialchars($ouvrage['auteur'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td class="px-4 py-3">
                                        <?= htmlspecialchars($ouvrage['date_publication'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td class="px-4 py-3"> <a href="modifier_ouvrage.php?id=<?= $ouvrage['id_ouvrage'] ?>" class="text-purple-400 hover:text-purple-300"> Modifier </a>
                                    <form method="POST" action="supprimer_ouvrage.php" onsubmit="return confirm('Voulez-vous vraiment supprimer cet ouvrage ?');"class="inline-block ml-3">
                                     <input type="hidden" name="id_ouvrage" value="<?= $ouvrage['id_ouvrage'] ?>">
                                     <button type="submit" class="text-red-400 hover:text-red-300"> Supprimer </button>
                                    </form>
                                    </td>

                                </tr>
                                
                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else : ?>

                <p class="text-gray-400 text-sm mt-4">

                    <?php if (!empty($recherche)) : ?>

                        Aucun ouvrage ne correspond à votre recherche :
                        <strong class="text-violet-400">
                            <?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>
                        </strong>

                    <?php else : ?>
                        Aucun ouvrage disponible.
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </section>
        <a href="dashboard.php" class="inline-block mt-6 text-violet-400 hover:text-violet-300">
            ← Retour au Dashboard
        </a>
    </main>
</body>
</html>
