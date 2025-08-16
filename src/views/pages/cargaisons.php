<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Cargaisons - CargoTrack Pro</title>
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
    <?php include 'components/header.php'; ?>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Gestion des Cargaisons</h1>
                <p class="text-gray-600">Gérer et suivre toutes vos cargaisons</p>
            </div>
            <a href="?page=nouvelle-cargaison" class="primary-bg hover-primary text-white px-6 py-3 rounded-lg font-medium transition-colors flex items-center space-x-2">
                <i class="fas fa-plus"></i>
                <span>Nouvelle Cargaison</span>
            </a>
        </div>

         <!-- Filtres  -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 mb-8">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Filtres de Recherche</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Code Cargaison</label>
                    <input type="text" placeholder="CRG-001" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Tous les types</option>
                        <option value="maritime">Maritime</option>
                        <option value="aerienne">Aérienne</option>
                        <option value="routiere">Routière</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Tous les statuts</option>
                        <option value="ouvert">Ouvert</option>
                        <option value="ferme">Fermé</option>
                        <option value="en-cours">En cours</option>
                        <option value="arrive">Arrivé</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button class="primary-bg hover-primary text-white px-6 py-2 rounded-lg font-medium transition-colors w-full">
                        <i class="fas fa-search mr-2"></i>
                        Rechercher
                    </button>
                </div>
            </div>
        </div>

         Liste des Cargaisons 
        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
             <!-- Cargaison 1  -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="primary-bg p-2 rounded-lg">
                            <i class="fas fa-ship text-white"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">CRG-001</h3>
                            <p class="text-sm text-gray-500">Maritime</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">En cours</span>
                </div>

                <div class="space-y-3 mb-4">
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Douala → Le Havre</span>
                    </div>
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <i class="fas fa-box"></i>
                        <span>45 colis • 1,250 kg</span>
                    </div>
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <i class="fas fa-calendar"></i>
                        <span>Départ: 15/01/2024</span>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700">Progression</span>
                        <span class="text-sm font-medium primary-color">65%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="primary-bg h-2 rounded-full" style="width: 65%"></div>
                    </div>
                </div>

                <div class="flex space-x-2">
                    <button class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-eye mr-1"></i>
                        Voir
                    </button>
                    <button class="flex-1 primary-bg hover-primary text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-edit mr-1"></i>
                        Modifier
                    </button>
                </div>
            </div>

             <!-- Cargaison 2  -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="bg-sky-500 p-2 rounded-lg">
                            <i class="fas fa-plane text-white"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">CRG-002</h3>
                            <p class="text-sm text-gray-500">Aérienne</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">Arrivé</span>
                </div>

                <div class="space-y-3 mb-4">
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Yaoundé → Paris CDG</span>
                    </div>
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <i class="fas fa-box"></i>
                        <span>23 colis • 450 kg</span>
                    </div>
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <i class="fas fa-calendar"></i>
                        <span>Départ: 20/01/2024</span>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700">Progression</span>
                        <span class="text-sm font-medium text-green-600">100%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: 100%"></div>
                    </div>
                </div>

                <div class="flex space-x-2">
                    <button class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-eye mr-1"></i>
                        Voir
                    </button>
                    <button class="flex-1 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-archive mr-1"></i>
                        Archiver
                    </button>
                </div>
            </div>

             <!-- Cargaison 3  -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="bg-green-500 p-2 rounded-lg">
                            <i class="fas fa-truck text-white"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">CRG-003</h3>
                            <p class="text-sm text-gray-500">Routière</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">Ouvert</span>
                </div>

                <div class="space-y-3 mb-4">
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Bamenda → Douala</span>
                    </div>
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <i class="fas fa-box"></i>
                        <span>67 colis • 2,100 kg</span>
                    </div>
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <i class="fas fa-calendar"></i>
                        <span>Prévu: 25/01/2024</span>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700">Capacité</span>
                        <span class="text-sm font-medium text-yellow-600">67%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-yellow-500 h-2 rounded-full" style="width: 67%"></div>
                    </div>
                </div>

                <div class="flex space-x-2">
                    <button class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-eye mr-1"></i>
                        Voir
                    </button>
                    <button class="flex-1 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-lock mr-1"></i>
                        Fermer
                    </button>
                </div>
            </div>
        </div>

         <!-- Pagination  -->
        <div class="mt-8 flex justify-center">
            <nav class="flex items-center space-x-2">
                <button class="px-3 py-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="px-3 py-2 primary-bg text-white rounded-lg">1</button>
                <button class="px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">2</button>
                <button class="px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">3</button>
                <button class="px-3 py-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </nav>
        </div>
    </main>
</body>
</html>
