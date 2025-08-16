<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page non trouvée - CargoTrack Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .primary-color { color: #11009E; }
        .primary-bg { background-color: #11009E; }
        .hover-primary:hover { background-color: #1a0fb8; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include 'components/header.php'; ?>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center">
            <div class="primary-bg p-6 rounded-full w-24 h-24 mx-auto mb-8 flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-white text-3xl"></i>
            </div>
            
            <h1 class="text-6xl font-bold text-gray-900 mb-4">404</h1>
            <h2 class="text-2xl font-semibold text-gray-700 mb-4">Page non trouvée</h2>
            <p class="text-gray-600 mb-8 max-w-md mx-auto">
                Désolé, la page que vous recherchez n'existe pas ou a été déplacée.
            </p>
            
            <div class="space-x-4">
                <a href="?page=dashboard" class="primary-bg hover-primary text-white px-6 py-3 rounded-lg font-medium transition-colors inline-flex items-center space-x-2">
                    <i class="fas fa-home"></i>
                    <span>Retour à l'accueil</span>
                </a>
                <button onclick="history.back()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-6 py-3 rounded-lg font-medium transition-colors inline-flex items-center space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Page précédente</span>
                </button>
            </div>
        </div>
    </main>
</body>
</html>
