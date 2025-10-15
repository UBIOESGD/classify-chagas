<nav class="bg-gradient-to-r from-orange-600 to-orange-500 p-4 shadow-xl border-b-2 border-orange-700">
    <div class="container mx-auto flex items-center justify-between">
        <a href="index.php?action=about" class="flex items-center gap-3 text-white text-lg font-bold tracking-wide transition-all duration-300 hover:scale-105">
            <img src="public/pattern.png" alt="Logo" class="h-10 w-13 rounded-xl shadow-lg border-2 border-white/30">
            <span class="hidden md:inline">Chagas Harmonization Tool</span>
        </a>
       
        <div class="md:hidden">
            <button id="menu-toggle" class="text-white text-3xl focus:outline-none hover:scale-110 transition-transform">☰</button>
        </div>
       
        <div id="menu" class="hidden md:flex items-center gap-3">
            <a href="index.php?action=showForm" class="px-5 py-2.5 text-white font-bold rounded-xl transition-all duration-200 hover:bg-white/20 hover:shadow-lg hover:scale-105" data-i18n="classification">Classification</a>
            <a href="index.php?action=about" class="px-5 py-2.5 text-white font-bold rounded-xl transition-all duration-200 hover:bg-white/20 hover:shadow-lg hover:scale-105" data-i18n="about">About</a>
            
            <button id="theme-toggle-btn" class="theme-toggle flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-500 dark:bg-gray-800 shadow-lg text-white font-bold transition-all duration-200 hover:ring-4 hover:ring-blue-300/50 dark:hover:ring-gray-600/50 hover:scale-105 border-2 border-white/20">
                <span id="theme-icon">☀️</span>
                <span id="theme-text" data-i18n="mode">Mode</span>
            </button>

            <div class="relative">
                <select id="language-selector" class="appearance-none bg-gray-600 text-white text-sm font-bold py-2.5 pl-4 pr-10 rounded-xl shadow-lg cursor-pointer transition-all duration-200 hover:ring-4 hover:ring-gray-500/50 hover:scale-105 focus:outline-none border-2 border-white/20">
                    <option value="en" selected>EN</option>
                    <option value="es">ES</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-white">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                    </svg>
                </div>
            </div>

        </div>
    </div>
   
    <div id="mobile-menu" class="hidden md:hidden flex flex-col mt-4 bg-gradient-to-b from-orange-700 to-orange-600 p-4 rounded-xl shadow-2xl border-2 border-white/20 space-y-2">

        <a href="index.php?action=showForm" class="block text-center text-white font-bold py-3 rounded-xl transition-all duration-200 hover:bg-white/20 hover:shadow-lg hover:scale-105" data-i18n="classification">Classification</a>
        <a href="index.php?action=about" class="block text-center text-white font-bold py-3 rounded-xl transition-all duration-200 hover:bg-white/20 hover:shadow-lg hover:scale-105" data-i18n="about">About</a>
        
        <button id="mobile-theme-toggle-btn" class="theme-toggle text-center text-white font-bold py-3 px-4 bg-blue-500 dark:bg-gray-800 rounded-xl transition-all duration-200 hover:ring-4 hover:ring-blue-300/50 dark:hover:ring-gray-600/50 hover:scale-105 border-2 border-white/20 shadow-lg">
            <span id="mobile-theme-icon">☀️</span>
            <span id="mobile-theme-text" data-i18n="mode">Mode</span>
        </button>

        <div class="relative mx-auto w-full max-w-[140px]">
            <select id="mobile-language-selector" class="w-full appearance-none bg-gray-600 text-white text-center text-sm font-bold py-3 px-4 rounded-xl shadow-lg cursor-pointer transition-all duration-200 hover:ring-4 hover:ring-gray-500/50 hover:scale-105 focus:outline-none border-2 border-white/20">
                <option value="en" selected>EN</option>
                <option value="es">ES</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-white">
                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                </svg>
            </div>
        </div>

    </div>
</nav>
<script>

    // Event listener for mobile menu toggler
    document.getElementById('menu-toggle').addEventListener('click', function () {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });

    // Event listener for page loaded handling translation aspects
    document.addEventListener("DOMContentLoaded", () => {

        const lang = localStorage.getItem("lang") || "en"; // save localstorage language item
        document.getElementById("language-selector").value = lang;
        document.getElementById("mobile-language-selector").value = lang;

        function syncLanguageSelectors(value) { // function to sync both language selectors
            document.getElementById("language-selector").value = value;
            document.getElementById("mobile-language-selector").value = value;
            translatePage(value);
            location.reload();
        }

        // Event listener for language selector to sync values
        document.getElementById("language-selector").addEventListener("change", function() {
            syncLanguageSelectors(this.value);
        });

        // Event listener for mobile language selector to sync values
        document.getElementById("mobile-language-selector").addEventListener("change", function() {
            syncLanguageSelectors(this.value);
        });

        translatePage(lang); // call method from i18n.js to translate the page to the current lang
    });
</script>