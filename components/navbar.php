<nav class="bg-orange-600 p-4 shadow-md">
    <div class="container mx-auto flex items-center justify-between">
        <a href="index.php?action=about" class="flex items-center gap-3 text-white text-lg font-medium tracking-wide transition-transform duration-300 hover:scale-105">
            <img src="public/notfound.png" alt="Logo" class="h-10 w-10 rounded-lg shadow-md">
            <span class="hidden md:inline">Chagas Harmonization Tool</span>
        </a>
        
        <div class="md:hidden">
            <button id="menu-toggle" class="text-white text-2xl focus:outline-none">☰</button>
        </div>
        
        <div id="menu" class="hidden md:flex items-center gap-4">
            <a href="index.php?action=showForm" class="px-5 py-2 text-white font-semibold rounded-lg transition hover:bg-orange-500/80 hover:scale-105">Classification</a>
            <a href="index.php?action=about" class="px-5 py-2 text-white font-semibold rounded-lg transition hover:bg-orange-500/80 hover:scale-105">About</a>
            <button class="theme-toggle flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-500 shadow-md text-white font-semibold transition hover:ring-2 hover:ring-blue-300 hover:scale-105">
                <span id="theme-icon">☀️</span>
                <span id="theme-text"> Mode</span>
            </button>
        </div>
    </div>
    
    <div id="mobile-menu" class="hidden md:hidden flex flex-col mt-4 bg-orange-700 p-3 rounded-lg shadow-lg">
        <a href="index.php?action=showForm" class="block text-center text-white py-2 rounded-lg transition hover:bg-orange-500/80 hover:scale-105">Classification</a>
        <a href="index.php?action=about" class="block text-center text-white py-2 rounded-lg transition hover:bg-orange-500/80 hover:scale-105">About</a>
        <button class="theme-toggle text-center text-white py-2 px-4 bg-blue-500 rounded-lg transition hover:ring-2 hover:ring-blue-300 hover:scale-105">☀️ Mode</button>
    </div>
</nav>

<script>
    document.getElementById('menu-toggle').addEventListener('click', function () {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
