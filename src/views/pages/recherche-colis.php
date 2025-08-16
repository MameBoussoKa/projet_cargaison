<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche de Colis - CargoTrack Pro</title>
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
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Recherche de Colis</h1>
            <p class="text-gray-600">Rechercher et gérer les colis par code</p>
        </div>
<!-- 
         Recherche  -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 mb-8">
            <div class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <label for="search-code" class="block text-sm font-medium text-gray-700 mb-2">Code de Colis</label>
                    <input type="text" id="search-code" placeholder="COL-12345" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition-all">
                </div>
                <div class="flex items-end">
                    <button onclick="rechercherColis()" class="primary-bg hover-primary text-white px-6 py-3 rounded-lg font-medium transition-colors flex items-center space-x-2">
                        <i class="fas fa-search"></i>
                        <span>Rechercher</span>
                    </button>
                </div>
            </div>
        </div>

         <!-- Résultats  -->
        <div id="results" class="hidden">
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-semibold text-gray-900">Détails du Colis</h2>
                    <span class="font-mono text-lg font-bold primary-color" id="result-code"></span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                     <!-- Informations du Colis  -->
                    <div>
                        <h3 class="font-medium text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-box mr-2 primary-color"></i>
                            Informations du Colis
                        </h3>
                        <div class="space-y-3" id="colis-info">
                             Rempli dynamiquement 
                        </div>

                        <h3 class="font-medium text-gray-900 mb-4 mt-6 flex items-center">
                            <i class="fas fa-user mr-2 primary-color"></i>
                            Expéditeur
                        </h3>
                        <div class="space-y-2" id="expediteur-info">
                             Rempli dynamiquement 
                        </div>

                        <h3 class="font-medium text-gray-900 mb-4 mt-6 flex items-center">
                            <i class="fas fa-map-marker-alt mr-2 primary-color"></i>
                            Destinataire
                        </h3>
                        <div class="space-y-2" id="destinataire-info">
                             Rempli dynamiquement 
                        </div>
                    </div>

                     <!-- Actions de Gestion  -->
                    <div>
                        <h3 class="font-medium text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-cogs mr-2 primary-color"></i>
                            Actions de Gestion
                        </h3>

                        <div class="space-y-4">
                             Changer le statut 
                            <div class="border border-gray-200 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 mb-3">Changer le Statut</h4>
                                <div class="flex space-x-2">
                                    <select id="nouveau-statut" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                        <option value="en_attente">En Attente</option>
                                        <option value="en_cours">En Cours</option>
                                        <option value="arrive">Arrivé</option>
                                        <option value="recupere">Récupéré</option>
                                        <option value="perdu">Perdu</option>
                                        <option value="archive">Archivé</option>
                                    </select>
                                    <button onclick="changerStatut()" class="primary-bg hover-primary text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                        Modifier
                                    </button>
                                </div>
                            </div>
<!-- 
                             Actions rapides  -->
                            <div class="border border-gray-200 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 mb-3">Actions Rapides</h4>
                                <div class="space-y-2">
                                    <button onclick="marquerRecupere()" class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center justify-center space-x-2">
                                        <i class="fas fa-check-circle"></i>
                                        <span>Marquer Récupéré</span>
                                    </button>
                                    <button onclick="marquerPerdu()" class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center justify-center space-x-2">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <span>Marquer Perdu</span>
                                    </button>
                                    <button onclick="archiverColis()" class="w-full bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center justify-center space-x-2">
                                        <i class="fas fa-archive"></i>
                                        <span>Archiver Manuellement</span>
                                    </button>
                                </div>
                            </div>

                             <!-- Statut actuel  -->
                            <div class="border border-gray-200 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 mb-3">Statut Actuel</h4>
                                <div class="flex items-center space-x-2">
                                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800" id="statut-actuel">
                                        En cours
                                    </span>
                                    <span class="text-sm text-gray-500" id="derniere-maj">
                                        Mis à jour le 25/01/2024
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

         <!-- Message d'erreur  -->
        <div id="error-message" class="bg-red-50 border border-red-200 rounded-lg p-4 hidden">
            <div class="flex items-center space-x-2">
                <i class="fas fa-exclamation-triangle text-red-600"></i>
                <p class="text-red-800" id="error-text"></p>
            </div>
        </div>
