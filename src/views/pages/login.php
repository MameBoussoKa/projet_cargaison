<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - CargoTrack Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .primary-color { color: #11009E; }
        .primary-bg { background-color: #11009E; }
        .primary-border { border-color: #11009E; }
        .hover-primary:hover { background-color: #1a0fb8; }
        .gradient-bg {
            background: linear-gradient(135deg, #11009E 0%, #1a0fb8 100%);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <!-- Logo et Titre -->
        <div class="text-center mb-8">
            <div class="bg-white p-4 rounded-full w-20 h-20 mx-auto mb-4 flex items-center justify-center shadow-lg">
                <i class="fas fa-box primary-color text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">GP du Monde</h1>
            <p class="text-blue-100">Connexion Gestionnaire</p>
        </div>

        <!-- Formulaire de Connexion -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Se Connecter</h2>
            
            <?php if (isset($_SESSION['login_error'])): ?>
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                        <p class="text-red-800"><?php echo $_SESSION['login_error']; unset($_SESSION['login_error']); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="?page=login" class="space-y-6">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user mr-2"></i>
                        Nom d'utilisateur
                    </label>
                    <input type="text" id="username" name="username" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition-all"
                           placeholder="Entrez votre nom d'utilisateur">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2"></i>
                        Mot de passe
                    </label>
                    <input type="password" id="password" name="password" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition-all"
                           placeholder="Entrez votre mot de passe">
                </div>

                <button type="submit" class="w-full primary-bg hover-primary text-white py-3 rounded-lg font-medium transition-colors flex items-center justify-center space-x-2">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Se Connecter</span>
                </button>
            </form>

            <!-- Informations de Test -->
            <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex items-center space-x-2 mb-2">
                    <i class="fas fa-info-circle text-blue-600"></i>
                    <p class="font-medium text-blue-800">Compte de test</p>
                </div>
                <div class="text-blue-700 text-sm space-y-1">
                    <p><strong>Utilisateur:</strong> <code class="bg-blue-100 px-1 rounded">admin</code></p>
                    <p><strong>Mot de passe:</strong> <code class="bg-blue-100 px-1 rounded">admin123</code></p>
                </div>
            </div>

            <!-- Retour à l'accueil -->
            <div class="mt-6 text-center">
                <a href="?page=accueil" class="text-gray-600 hover:text-gray-800 transition-colors flex items-center justify-center space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Retour au suivi de colis</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
