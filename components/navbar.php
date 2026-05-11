<!-- ORANGE ACCENT -->
<div class="w-full h-3 bg-[#ff8100]"></div>

<!-- NAV ROOT -->
<nav class="bg-white dark:bg-gray-800 p-2 pb-4">



    <!-- DESKTOP -->
    <div class="container mx-auto px-4 lg:py-2 lg:my-2 flex items-center justify-between">

        <a href="index.php?action=showForm"
            class="hidden lg:flex lg:flex-col xl:flex-row items-center gap-3 text-gray-800 dark:text-white text-xl font-bold tracking-wide">
            <img src="" alt="Logo" class="logo h-24 pe-4 dark:hidden">
            <img src="" alt="Logo" class="logo h-24 pe-4 hidden dark:flex">
            <span class="whitespace-nowrap pe-4 hidden xl:flex">·</span>
            <span class="whitespace-nowrap font-bold text-[#ff8100] text-2xl">Classify Chagas</span>
        </a>

        <div class="lg:hidden flex justify-center flex-1">
            <div
                class="flex flex-col items-center py-2 mt-2 text-gray-800 dark:text-white text-sm font-bold tracking-wide">
                <a href="index.php?action=showForm" class="flex flex-col items-center">
                    <img src="public/brand-logos/simple-light.png" alt="Logo" class="h-16 dark:hidden">
                    <img src="public/brand-logos/simple-dark.png" alt="Logo" class="h-16 hidden dark:block">
                    <span class="whitespace-nowrap font-bold text-[#ff8100] pt-2 text-2xl">Classify Chagas</span>
                </a>
                <button id="menu-toggle"
                    class="text-gray-800 dark:text-white text-3xl focus:outline-none hover:opacity-70 transition-opacity mt-10">☰</button>
            </div>
        </div>


        <div class="hidden lg:flex items-center gap-4">

            <div id="menu" class="grid grid-rows-2 gap-3 gap-y-5">

                <div class="flex items-center justify-end gap-4 text-sm">
                    <a href="index.php?action=showForm"
                        class="text-gray-700 dark:text-gray-300 font-light transition-colors duration-200 hover:text-[#ff8100] dark:hover:text-[#ff8100]"
                        data-i18n="classification">CLASSIFICATION</a>
                    <a href="index.php?action=about"
                        class="text-gray-700 dark:text-gray-300 font-light transition-colors duration-200 hover:text-[#ff8100] dark:hover:text-[#ff8100]"
                        data-i18n="about">ABOUT</a>
                </div>

                <div class="flex items-center justify-end gap-8">

                    <div class="flex items-center gap-4">
                        <a href="https://www.tiktok.com/@isglobalorg" target="_blank" rel="noopener noreferrer"
                            class="opacity-80 hover:opacity-100 transition-opacity">
                            <img src="public/social-icons/tiktok.svg" alt="TikTok" class="h-5 w-5 dark:invert">
                        </a>
                        <a href="https://bsky.app/profile/isglobal.org" target="_blank" rel="noopener noreferrer"
                            class="opacity-80 hover:opacity-100 transition-opacity">
                            <img src="public/social-icons/bluesky.svg" alt="Bluesky" class="h-5 w-5 dark:invert">
                        </a>
                        <a href="https://www.linkedin.com/company/1992859/" target="_blank" rel="noopener noreferrer"
                            class="opacity-80 hover:opacity-100 transition-opacity">
                            <img src="public/social-icons/linkedin.svg" alt="Linkedin" class="h-5 w-4 dark:invert">
                        </a>
                        <a href="https://www.instagram.com/isglobalorg/" target="_blank" rel="noopener noreferrer"
                            class="opacity-80 hover:opacity-100 transition-opacity">
                            <img src="public/social-icons/instagram.svg" alt="Instagram" class="h-5 w-5 dark:invert">
                        </a>
                        <a href="https://www.youtube.com/user/ISGLOBALorg" target="_blank" rel="noopener noreferrer"
                            class="opacity-80 hover:opacity-100 transition-opacity">
                            <img src="public/social-icons/youtube.svg" alt="YouTube" class="h-5 w-5 dark:invert">
                        </a>
                    </div>

                    <div class="flex items-center gap-2 text-sm">
                        <button id="language-selector" data-lang="en"
                            class="lang-btn text-gray-700 dark:text-gray-300 font-medium transition-colors duration-200">
                            EN
                        </button>
                        <span class="text-gray-400 dark:text-gray-500">|</span>
                        <button id="mobile-language-selector" data-lang="es"
                            class="lang-btn text-gray-700 dark:text-gray-300 font-medium transition-colors duration-200">
                            ES
                        </button>
                    </div>

                </div>

            </div>

            <button id="theme-toggle-btn"
                class="theme-toggle ps-10 gap-4 text-gray-700 dark:text-gray-300 font-medium transition-colors duration-200 hover:text-[#ff8100] dark:hover:text-[#ff8100]">
                <span id="theme-icon">☀️</span>
                <span id="theme-text" data-i18n="mode">Mode</span>
            </button>

        </div>

    </div>



    <!-- MOBILE -->
    <div id="mobile-menu"
        class="hidden lg:hidden bg-white dark:bg-gray-800 border-t mt-6 border-gray-200 dark:border-gray-700">

        <div class="container mx-auto px-4 py-4 space-y-3">

            <a href="index.php?action=showForm"
                class="block text-center text-gray-700 dark:text-gray-300 font-light py-2 transition-colors duration-200 hover:text-[#ff8100] dark:hover:text-[#ff8100]"
                data-i18n="classification">Classification</a>
            <a href="index.php?action=about"
                class="block text-center text-gray-700 dark:text-gray-300 font-light py-2 transition-colors duration-200 hover:text-[#ff8100] dark:hover:text-[#ff8100]"
                data-i18n="about">About</a>

            <div class="border-t border-b border-gray-200 dark:border-gray-700 pt-3 pb-6 space-y-2">

                <button id="mobile-theme-toggle-btn"
                    class="theme-toggle w-full text-center text-gray-700 dark:text-gray-300 font-medium py-2 transition-colors duration-200 hover:text-[#ff8100] dark:hover:text-[#ff8100]">
                    <span id="mobile-theme-icon">☀️</span>
                    <span id="mobile-theme-text" data-i18n="mode">Mode</span>
                </button>

                <div class="flex items-center justify-center gap-3 text-sm">
                    <button data-lang="en"
                        class="mobile-lang-btn text-gray-700 dark:text-gray-300 font-medium transition-colors duration-200 hover:text-[#ff8100] dark:hover:text-[#ff8100]">
                        EN
                    </button>
                    <span class="text-gray-400 dark:text-gray-500">|</span>
                    <button data-lang="es"
                        class="mobile-lang-btn text-gray-700 dark:text-gray-300 font-medium transition-colors duration-200 hover:text-[#ff8100] dark:hover:text-[#ff8100]">
                        ES
                    </button>
                </div>


                <div class="flex items-center justify-center gap-3 pt-2">
                    <a href="https://www.tiktok.com/@isglobalorg" target="_blank" rel="noopener noreferrer"
                        class="opacity-80 hover:opacity-100 transition-opacity">
                        <img src="public/social-icons/tiktok.svg" alt="TikTok" class="h-5 w-5 dark:invert">
                    </a>
                    <a href="https://bsky.app/profile/isglobal.org" target="_blank" rel="noopener noreferrer"
                        class="opacity-80 hover:opacity-100 transition-opacity">
                        <img src="public/social-icons/bluesky.svg" alt="Bluesky" class="h-5 w-5 dark:invert">
                    </a>
                    <a href="https://www.linkedin.com/company/1992859/" target="_blank" rel="noopener noreferrer"
                        class="opacity-80 hover:opacity-100 transition-opacity">
                        <img src="public/social-icons/linkedin.svg" alt="Linkedin" class="h-5 w-4 dark:invert">
                    </a>
                    <a href="https://www.instagram.com/isglobalorg/" target="_blank" rel="noopener noreferrer"
                        class="opacity-80 hover:opacity-100 transition-opacity">
                        <img src="public/social-icons/instagram.svg" alt="Instagram" class="h-5 w-5 dark:invert">
                    </a>
                    <a href="https://www.youtube.com/user/ISGLOBALorg" target="_blank" rel="noopener noreferrer"
                        class="opacity-80 hover:opacity-100 transition-opacity">
                        <img src="public/social-icons/youtube.svg" alt="YouTube" class="h-5 w-5 dark:invert">
                    </a>
                </div>

            </div>

        </div>

    </div>

