<?php
session_start();

// Configuration de base
define('BASE_PATH', __DIR__);
define('VIEWS_PATH', BASE_PATH . '/src/views/pages');

// Fonction pour inclure les vues
function loadView($page, $data = []) {
    $viewFile = VIEWS_PATH . '/' . $page . '.php';
    if (file_exists($viewFile)) {
        extract($data);
        include $viewFile;
    } else {
        include VIEWS_PATH . '/404.php';
    }
}

// Fonction pour vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
}

// Routage
$page = $_GET['page'] ?? 'accueil';

// Pages publiques (accessibles sans connexion)
$publicPages = ['accueil', 'login', 'suivi'];

// Pages protégées (nécessitent une connexion)
$protectedPages = [
    'dashboard' => 'dashboard',
    'nouveau-colis' => 'nouveau-colis',
    'cargaisons' => 'cargaisons',
    'nouvelle-cargaison' => 'nouvelle-cargaison',
    'recherche-colis' => 'recherche-colis',
    'gestion-colis' => 'gestion-colis',
    'recu' => 'recu'
];

// Traitement de la connexion
if ($page === 'login' && $_POST) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Vérification simple (à remplacer par une vraie authentification)
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['user_logged_in'] = true;
        $_SESSION['username'] = $username;
        header('Location: ?page=dashboard');
        exit;
    } else {
        $_SESSION['login_error'] = 'Nom d\'utilisateur ou mot de passe incorrect';
    }
}

// Traitement de la déconnexion
if ($page === 'logout') {
    session_destroy();
    header('Location: ?page=accueil');
    exit;
}

// Vérification des permissions
if (in_array($page, $publicPages)) {
    // Pages publiques
    if ($page === 'accueil') {
        loadView('accueil');
    } elseif ($page === 'login') {
        loadView('login');
    } elseif ($page === 'suivi') {
        loadView('suivi-public');
    } else {
        loadView('404');
    }
} elseif (array_key_exists($page, $protectedPages)) {
    // Pages protégées
    if (isLoggedIn()) {
        loadView($protectedPages[$page]);
    } else {
        header('Location: ?page=login');
        exit;
    }
} else {
    loadView('404');
}
?>
