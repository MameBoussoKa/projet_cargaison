<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau Colis - CargoTrack Pro</title>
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
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Nouveau Colis</h1>
            <p class="text-gray-600">Enregistrer un nouveau colis pour expédition</p>
        </div>

        <form id="colisForm" class="space-y-8">
             Informations Expéditeur 
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-user mr-2 primary-color"></i>
                    Informations de l'Expéditeur
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                        <input type="text" name="expediteur_nom" required class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
                        <input type="text" name="expediteur_prenom" required class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone *</label>
                        <input type="tel" name="expediteur_telephone" required class="input-field" placeholder="+237 6XX XXX XXX">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email (facultatif)</label>
                        <input type="email" name="expediteur_email" class="input-field">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Adresse *</label>
                        <input type="text" name="expediteur_adresse" required class="input-field">
                    </div>
                </div>
            </div>

             Informations Destinataire 
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-map-marker-alt mr-2 primary-color"></i>
                    Informations du Destinataire
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                        <input type="text" name="destinataire_nom" required class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
                        <input type="text" name="destinataire_prenom" required class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone *</label>
                        <input type="tel" name="destinataire_telephone" required class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email (facultatif)</label>
                        <input type="email" name="destinataire_email" class="input-field">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Adresse *</label>
                        <input type="text" name="destinataire_adresse" required class="input-field">
                    </div>
                </div>
            </div>

             Informations Colis 
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-box mr-2 primary-color"></i>
                    Informations du Colis
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nombre de Colis *</label>
                        <input type="number" name="nombre_colis" min="1" value="1" required class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Poids Total (kg) *</label>
                        <input type="number" name="poids" step="0.1" min="0.1" required class="input-field" onchange="calculerPrix()">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type de Cargaison *</label>
                        <select name="type_cargaison" required class="input-field" onchange="calculerPrix()">
                            <option value="maritime">Maritime</option>
                            <option value="aerienne">Aérienne</option>
                            <option value="routiere">Routière</option>
                        </select>
                    </div>
                    <div class="md:col-span-2 lg:col-span-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type de Produit *</label>
                        <input type="text" name="type_produit" required class="input-field" placeholder="Ex: Électronique, Vêtements, Documents...">
                    </div>
                    <div class="md:col-span-2 lg:col-span-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description (facultatif)</label>
                        <textarea name="description" rows="3" class="input-field" placeholder="Description détaillée du contenu..."></textarea>
                    </div>
                </div>

                 Calculateur de Prix 
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-calculator primary-color"></i>
                            <span class="font-medium text-gray-900">Estimation du Prix</span>
                        </div>
                        <button type="button" onclick="calculerPrix()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-medium transition-colors text-sm">
                            Calculer
                        </button>
                    </div>

                    <div id="prix-result" class="mt-4 p-4 bg-purple-50 rounded-lg hidden">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700">Prix estimé:</span>
                            <span class="text-2xl font-bold primary-color" id="prix-value"></span>
                        </div>
                        <p class="text-xs text-gray-600 mt-1" id="prix-details"></p>
                    </div>
                </div>
            </div>

             Submit Button 
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="history.back()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-6 py-3 rounded-lg font-medium transition-colors">
                    Annuler
                </button>
                <button type="submit" class="primary-bg hover-primary text-white px-6 py-3 rounded-lg font-medium transition-colors flex items-center space-x-2">
                    <i class="fas fa-box"></i>
                    <span>Enregistrer le Colis</span>
                </button>
            </div>
        </form>
    </main>

    <script>
        const tarifsParKg = {
            maritime: 2500,
            aerienne: 5000,
            routiere: 1500
        };

        function calculerPrix() {
            const poids = parseFloat(document.querySelector('input[name="poids"]').value) || 0;
            const typeCargaison = document.querySelector('select[name="type_cargaison"]').value;
            const nombreColis = parseInt(document.querySelector('input[name="nombre_colis"]').value) || 1;
            
            if (poids > 0) {
                const tarifParKg = tarifsParKg[typeCargaison];
                const prixCalcule = poids * tarifParKg * nombreColis;
                const prixFinal = Math.max(prixCalcule, 10000); // Prix minimum 10,000 FCFA
                
                document.getElementById('prix-value').textContent = prixFinal.toLocaleString() + ' FCFA';
                document.getElementById('prix-details').textContent = 
                    `Tarif: ${tarifParKg.toLocaleString()} FCFA/kg (${typeCargaison})${prixFinal === 10000 ? ' - Prix minimum appliqué' : ''}`;
                document.getElementById('prix-result').classList.remove('hidden');
            }
        }

        document.getElementById('colisForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Générer un code de colis
            const code = 'COL-' + Date.now().toString().slice(-5);
            
            // Rediriger vers la page de reçu avec les données
            const formData = new FormData(this);
            const params = new URLSearchParams();
            
            for (let [key, value] of formData.entries()) {
                params.append(key, value);
            }
            params.append('code', code);
            
            window.location.href = '?page=recu&' + params.toString();
        });
    </script>
</body>
</html>