<!-- 
         Demo Info  -->
        <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <div class="flex items-center space-x-2 mb-2">
                <i class="fas fa-info-circle text-blue-600"></i>
                <p class="font-medium text-blue-800">Information</p>
            </div>
            <p class="text-blue-700 text-sm">
                Utilisez le code <span class="font-mono font-bold">COL-12345</span> pour tester la recherche et les actions de gestion.
            </p>
        </div>
    </main>

    <script>
        // Données simulées
        const colisData = {
            'COL-12345': {
                code: 'COL-12345',
                poids: '15 kg',
                typeProduit: 'Électronique',
                prix: '25000 FCFA',
                statut: 'en_cours',
                dateCreation: '2024-01-15',
                expediteur: {
                    nom: 'Jean Dupont',
                    telephone: '+237 6XX XXX XXX',
                    adresse: 'Douala, Cameroun',
                    email: 'jean.dupont@email.com'
                },
                destinataire: {
                    nom: 'Marie Martin',
                    telephone: '+33 6XX XXX XXX',
                    adresse: 'Paris, France',
                    email: 'marie.martin@email.com'
                }
            }
        };

        function rechercherColis() {
            const code = document.getElementById('search-code').value.trim();
            
            if (!code) {
                showError('Veuillez saisir un code de colis');
                return;
            }

            const colis = colisData[code];
            if (colis) {
                afficherResultats(colis);
                hideError();
            } else {
                showError('Code de colis introuvable');
                hideResults();
            }
        }

        function afficherResultats(colis) {
            document.getElementById('results').classList.remove('hidden');
            document.getElementById('result-code').textContent = colis.code;

            // Informations du colis
            document.getElementById('colis-info').innerHTML = `
                <div class="flex justify-between">
                    <span class="text-gray-600">Poids:</span>
                    <span class="font-medium">${colis.poids}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Type de Produit:</span>
                    <span class="font-medium">${colis.typeProduit}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Prix:</span>
                    <span class="font-medium">${colis.prix}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Date de Création:</span>
                    <span class="font-medium">${new Date(colis.dateCreation).toLocaleDateString('fr-FR')}</span>
                </div>
            `;

            // Expéditeur
            document.getElementById('expediteur-info').innerHTML = `
                <div class="text-sm text-gray-600">
                    <p><span class="font-medium">Nom:</span> ${colis.expediteur.nom}</p>
                    <p><span class="font-medium">Téléphone:</span> ${colis.expediteur.telephone}</p>
                    <p><span class="font-medium">Email:</span> ${colis.expediteur.email}</p>
                    <p><span class="font-medium">Adresse:</span> ${colis.expediteur.adresse}</p>
                </div>
            `;

            // Destinataire
            document.getElementById('destinataire-info').innerHTML = `
                <div class="text-sm text-gray-600">
                    <p><span class="font-medium">Nom:</span> ${colis.destinataire.nom}</p>
                    <p><span class="font-medium">Téléphone:</span> ${colis.destinataire.telephone}</p>
                    <p><span class="font-medium">Email:</span> ${colis.destinataire.email}</p>
                    <p><span class="font-medium">Adresse:</span> ${colis.destinataire.adresse}</p>
                </div>
            `;

            // Statut actuel
            const statutLabels = {
                'en_attente': 'En Attente',
                'en_cours': 'En Cours',
                'arrive': 'Arrivé',
                'recupere': 'Récupéré',
                'perdu': 'Perdu',
                'archive': 'Archivé'
            };

            document.getElementById('statut-actuel').textContent = statutLabels[colis.statut];
            document.getElementById('nouveau-statut').value = colis.statut;
        }

        function changerStatut() {
            const nouveauStatut = document.getElementById('nouveau-statut').value;
            const statutLabels = {
                'en_attente': 'En Attente',
                'en_cours': 'En Cours',
                'arrive': 'Arrivé',
                'recupere': 'Récupéré',
                'perdu': 'Perdu',
                'archive': 'Archivé'
            };

            document.getElementById('statut-actuel').textContent = statutLabels[nouveauStatut];
            document.getElementById('derniere-maj').textContent = `Mis à jour le ${new Date().toLocaleDateString('fr-FR')}`;
            
            alert(`Statut changé vers: ${statutLabels[nouveauStatut]}`);
        }

        function marquerRecupere() {
            document.getElementById('nouveau-statut').value = 'recupere';
            changerStatut();
        }

        function marquerPerdu() {
            if (confirm('Êtes-vous sûr de vouloir marquer ce colis comme perdu ?')) {
                document.getElementById('nouveau-statut').value = 'perdu';
                changerStatut();
            }
        }

        function archiverColis() {
            if (confirm('Êtes-vous sûr de vouloir archiver ce colis manuellement ?')) {
                document.getElementById('nouveau-statut').value = 'archive';
                changerStatut();
            }
        }

        function showError(message) {
            document.getElementById('error-text').textContent = message;
            document.getElementById('error-message').classList.remove('hidden');
        }

        function hideError() {
            document.getElementById('error-message').classList.add('hidden');
        }

        function hideResults() {
            document.getElementById('results').classList.add('hidden');
        }

        // Recherche avec Enter
        document.getElementById('search-code').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                rechercherColis();
            }
        });
    </script>
</body>
</html>
