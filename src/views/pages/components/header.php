<header class="bg-white shadow-lg border-b border-gray-100">ŒŒ  
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <!-- <div class="primary-bg p-2 rounded-lg">
                    <i class="fas fa-box text-white text-lg"></i>
                </div> -->
                <div>
                    <h1 class="text-xl font-bold primary-color">GP du monde</h1>
                   
                </div>
            </div>

            <!-- Navigation Desktop -->
            <nav class="hidden md:flex items-center space-x-8">
                <a href="?page=dashboard" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors">
                    <i class="fas fa-chart-bar"></i>
                    <span>Dashboard</span>
                </a>
                <a href="?page=cargaisons" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors">
                    <i class="fas fa-truck"></i>
                    <span>Cargaisons</span>
                </a>
                <a href="?page=gestion-colis" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors">
                    <i class="fas fa-box"></i>
                    <span>Colis</span>
                </a>
                <a href="?page=recherche-colis" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors">
                    <i class="fas fa-search"></i>
                    <span>Recherche</span>
                </a>
            </nav>

            <!-- Actions -->
            <div class="hidden md:flex items-center space-x-4">
                <span class="text-sm text-gray-600">
                    <i class="fas fa-user mr-1"></i>
                    <?php echo $_SESSION['username'] ?? 'Gestionnaire'; ?>
                </span>
                <a href="?page=nouveau-colis" class="primary-bg hover-primary text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2">
                    <i class="fas fa-plus"></i>
                    <span>Nouveau Colis</span>
                </a>
                <a href="?page=logout" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Déconnexion</span>
                </a>
            </div>

            <!-- Mobile menu button -->
            <button onclick="toggleMobileMenu()" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                <i class="fas fa-bars" id="menu-icon"></i>
            </button>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="md:hidden py-4 border-t border-gray-100 hidden">
            <nav class="flex flex-col space-y-4">
                <a href="?page=dashboard" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors">
                    <i class="fas fa-chart-bar"></i>
                    <span>Dashboard</span>
                </a>
                <a href="?page=cargaisons" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors">
                    <i class="fas fa-truck"></i>
                    <span>Cargaisons</span>
                </a>
                <a href="?page=recherche-colis" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors">
                    <i class="fas fa-search"></i>
                    <span>Recherche</span>
                </a>
                <a href="?page=nouveau-colis" class="primary-bg text-white px-6 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2 w-fit">
                    <i class="fas fa-plus"></i>
                    <span>Nouveau Colis</span>
                </a>
                <a href="?page=logout" class="bg-red-500 text-white px-6 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2 w-fit">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Déconnexion</span>
                </a>
            </nav>
        </div>
    </div>
</header>

<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    const icon = document.getElementById('menu-icon');
    
    if (menu.classList.contains('hidden')) {
        menu.classList.remove('hidden');
        icon.className = 'fas fa-times';
    } else {
        menu.classList.add('hidden');
        icon.className = 'fas fa-bars';
    }
}
</script>
