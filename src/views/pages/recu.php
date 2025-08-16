<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reçu de Colis - CargoTrack Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .primary-color { color: #11009E; }
        .primary-bg { background-color: #11009E; }
        .primary-border { border-color: #11009E; }
        .hover-primary:hover { background-color: #1a0fb8; }
        @media print {
            .no-print { display: none; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="no-print">
        <?php include 'components/header.php'; ?>
    </div>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8 max-w-2xl mx-auto">
            <div class="text-center mb-8">
                <div class="bg-green-500 p-4 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-file-text text-white text-2xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Reçu de Colis</h1>
                <p class="text-gray-600">Colis enregistré avec succès</p>
            </div>

            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 mb-6">
                <div class="text-center mb-6">
                    <p class="text-sm text-gray-600 mb-2">Code de Colis</p>
                    <p class="text-3xl font-bold primary-color font-mono"><?php echo $_GET['code'] ?? 'COL-' . date('Ymd') . rand(100, 999); ?></p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-user mr-2"></i>
                            Expéditeur
                        </h3>
                        <div class="space-y-1 text-sm text-gray-600">
                            <p><?php echo ($_GET['expediteur_prenom'] ?? 'Jean') . ' ' . ($_GET['expediteur_nom'] ?? 'Dupont'); ?></p>
                            <p><?php echo $_GET['expediteur_telephone'] ?? '+237 6XX XXX XXX'; ?></p>
                            <p><?php echo $_GET['expediteur_adresse'] ?? 'Douala, Cameroun'; ?></p>
                            <?php if (!empty($_GET['expediteur_email'])): ?>
                                <p><?php echo $_GET['expediteur_email']; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            Destinataire
                        </h3>
                        <div class="space-y-1 text-sm text-gray-600">
                            <p><?php echo ($_GET['destinataire_prenom'] ?? 'Marie') . ' ' . ($_GET['destinataire_nom'] ?? 'Martin'); ?></p>
                            <p><?php echo $_GET['destinataire_telephone'] ?? '+33 6XX XXX XXX'; ?></p>
                            <p><?php echo $_GET['destinataire_adresse'] ?? 'Paris, France'; ?></p>
                            <?php if (!empty($_GET['destinataire_email'])): ?>
                                <p><?php echo $_GET['destinataire_email']; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-box mr-2"></i>
                        Détails du Colis
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <p class="text-gray-600">Nombre</p>
                            <p class="font-medium"><?php echo $_GET['nombre_colis'] ?? '1'; ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600">Poids</p>
                            <p class="font-medium"><?php echo $_GET['poids'] ?? '15'; ?> kg</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Type</p>
                            <p class="font-medium capitalize"><?php echo $_GET['type_cargaison'] ?? 'maritime'; ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600">Prix</p>
                            <p class="font-bold primary-color">
                                <?php 
                                $poids = floatval($_GET['poids'] ?? 15);
                                $type = $_GET['type_cargaison'] ?? 'maritime';
                                $nombre = intval($_GET['nombre_colis'] ?? 1);
                                
                                $tarifs = [
                                    'maritime' => 2500,
                                    'aerienne' => 5000,
                                    'routiere' => 1500
                                ];
                                
                                $prix = $poids * $tarifs[$type] * $nombre;
                                $prix = max($prix, 10000);
                                
                                echo number_format($prix, 0, ',', ' ') . ' FCFA';
                                ?>
                            </p>
                        </div>
                    </div>
                    
                    <?php if (!empty($_GET['type_produit'])): ?>
                        <div class="mt-4">
                            <p class="text-gray-600 text-sm">Type de Produit</p>
                            <p class="font-medium"><?php echo $_GET['type_produit']; ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($_GET['description'])): ?>
                        <div class="mt-4">
                            <p class="text-gray-600 text-sm">Description</p>
                            <p class="font-medium"><?php echo $_GET['description']; ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200 text-center">
                    <p class="text-xs text-gray-500">
                        Reçu généré le <?php echo date('d/m/Y à H:i'); ?>
                    </p>
                </div>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <p class="text-yellow-800 text-sm">
                    <strong>Important:</strong> Conservez ce reçu et le code de colis. Le destinataire recevra une
                    notification par SMS/Email une fois le colis arrivé à destination.
                </p>
            </div>

            <div class="flex space-x-4 no-print">
                <button onclick="window.print()" class="primary-bg hover-primary text-white px-6 py-3 rounded-lg font-medium transition-colors flex-1 flex items-center justify-center space-x-2">
                    <i class="fas fa-print"></i>
                    <span>Imprimer le Reçu</span>
                </button>
                <a href="?page=nouveau-colis" class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-6 py-3 rounded-lg font-medium transition-colors flex-1 flex items-center justify-center space-x-2">
                    <i class="fas fa-plus"></i>
                    <span>Nouveau Colis</span>
                </a>
            </div>
        </div>
    </main>
</body>
</html>
