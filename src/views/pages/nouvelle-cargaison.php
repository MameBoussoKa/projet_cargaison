<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Cargaison - CargoTrack Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .primary-color { color: #11009E; }
        .primary-bg { background-color: #11009E; }
        .primary-border { border-color: #11009E; }
        .hover-primary:hover { background-color: #1a0fb8; }
        .input-field {
            @apply w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition-all;
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include 'components/header.php'; ?>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Nouvelle Cargaison</h1>
            <p class="text-gray-600">Créer une nouvelle cargaison pour le transport de colis</p>
        </div>

        <form id="cargaisonForm" class="space-y-8">
             Informations Générales 
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-info-circle mr-2 primary-color"></i>
                    Informations Générales
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Numéro de Cargaison *</label>
                        <input type="text" name="numero" id="numero" readonly class="input-field bg-gray-50" value="CRG-<?php echo date('Ymd') . rand(100, 999); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type de Cargaison *</label>
                        <select name="type" required class="input-field">
                            <option value="">Sélectionner un type</option>
                            <option value="maritime">Maritime</option>
                            <option value="aerienne">Aérienne</option>
                            <option value="routiere">Routière</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Poids Maximum (kg) *</label>
                        <input type="number" name="poids_max" step="0.1" min="1" required class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Distance (km) *</label>
                        <input type="number" name="distance" min="1" required class="input-field">
                    </div>
                </div>
            </div>

             Trajet 
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-route mr-2 primary-color"></i>
                    Informations du Trajet
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-medium text-gray-900 mb-4">Lieu de Départ</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Ville/Port/Aéroport *</label>
                                <input type="text" name="depart_lieu" required class="input-field" placeholder="Ex: Port de Douala">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Latitude *</label>
                                    <input type="number" name="depart_lat" step="any" required class="input-field" placeholder="4.0511">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Longitude *</label>
                                    <input type="number" name="depart_lng" step="any" required class="input-field" placeholder="9.7679">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-medium text-gray-900 mb-4">Lieu d'Arrivée</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Ville/Port/Aéroport *</label>
                                <input type="text" name="arrivee_lieu" required class="input-field" placeholder="Ex: Port du Havre">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Latitude *</label>
                                    <input type="number" name="arrivee_lat" step="any" required class="input-field" placeholder="49.4944">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Longitude *</label>
                                    <input type="number" name="arrivee_lng" step="any" required class="input-field" placeholder="0.1079">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

             Dates et Planning 
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-calendar mr-2 primary-color"></i>
                    Planning
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date de Départ Prévue *</label>
                        <input type="date" name="date_depart" required class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date d'Arrivée Prévue *</label>
                        <input type="date" name="date_arrivee" required class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Heure de Départ</label>
                        <input type="time" name="heure_depart" class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Heure d'Arrivée</label>
                        <input type="time" name="heure_arrivee" class="input-field">
                    </div>
                </div>
            </div>

             État et Configuration 
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-cog mr-2 primary-color"></i>
                    Configuration
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">État Global *</label>
                        <select name="etat_global" required class="input-field">
                            <option value="ouvert">Ouvert (peut recevoir des colis)</option>
                            <option value="ferme">Fermé (ne peut plus recevoir de colis)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">État d'Avancement *</label>
                        <select name="etat_avancement" required class="input-field">
                            <option value="en_attente">En Attente</option>
                            <option value="en_cours">En Cours</option>
                            <option value="arrive">Arrivé</option>
                        </select>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description/Notes (facultatif)</label>
                    <textarea name="description" rows="4" class="input-field" placeholder="Informations supplémentaires sur la cargaison..."></textarea>
                </div>
            </div>

             Submit Buttons 
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="history.back()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-6 py-3 rounded-lg font-medium transition-colors">
                    Annuler
                </button>
                <button type="submit" class="primary-bg hover-primary text-white px-6 py-3 rounded-lg font-medium transition-colors flex items-center space-x-2">
                    <i class="fas fa-truck"></i>
                    <span>Créer la Cargaison</span>
                </button>
            </div>
        </form>
    </main>

    <script>
        document.getElementById('cargaisonForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validation des dates
            const dateDepart = new Date(document.querySelector('input[name="date_depart"]').value);
            const dateArrivee = new Date(document.querySelector('input[name="date_arrivee"]').value);
            
            if (dateArrivee <= dateDepart) {
                alert('La date d\'arrivée doit être postérieure à la date de départ');
                return;
            }
            
            // Simulation de création
            alert('Cargaison créée avec succès !');
            window.location.href = '?page=cargaisons';
        });

        // Auto-remplissage des coordonnées pour les lieux courants
        const lieuxCourants = {
            'Port de Douala': { lat: 4.0511, lng: 9.7679 },
            'Port du Havre': { lat: 49.4944, lng: 0.1079 },
            'Aéroport de Yaoundé': { lat: 3.7222, lng: 11.5531 },
            'Aéroport Charles de Gaulle': { lat: 49.0097, lng: 2.5479 },
            'Bamenda': { lat: 5.9597, lng: 10.1494 }
        };

        function setupAutoComplete(lieuInput, latInput, lngInput) {
            lieuInput.addEventListener('change', function() {
                const lieu = this.value;
                if (lieuxCourants[lieu]) {
                    latInput.value = lieuxCourants[lieu].lat;
                    lngInput.value = lieuxCourants[lieu].lng;
                }
            });
        }

        // Setup auto-complete pour départ et arrivée
        setupAutoComplete(
            document.querySelector('input[name="depart_lieu"]'),
            document.querySelector('input[name="depart_lat"]'),
            document.querySelector('input[name="depart_lng"]')
        );

        setupAutoComplete(
            document.querySelector('input[name="arrivee_lieu"]'),
            document.querySelector('input[name="arrivee_lat"]'),
            document.querySelector('input[name="arrivee_lng"]')
        );
    </script>
</body>
</html>
