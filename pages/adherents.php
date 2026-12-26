<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/connexion.php";
require_once __DIR__ . "/../functions/adherents.php";

// Récupérer tous les adhérents
$adherents = getAllAdherents($conn);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des adhérents</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0D0A16] text-white min-h-screen p-6">

    <main class="max-w-6xl mx-auto mt-10">

        <h1 class="text-3xl font-bold mb-2">Gestion des adhérents</h1>

        <p class="text-gray-400 mb-8"> Liste de tous les adhérents de la médiathèque. </p>

        <div class="bg-[#19152A] border border-purple-400/20 rounded-2xl p-6">

            <h2 class="text-xl font-semibold mb-6"> Liste des adhérents </h2>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="text-gray-400 border-b border-white/10">
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Nom</th>
                            <th class="p-4">Prénom</th>
                            <th class="p-4">Email</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($adherents as $adherent) : ?>

                            <tr class="border-b border-white/5 hover:bg-white/5">

                                <td class="p-4">
                                    <?= htmlspecialchars($adherent['id_adherent']) ?>
                                </td>

                                <td class="p-4">
                                    <?= htmlspecialchars($adherent['nom']) ?>
                                </td>

                                <td class="p-4">
                                    <?= htmlspecialchars($adherent['prenom']) ?>
                                </td>

                                <td class="p-4 text-purple-300">
                                    <?= htmlspecialchars($adherent['email']) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <?php if (empty($adherents)) : ?>

                            <tr>
                                <td colspan="4" class="p-6 text-center text-gray-400">
                                    Aucun adhérent trouvé.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <a href="dashboard.php"
           class="inline-block mt-6 text-violet-400 hover:text-violet-300">
            ← Retour au Dashboard
        </a>

    </main>

</body>
</html>
