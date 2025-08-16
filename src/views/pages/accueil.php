<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CargoTrack Pro - Suivi de Colis</title>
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
<body class="bg-gray-50">
    <!-- Header Simple -->
    <header class="bg-white shadow-lg border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <!-- <div class="primary-bg p-2 rounded-lg">
                        <i class="fas fa-box text-white text-lg"></i>
                    </div> -->
                    <div>
                        <h1 class="text-xl font-bold primary-color">GP du monde</h1>
                        <!-- <p class="text-xs text-gray-500">Pro</p> -->
                    </div>
                </div>

                <!-- Bouton de connexion -->
                <div>
                    <a href="?page=login" class="primary-bg hover-primary text-white px-6 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Connexion Gestionnaire</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="gradient-bg text-white py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-white bg-opacity-20 p-6 rounded-full w-24 h-24 mx-auto mb-8 flex items-center justify-center">
                <i class="fas fa-search text-4xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-6">
                Suivez vos Colis en Temps Réel
            </h1>
            <p class="text-xl mb-8 text-blue-100">
                Entrez votre code de colis pour connaître sa position exacte et son état d'avancement
            </p>
        </div>
    </section>

    <!-- Section de Suivi -->
    <section class="py-16 -mt-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Carte de Recherche -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 mb-12">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Suivi de Colis</h2>
                    <p class="text-gray-600">Saisissez votre code de colis pour le suivre</p>
                </div>

                <form id="searchForm" class="flex flex-col sm:flex-row gap-4 mb-6">
                    <div class="flex-1">
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Code de Colis</label>
                        <input type="text" id="code" name="code" placeholder="Ex: COL-12345" 
                               class="w-full px-6 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition-all text-lg">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="primary-bg hover-primary text-white px-8 py-4 rounded-xl font-medium transition-colors flex items-center space-x-2 text-lg">
                            <i class="fas fa-search"></i>
                            <span>Rechercher</span>
                        </button>
                    </div>
                </form>

                <div id="error-message" class="p-4 bg-red-50 border border-red-200 rounded-lg hidden">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                        <p class="text-red-800" id="error-text"></p>
                    </div>
                </div>
            </div>

            <!-- Résultats de Recherche -->
            <div id="results" class="space-y-6 hidden">
                <!-- Informations du Colis -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-semibold text-gray-900">Informations du Colis</h3>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-box primary-color"></i>
                            <span class="font-mono text-lg font-bold primary-color" id="colis-code"></span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-medium text-gray-900 mb-3 flex items-center">
                                <i class="fas fa-user mr-2"></i>
                                Expéditeur
                            </h4>
                            <div class="space-y-2 text-sm text-gray-600" id="expediteur-info"></div>
                        </div>

                        <div>
                            <h4 class="font-medium text-gray-900 mb-3 flex items-center">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                Destinataire
                            </h4>
                            <div class="space-y-2 text-sm text-gray-600" id="destinataire-info"></div>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4" id="colis-details"></div>
                    </div>
                </div>

                <!-- État de la Cargaison -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-semibold text-gray-900">État de la Cargaison</h3>
                        <div class="flex items-center space-x-2" id="cargaison-type"></div>
                    </div>

                    <div class="flex items-center space-x-4 mb-4" id="cargaison-route"></div>

                    <div class="mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-medium text-gray-700">Progression</span>
                            <span class="text-sm font-medium primary-color" id="progression-text"></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-4">
                            <div class="primary-bg h-4 rounded-full transition-all duration-300" id="progression-bar"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm" id="cargaison-dates"></div>
                </div>

                <!-- Historique -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6">Historique du Colis</h3>
                    <div class="space-y-4" id="historique"></div>
                </div>
            </div>

            <!-- Code de Démonstration -->
            <div class="mt-12 p-6 bg-blue-50 border border-blue-200 rounded-xl">
                <div class="flex items-center space-x-2 mb-3">
                    <i class="fas fa-info-circle text-blue-600 text-lg"></i>
                    <p class="font-medium text-blue-800">Code de démonstration</p>
                </div>
                <p class="text-blue-700">
                    Utilisez le code <span class="font-mono font-bold bg-blue-100 px-2 py-1 rounded">COL-12345</span> pour tester le système de suivi.
                </p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex items-center justify-center space-x-3 mb-4">
                <!-- <div class="primary-bg p-2 rounded-lg">
                    <i class="fas fa-box text-white"></i>
                </div> -->
                <div>
                    <h3 class="text-lg font-bold">GP du Monde</h3>
                </div>
            </div>
            <p class="text-gray-400">
                Système de gestion et suivi de cargaisons maritime, aérienne et routière
            </p>
        </div>
    </footer>

    <script>
        // Données simulées pour la démonstration
        const simulatedData = {
            'COL-12345': {
                code: 'COL-12345',
                expediteur: {
                    nom: 'Jean Dupont',
                    telephone: '+237 6XX XXX XXX',
                    adresse: 'Douala, Cameroun'
                },
                destinataire: {
                    nom: 'Marie Martin',
                    telephone: '+33 6XX XXX XXX',
                    adresse: 'Paris, France'
                },
                cargaison: {
                    id: 'CRG-001',
                    type: 'maritime',
                    depart: 'Port de Douala',
                    arrivee: 'Port du Havre',
                    dateDepart: '2024-01-15',
                    dateArriveePrevu: '2024-02-10'
                },
                statut: 'En cours',
                progression: 65,
                poids: '15 kg',
                typeProduit: 'Électronique',
                prix: '25000 FCFA',
                historique: [
                    { date: '2024-01-15', statut: 'En attente', description: 'Colis enregistré et en attente de chargement' },
                    { date: '2024-01-16', statut: 'En cours', description: 'Colis chargé dans la cargaison CRG-001' },
                    { date: '2024-01-17', statut: 'En cours', description: 'Cargaison partie du port de Douala' },
                    { date: '2024-01-25', statut: 'En cours', description: 'Cargaison en transit - Arrivée prévue dans 16 jours' }
                ]
            }
        };

        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const code = document.getElementById('code').value.trim();
            
            if (!code) {
                showError('Veuillez saisir un code de colis');
                return;
            }

            const data = simulatedData[code];
            if (data) {
                displayResults(data);
                hideError();
            } else {
                showError('Code de colis introuvable ou colis annulé');
                hideResults();
            }
        });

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

        function displayResults(data) {
            document.getElementById('results').classList.remove('hidden');
            
            // Code du colis
            document.getElementById('colis-code').textContent = data.code;
            
            // Informations expéditeur
            document.getElementById('expediteur-info').innerHTML = `
                <p><span class="font-medium">Nom:</span> ${data.expediteur.nom}</p>
                <p><span class="font-medium">Téléphone:</span> ${data.expediteur.telephone}</p>
                <p><span class="font-medium">Adresse:</span> ${data.expediteur.adresse}</p>
            `;
            
            // Informations destinataire
            document.getElementById('destinataire-info').innerHTML = `
                <p><span class="font-medium">Nom:</span> ${data.destinataire.nom}</p>
                <p><span class="font-medium">Téléphone:</span> ${data.destinataire.telephone}</p>
                <p><span class="font-medium">Adresse:</span> ${data.destinataire.adresse}</p>
            `;
            
            // Détails du colis
            document.getElementById('colis-details').innerHTML = `
                <div>
                    <p class="text-sm font-medium text-gray-700">Poids</p>
                    <p class="text-lg font-semibold text-gray-900">${data.poids}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Type de Produit</p>
                    <p class="text-lg font-semibold text-gray-900">${data.typeProduit}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Prix</p>
                    <p class="text-lg font-semibold text-gray-900">${data.prix}</p>
                </div>
            `;
            
            // Type de cargaison
            const typeIcons = {
                maritime: 'fas fa-ship text-blue-600',
                aerienne: 'fas fa-plane text-sky-600',
                routiere: 'fas fa-truck text-green-600'
            };
            
            document.getElementById('cargaison-type').innerHTML = `
                <i class="${typeIcons[data.cargaison.type]}"></i>
                <span class="font-medium text-gray-700 capitalize">${data.cargaison.type}</span>
            `;
            
            // Route de la cargaison
            document.getElementById('cargaison-route').innerHTML = `
                <i class="fas fa-map-marker-alt text-gray-400"></i>
                <span class="text-gray-700">${data.cargaison.depart} → ${data.cargaison.arrivee}</span>
            `;
            
            // Progression
            document.getElementById('progression-text').textContent = `${data.progression}%`;
            document.getElementById('progression-bar').style.width = `${data.progression}%`;
            
            // Dates
            document.getElementById('cargaison-dates').innerHTML = `
                <div>
                    <p class="font-medium text-gray-700">Date de Départ</p>
                    <p class="text-gray-600">${new Date(data.cargaison.dateDepart).toLocaleDateString('fr-FR')}</p>
                </div>
                <div>
                    <p class="font-medium text-gray-700">Arrivée Prévue</p>
                    <p class="text-gray-600">${new Date(data.cargaison.dateArriveePrevu).toLocaleDateString('fr-FR')}</p>
                </div>
            `;
            
            // Historique
            const historiqueHtml = data.historique.map(etape => `
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 mt-1">
                        <i class="fas fa-clock text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-1">
                            <p class="font-medium text-gray-900">${etape.statut}</p>
                            <span class="text-sm text-gray-500">${new Date(etape.date).toLocaleDateString('fr-FR')}</span>
                        </div>
                        <p class="text-sm text-gray-600">${etape.description}</p>
                    </div>
                </div>
            `).join('');
            
            document.getElementById('historique').innerHTML = historiqueHtml;
            
            // Scroll vers les résultats
            document.getElementById('results').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
</body>
</html>
