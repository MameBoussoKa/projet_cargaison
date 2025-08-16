<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard </title>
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
     <!-- Header  -->
    <?php include 'components/header.php'; ?>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
         
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2"> Welcome Section</h1>
            <p class="text-gray-600">Vue d'ensemble de vos cargaisons et colis</p>
        </div>

         <!-- Stats Cards  -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Cargaisons</p>
                        <p class="text-2xl font-bold text-gray-900">156</p>
                    </div>
                    <div class="primary-bg p-3 rounded-lg">
                        <i class="fas fa-truck text-white text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                    <span class="text-green-600">+12% ce mois</span>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Colis en Cours</p>
                        <p class="text-2xl font-bold text-gray-900">1,247</p>
                    </div>
                    <div class="bg-blue-500 p-3 rounded-lg">
                        <i class="fas fa-clock text-white text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-blue-600">En transit</span>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Colis Livrés</p>
                        <p class="text-2xl font-bold text-gray-900">3,892</p>
                    </div>
                    <div class="bg-green-500 p-3 rounded-lg">
                        <i class="fas fa-check-circle text-white text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-green-600">Ce mois</span>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">En Retard</p>
                        <p class="text-2xl font-bold text-gray-900">23</p>
                    </div>
                    <div class="bg-red-500 p-3 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-red-600">Attention requise</span>
                </div>
            </div>
        </div>

         <!-- Recent Cargaisons & Quick Actions  -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
             <!-- Recent Cargaisons  -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-semibold text-gray-900">Cargaisons Récentes</h2>
                    <i class="fas fa-chart-bar text-gray-400"></i>
                </div>

                <div class="space-y-4">
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <div class="primary-color">
                                    <i class="fas fa-ship text-lg"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">CRG-001</p>
                                    <p class="text-sm text-gray-500">45 colis</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">En cours</span>
                        </div>
                        <div class="flex items-center space-x-2 text-sm text-gray-600 mb-3">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Douala → Le Havre</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="primary-bg h-2 rounded-full" style="width: 65%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">65% complété</p>
                    </div>

                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <div class="primary-color">
                                    <i class="fas fa-plane text-lg"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">CRG-002</p>
                                    <p class="text-sm text-gray-500">23 colis</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">Arrivé</span>
                        </div>
                        <div class="flex items-center space-x-2 text-sm text-gray-600 mb-3">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Yaoundé → Paris CDG</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: 100%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">100% complété</p>
                    </div>
                </div>
            </div>

             <!-- Quick Actions  -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-semibold text-gray-900">Actions Rapides</h2>
                    <i class="fas fa-users text-gray-400"></i>
                </div>

                <div class="space-y-4">
                    <a href="?page=nouveau-colis" class="w-full p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-colors group block">
                        <div class="flex items-center space-x-3">
                            <div class="primary-bg p-2 rounded-lg group-hover:bg-purple-700">
                                <i class="fas fa-box text-white"></i>
                            </div>
                            <div class="text-left">
                                <p class="font-medium text-gray-900">Nouveau Colis</p>
                                <p class="text-sm text-gray-500">Enregistrer un nouveau colis</p>
                            </div>
                        </div>
                    </a>

                    <a href="?page=nouvelle-cargaison" class="w-full p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-colors group block">
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-500 p-2 rounded-lg group-hover:bg-blue-600">
                                <i class="fas fa-truck text-white"></i>
                            </div>
                            <div class="text-left">
                                <p class="font-medium text-gray-900">Nouvelle Cargaison</p>
                                <p class="text-sm text-gray-500">Créer une nouvelle cargaison</p>
                            </div>
                        </div>
                    </a>

                    <a href="?page=recherche-colis" class="w-full p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-colors group block">
                        <div class="flex items-center space-x-3">
                            <div class="bg-green-500 p-2 rounded-lg group-hover:bg-green-600">
                                <i class="fas fa-search text-white"></i>
                            </div>
                            <div class="text-left">
                                <p class="font-medium text-gray-900">Rechercher Colis</p>
                                <p class="text-sm text-gray-500">Rechercher et gérer les colis</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
