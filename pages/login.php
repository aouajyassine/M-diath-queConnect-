<?php

session_start();

if (isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit;
}

require_once __DIR__ . "/../config/connexion.php";

$erreur = "";

 if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $_POST["email"];
    $password = $_POST["password"];
    $requete = $conn->prepare("SELECT * FROM utilisateurs where email = :email");
    $requete->execute(["email" => $email]);
    $utilisateur = $requete ->fetch(PDO::FETCH_ASSOC);
    
if ($utilisateur && password_verify($password, $utilisateur['password'])) {

    $_SESSION['id'] = $utilisateur['id_utilisateur'];
    $_SESSION['nom'] = $utilisateur['nom'];

    header("Location: dashboard.php");
    exit;
} else {
    $erreur = "Email ou mot de passe incorrect.";
}

 }
?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | MédiathèqueConnect</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        night: "#100D1D",
                        violet: "#8B5CF6",
                        lavender: "#C4B5FD"
                    }
                }
            }
        }
    </script>
</head>

<body class="min-h-screen bg-[#100D1D] text-white flex items-center justify-center p-5">

    <!-- Background decoration -->
    <div class="fixed top-0 left-0 w-80 h-80 bg-purple-700/20 blur-[120px] rounded-full"></div>
    <div class="fixed bottom-0 right-0 w-96 h-96 bg-violet-500/20 blur-[140px] rounded-full"></div>

    <!-- Login container -->
    <main class="relative w-full max-w-md">

        <div class="bg-[#19152A]/90 border border-purple-400/20 rounded-3xl p-8 sm:p-10 shadow-2xl shadow-purple-950/40 backdrop-blur-xl">

            <!-- Logo -->
            <div class="flex justify-center mb-8">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-violet-500 to-purple-800 flex items-center justify-center shadow-lg shadow-purple-600/30">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                        viewBox="0 0 24 24" fill="none" stroke="white"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                        <path d="M9 7h7"/>
                        <path d="M9 11h7"/>
                    </svg>
                </div>
            </div>

            <!-- Heading -->
            <div class="text-center mb-8">
                <p class="text-violet-400 text-xs font-semibold tracking-[0.25em] uppercase mb-3">
                    MédiathèqueConnect
                </p>

                <h1 class="text-3xl font-bold tracking-tight">
                    Bon retour !
                </h1>

                <p class="text-gray-400 text-sm mt-3">
                    Connectez-vous pour accéder à votre espace.
                </p>
            </div>

            <!-- Login form -->
             <?php if (!empty($erreur)) : ?>

              <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl text-sm">
              <?php echo htmlspecialchars($erreur); ?>
              </div>

            <?php endif; ?>
            <form action="" method="POST" class="space-y-5">

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                        Adresse email
                    </label>

                    <div class="relative">
                        <span class="absolute inset-y-0 left-4 flex items-center text-violet-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                        </span>

                        <input type="email" id="email" name="email" placeholder="exemple@email.com" required class="w-full bg-[#100D1D] border border-purple-300/15 rounded-xl py-3.5 pl-12 pr-4 text-sm text-white placeholder-gray-600 outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                </div>
                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">
                        Mot de passe
                    </label>

                    <div class="relative">
                        <span class="absolute inset-y-0 left-4 flex items-center text-violet-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>

                        <input type="password" id="password" name="password" placeholder="••••••••" required class="w-full bg-[#100D1D] border border-purple-300/15 rounded-xl py-3.5 pl-12 pr-4 text-sm text-white placeholder-gray-600 outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" class="w-full bg-gradient-to-r from-violet-600 to-purple-500 hover:from-violet-500 hover:to-purple-400 text-white font-semibold py-3.5 rounded-xl shadow-lg shadow-purple-900/30 transition duration-300 hover:-translate-y-0.5">
                     Se connecter
                    <span class="ml-2">→</span>
                </button>

            </form>

            <!-- Footer -->
            <div class="mt-8 pt-6 border-t border-white/10 text-center">
                <p class="text-xs text-gray-500">
                    © 2026 MédiathèqueConnect.
                    <span class="text-violet-400">Tous droits réservés.</span>
                </p>
            </div>

        </div>

        <p class="text-center text-gray-600 text-xs mt-6 tracking-wide">
            VOTRE ESPACE DE LECTURE, EN UN SEUL ENDROIT.
        </p>

    </main>

</body>
</html>