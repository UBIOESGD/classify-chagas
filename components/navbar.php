<nav class="bg-orange-600 p-4 shadow-md">
    <div class="container mx-auto flex justify-between items-center">
        
        <a href="index.php?action=about" class="flex items-center gap-3 transition duration-300 ease-in-out text-white text-lg font-medium tracking-wide hover:scale-105 mr-auto pl-4">
            <img src="public/logo.png" alt="Logo" class="h-10 w-10 rounded-lg shadow-md">
            <span class="hidden md:inline">Chagas Harmonization Tool</span>
        </a>

        <button id="menu-toggle" class="md:hidden text-white text-2xl focus:outline-none">
            ☰
        </button>

        <!-- FULLSCREEN MENU -->
        <div id="menu" class="hidden md:flex items-center space-x-2">
            <a href="index.php?action=showForm" class="px-6 py-3 text-white font-semibold transition duration-300 ease-in-out hover:scale-105 hover:bg-orange-500/80 rounded-lg">Classification</a>
            <div class="border-x border-white/20 h-6"></div>
            <a href="index.php?action=about" class="px-6 py-3 text-white font-semibold transition duration-300 ease-in-out hover:scale-105 hover:bg-orange-500/80 rounded-lg">About</a>
            
            <button id="theme-toggle" class="flex items-center gap-2 px-6 py-3 rounded-lg bg-blue-500 shadow-md text-white font-semibold transition duration-300 hover:ring-2 hover:ring-blue-300 hover:scale-105">
                <span id="theme-icon" class="text-lg">☀️</span>
                <span id="theme-text"> Day</span>
            </button>
        </div>

    </div>

    <!-- MOBILE/SMALL MENU -->
    <div id="mobile-menu" class="hidden md:hidden flex flex-col space-y-2 mt-4 bg-orange-700 p-3 rounded-lg shadow-lg">
        <a href="index.php?action=showForm" class="block text-center text-white py-2 transition duration-300 ease-in-out hover:scale-105 hover:bg-orange-500/80 rounded-lg">
            Classification
        </a>
        <a href="index.php?action=about" class="block text-center text-white py-2 transition duration-300 ease-in-out hover:scale-105 hover:bg-orange-500/80 rounded-lg">
            About
        </a>
        <button id="mobile-theme-toggle" class="block text-center text-white py-2 bg-blue-500 rounded-lg transition duration-300 hover:ring-2 hover:ring-blue-300 hover:scale-105">
            ☀️ Mode
        </button>
    </div>
</nav>

<!-- Small script for mobile menu functionality -->
<script>
    document.getElementById('menu-toggle').addEventListener('click', function () {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