</nav>

<script>

    // Event listener for the mobile menu toggler
    document.getElementById('menu-toggle').addEventListener('click', function () {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });

    // Event listener for page loaded handling translation aspects
    document.addEventListener("DOMContentLoaded", () => {

        const lang = localStorage.getItem("lang") || "en"; // save localstorage language item

        document.querySelectorAll('.lang-btn, .mobile-lang-btn').forEach(btn => {
            if (btn.getAttribute('data-lang') === lang) {
                btn.classList.add('text-orange-600', 'dark:text-[#ff8100]', 'font-bold');
            }
        });

        function syncLanguageSelectors(value) { // function to sync both language selectors
            document.querySelectorAll('.lang-btn, .mobile-lang-btn').forEach(btn => {
                btn.classList.remove('text-orange-600', 'dark:text-[#ff8100]', 'font-bold');
                if (btn.getAttribute('data-lang') === value) {
                    btn.classList.add('text-orange-600', 'dark:text-[#ff8100]', 'font-bold');
                }
            });
            translatePage(value);
            location.reload();
        }

        // Event listener for language buttons
        document.querySelectorAll('.lang-btn, .mobile-lang-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                syncLanguageSelectors(this.getAttribute('data-lang'));
            });
        });

        translatePage(lang); // call method from i18n.js to translate the page to the current lang
    });
</script>