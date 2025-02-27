<nav class="bg-orange-600 p-4">
    <div class="container mx-auto flex justify-between items-center">
        <a href="index.php?action=about" class="flex items-center gap-2 transition duration-300 ease-in-out text-white text-lg font-bold hover:scale-105">
            <img src="public/logo.png" alt="Logo" class="h-8 w-8"> 
            Chagas Harmonization Tool
        </a>
        <div class="flex items-center space-x-4">
            <a href="index.php?action=showForm" class="transition duration-300 ease-in-out text-white px-4 underline font-semibold hover:scale-105">Classification</a>
            <a href="index.php?action=about" class="transition duration-300 ease-in-out text-white px-4 underline font-semibold hover:scale-105">About</a>
            <button id="theme-toggle" class="flex items-center gap-2 px-4 py-2 rounded-full bg-blue-400">
                <strong>
                <span id="theme-icon" class="text-lg">☀️</span>
                <span id="theme-text">Day</span>
                </strong>
            </button>
        </div>
    </div>
</nav>