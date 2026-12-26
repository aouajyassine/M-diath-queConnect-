<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/connexion.php";

require_once __DIR__ . "/../functions/ouvrages.php";

$requete = $conn->prepare("SELECT COUNT(*) FROM ouvrages");
$requete->execute();
$totalOuvrages = $requete->fetchColumn();

$requete = $conn->prepare("SELECT COUNT(*) FROM adherents");
$requete->execute();
$totalAdherents = $requete->fetchColumn();

$requete = $conn->prepare("
    SELECT COUNT(*) FROM prets
    WHERE date_retour_effective IS NULL
");
$requete->execute();
$totalEmprunts = $requete->fetchColumn();

$requete = $conn->prepare("SELECT COUNT(*) FROM categories");
$requete->execute();
$totalCategories = $requete->fetchColumn();

$recherche = $_GET['recherche'] ?? "";

$ouvrages = getAllOuvrages($conn , $recherche);

$nom = htmlspecialchars($_SESSION['nom']);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | MédiathèqueConnect</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="bg-[#0D0A16] text-white font-sans">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="hidden lg:flex w-64 flex-col bg-[#120E1D] border-r border-white/[0.06] p-6">

        <!-- Logo -->
        <div class="flex items-center gap-3 mb-12">
            <div class="w-10 h-10 rounded-xl bg-violet-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="white" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                    d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                </svg>
            </div>

            <div>
                <h1 class="font-bold text-base tracking-tight">Médiathèque</h1>
                <p class="text-[10px] tracking-[3px] text-violet-400">CONNECT</p>
            </div>
        </div>

        <!-- Navigation -->
        <div class="mb-4 text-[10px] font-semibold tracking-[2px] text-gray-500 uppercase">
            Navigation
        </div>

        <nav class="space-y-2">

            <a href="dashboard.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-violet-600/15 text-violet-300 border border-violet-500/10">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" rx="1" stroke-width="1.8"/>
                    <rect x="14" y="3" width="7" height="7" rx="1" stroke-width="1.8"/>
                    <rect x="14" y="14" width="7" height="7" rx="1" stroke-width="1.8"/>
                    <rect x="3" y="14" width="7" height="7" rx="1" stroke-width="1.8"/>
                </svg>

                <span class="text-sm font-medium">Dashboard</span>
            </a>

            <a href="ouvrages.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/[0.04] transition">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                    d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                </svg>

                <span class="text-sm">Ouvrages</span>
            </a>

            <a href="adherents.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/[0.04] transition">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                    d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>

                <span class="text-sm">Adhérents</span>
            </a>

            <a href="ajouter_pret.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/[0.04] transition">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                    d="M8 7h12m0 0-3-3m3 3-3 3M16 17H4m0 0 3 3m-3-3 3-3"/>
                </svg>

                <span class="text-sm">Emprunts</span>
            </a>

            <a href="categories.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/[0.04] transition">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                    d="M4 7h16M4 12h16M4 17h16"/>
                </svg>

                <span class="text-sm">Catégories</span>
            </a>

        </nav>

        <!-- Sidebar bottom -->
        <div class="mt-auto pt-6 border-t border-white/[0.06]">

            <a href="../logout.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 transition">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                    d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                </svg>

                <span class="text-sm font-medium">Déconnexion</span>
            </a>

        </div>

    </aside>


    <!-- Main -->
    <main class="flex-1 min-w-0">

        <!-- Topbar -->
        <header class="h-20 px-6 lg:px-10 border-b border-white/[0.06] flex items-center justify-between">

            <div>
                <p class="text-xs text-gray-500">Espace de gestion</p>
                <h2 class="text-lg font-semibold mt-1">Dashboard</h2>
            </div>

            <div class="flex items-center gap-3">

                <div class="hidden sm:block text-right">
                    <p class="text-sm font-medium"><?php echo $nom; ?></p>
                    <p class="text-xs text-gray-500">Utilisateur connecté</p>
                </div>

                <div class="w-10 h-10 rounded-xl bg-violet-600/20 border border-violet-500/20 flex items-center justify-center text-violet-300 font-bold">
                    <?php echo strtoupper(substr($nom, 0, 1)); ?>
                </div>

            </div>

        </header>


        <!-- Content -->
        <div class="p-6 lg:p-10 max-w-[1500px] mx-auto">

            <!-- Welcome -->
            <section class="mb-10">

                <p class="text-violet-400 text-xs font-semibold tracking-[2px] uppercase mb-3">
                    Vue générale
                </p>

                <h1 class="text-3xl md:text-4xl font-bold tracking-tight">
                    Bonjour, <?php echo $nom; ?>
                </h1>

                <p class="text-gray-400 text-sm mt-3">
                    Voici un aperçu de votre médiathèque.
                </p>

            </section>


            <!-- Stats -->
            <section class="mb-10">

                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-semibold text-base">Statistiques générales</h3>
                    <span class="text-xs text-gray-500">Vue globale</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                    <!-- Books -->
                    <div class="bg-[#171222] border border-white/[0.06] rounded-2xl p-6 hover:border-violet-500/30 transition">

                        <div class="flex items-center justify-between mb-6">
                            <p class="text-sm text-gray-400">Total ouvrages</p>

                            <div class="w-10 h-10 rounded-xl bg-violet-500/10 flex items-center justify-center text-violet-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                                </svg>
                            </div>
                        </div>

                        <h4 class="text-3xl font-bold"><?= $totalOuvrages ?></h4>
                        <p class="text-xs text-gray-500 mt-2">Ouvrages enregistrés</p>

                    </div>


                    <!-- Members -->
                    <div class="bg-[#171222] border border-white/[0.06] rounded-2xl p-6 hover:border-violet-500/30 transition">

                        <div class="flex items-center justify-between mb-6">
                            <p class="text-sm text-gray-400">Adhérents</p>

                            <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                            </div>
                        </div>

                        <h4 class="text-3xl font-bold"><?= $totalAdherents ?></h4>
                        <p class="text-xs text-gray-500 mt-2">Membres inscrits</p>

                    </div>


                    <!-- Loans -->
                    <div class="bg-[#171222] border border-white/[0.06] rounded-2xl p-6 hover:border-violet-500/30 transition">

                        <div class="flex items-center justify-between mb-6">
                            <p class="text-sm text-gray-400">Emprunts actifs</p>

                            <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center text-amber-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 7h12m0 0-3-3m3 3-3 3M16 17H4m0 0 3 3m-3-3 3-3"/>
                                </svg>
                            </div>
                        </div>

                        <h4 class="text-3xl font-bold"><?= $totalEmprunts ?></h4>
                        <p class="text-xs text-gray-500 mt-2">Prêts en cours</p>

                    </div>


                    <!-- Categories -->
                    <div class="bg-[#171222] border border-white/[0.06] rounded-2xl p-6 hover:border-violet-500/30 transition">

                        <div class="flex items-center justify-between mb-6">
                            <p class="text-sm text-gray-400">Catégories</p>

                            <div class="w-10 h-10 rounded-xl bg-pink-500/10 flex items-center justify-center text-pink-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 7h16M4 12h16M4 17h16"/>
                                </svg>
                            </div>
                        </div>

                        <h4 class="text-3xl font-bold"><?= $totalCategories ?></h4>
                        <p class="text-xs text-gray-500 mt-2">Catégories disponibles</p>

                    </div>

                </div>

            </section>

            <!-- Main panel -->
             
            <section class="grid grid-cols-1 xl:grid-cols-3 gap-5">

                <div class="xl:col-span-2 bg-[#171222] border border-white/[0.06] rounded-2xl p-7">

                    <p class="text-xs text-violet-400 font-semibold tracking-[2px] uppercase mb-4">
                        MédiathèqueConnect
                    </p>

                    <h3 class="text-2xl font-bold mb-3">
                        Gérez votre médiathèque en toute simplicité.
                    </h3>

                    <p class="text-sm text-gray-400 leading-relaxed max-w-xl">
                        Un espace centralisé pour organiser les ouvrages,
                        suivre les emprunts et gérer les adhérents.
                        Retrouvez toutes vos activités depuis une seule interface.
                    </p>

                    <div class="mt-7 h-1 w-20 rounded-full bg-violet-500"></div>

                </div>


                <div class="bg-[#171222] border border-white/[0.06] rounded-2xl p-7">

                    <h3 class="font-semibold mb-2">Compte utilisateur</h3>

                    <p class="text-sm text-gray-500 mb-6">
                        Informations de votre session actuelle.
                    </p>

                    <div class="flex items-center gap-3 mb-5">

                        <div class="w-11 h-11 rounded-xl bg-violet-600/20 text-violet-300 flex items-center justify-center font-bold">
                            <?php echo strtoupper(substr($nom, 0, 1)); ?>
                        </div>

                        <div>
                            <p class="text-sm font-semibold"><?php echo $nom; ?></p>
                            <p class="text-xs text-gray-500">Session active</p>
                        </div>

                    </div>

                    <div class="border-t border-white/[0.06] pt-4">
                        <div class="flex items-center gap-2 text-xs text-emerald-400">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            Connecté
                        </div>
                    </div>

                </div>

            </section>

            <!-- Affiche des livres -->
            <section class="bg-[#19152A] border border-purple-400/20 rounded-2xl p-6 mt-6">
           <h2 class="text-xl font-bold text-white mb-5"> Liste des ouvrages </h2>
            
<form method="GET" action="" class="flex flex-col sm:flex-row gap-3 mb-6">

    <input type="text" name="recherche" value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>" placeholder="Rechercher par titre ou auteur..." class="w-full bg-[#0D0A16] border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20" >

    <button type="submit" class="px-6 py-3 bg-violet-600 hover:bg-violet-700 rounded-xl text-white font-medium transition"> Rechercher </button>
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
                    </tr>
                </thead>
                <tbody>

                    <?php foreach ($ouvrages as $ouvrage) : ?>

                        <tr class="border-b border-white/5 hover:bg-white/5">

                            <td class="px-4 py-3"> <?= htmlspecialchars($ouvrage['id_ouvrage'], ENT_QUOTES, 'UTF-8') ?> </td>

                            <td class="px-4 py-3 text-white"> <?= htmlspecialchars($ouvrage['titre'], ENT_QUOTES, 'UTF-8') ?> </td>

                            <td class="px-4 py-3"> <?= htmlspecialchars($ouvrage['auteur'], ENT_QUOTES, 'UTF-8') ?> </td>

                            <td class="px-4 py-3"> <?= htmlspecialchars($ouvrage['date_publication'], ENT_QUOTES, 'UTF-8') ?> </td>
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

            <!-- Footer -->
            <footer class="mt-12 pt-6 border-t border-white/[0.06] flex flex-wrap justify-between gap-3 text-xs text-gray-500">

                <p>© 2026 MédiathèqueConnect</p>

                <p>Plateforme de gestion de médiathèque</p>

            </footer>

        </div>

    </main>

</div>

</body>
</html>
