<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi de Colis - CargoTrack Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .primary-color { color: #11009E; }
        .primary-bg { background-color: #11009E; }
        .primary-border { border-color: #11009E; }
        .hover-primary:hover { background-color: #1a0fb8; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header Simple -->
    <header class="bg-white shadow-lg border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="?page=accueil" class="flex items-center space-x-3">
                    <div class="primary-bg p-2 rounded-lg">
                        <i class="fas fa-box text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold primary-color">CargoTrack</h1>
                        <p class="text-xs text-gray-500">Pro</p>
                    </div>
                </a>

                <!-- Bouton de connexion -->
                <div>
                    <a href="?page=login" class="primary-bg hover-primary text-white px-6 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Connexion</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenu identique à la page suivi normale mais sans le header complet -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header Section -->
        <div class="text-center mb-8">
            <div class="primary-bg p-4 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-search text-white text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Suivi de Colis</h1>
            <p class="text-gray-600">Entrez votre code de colis pour suivre son état d'avancement</p>
        </div>

        <!-- Le reste du contenu est identique à la page suivi normale -->
        <!-- ... (copier le contenu de la section de recherche et résultats de la page accueil.php) ... -->
    </main>
</body>
</html>
