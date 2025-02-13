// SCRIPT FOR DARK MODE FUNCTIONALITY

    // Document attributes
    const button = document.getElementById('theme-toggle');
    const icon = document.getElementById('theme-icon');
    const text = document.getElementById('theme-text');
    const html = document.documentElement;
    const body = document.querySelector("body");
    const toggable = document.querySelectorAll(".toggable"); // all div toggable elements for dark mode
    const labels = document.querySelectorAll("label"); // all label elements for dark mode
    const labelMarkers = document.querySelectorAll("#marker"); // all marker label elements for dark mode
    const selects = document.querySelectorAll("select"); // all select elements for dark mode

    /**
     * Function that toggles the current theme from light to dark or viceversa.
     * Also saves preferences into localstorage for theme persistence between
     * pages/components.
     * @param {boolean} isDark 
     */
    function toggleTheme(isDark) {
        html.classList.toggle('dark', isDark); // we toggle dark class
        icon.textContent = isDark ? '🌙' : '☀️';
        text.textContent = isDark ? 'Night' : 'Day';
        button.classList = isDark ? "flex items-center gap-2 px-4 py-2 rounded-full dark text-white bg-gray-800" : "flex items-center gap-2 px-4 py-2 rounded-full bg-blue-400";
        body.classList = isDark ? "bg-gray-800" : "bg-white text-gray-900";
        toggable.forEach((element) => { // for each toggable element, change class
            element.classList = isDark ? "container toggable mx-auto mt-10 p-6 bg-gray-400 rounded-lg shadow-md max-w-lg" : "container toggable mx-auto mt-10 p-6 bg-gray-100 rounded-lg shadow-md max-w-lg";
        });
        labels.forEach((label) => {
            label.classList = isDark ? "block font-semibold text-orange-800 pb-2" : "block font-semibold text-orange-700 pb-2";
        });
        labelMarkers.forEach((labelMarker) => {
            labelMarker.classList = isDark ? "block font-semibold text-black-800 pb-2" : "block font-semibold text-black-800 pb-2";
        })
        selects.forEach((select) => {
            select.classList = isDark ? "w-full p-2 border border-orange-800 rounded" : "w-full p-2 border border-orange-400 rounded";
        });
        localStorage.setItem('theme', isDark ? 'dark' : 'light'); // save the preference into localstorage, if isDark = true, dark if not, lightS
    }

    // When the page is loaded, we apply the saved theme from localstorage
    document.addEventListener("DOMContentLoaded", () => {
        const storedTheme = localStorage.getItem('theme');
        const isDark = storedTheme === 'dark';
        toggleTheme(isDark); // we call our function to toggle theme
    });

    // When the day/night button is clicked, we modify our preferences and toggle theme again
    button.addEventListener('click', () => {
        const isDark = html.classList.contains('dark');
        toggleTheme(!isDark);  // we toggle the opposite theme
    });

