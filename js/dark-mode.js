// Document attributes
const icon = document.getElementById('theme-icon');
const text = document.getElementById('theme-text');
const html = document.documentElement;
const body = document.querySelector("body");
const toggable = document.querySelectorAll(".toggable");
const labels = document.querySelectorAll("label");
const labelMarkers = document.querySelectorAll("#marker");
const formElements = document.querySelectorAll(".form-element");
const formContainers = document.querySelectorAll(".form-container");
const buttons = document.querySelectorAll('.theme-toggle');

/**
 * Function that toggles the theme
 * @param {boolean} isDark 
 */
function toggleTheme(isDark) {
    
    html.classList.toggle('dark', isDark);
    
    if (icon) icon.textContent = isDark ? '🌙' : '☀️';
    if (text) text.textContent = isDark ? 'Mode' : 'Mode';

    const h2 = document.querySelector("h2");
    if (h2) {
        h2.classList = isDark ? "text-orange-500 text-3xl font-extrabold mb-4 text-center" 
                              : "text-orange-600 text-3xl font-extrabold mb-4 text-center";
    }

    const inform = document.getElementById("inform");
    if (inform) {
        inform.classList = isDark ? "text-white mt-4 mb-6 text-sm font-semibold italic"
                                  : "text-gray-800 mt-4 mb-6 text-sm font-semibold italic";
    }

    buttons.forEach(button => {
        button.classList = isDark ? 
            "block text-center text-white dark py-2 px-6 bg-gray-800 rounded-lg transition duration-300 hover:ring-2 hover:ring-blue-300 hover:scale-105" :
            "block text-center text-white py-2 px-6 bg-blue-500 rounded-lg transition duration-300 hover:ring-2 hover:ring-blue-300 hover:scale-105";
    });

    body.classList = isDark ? "bg-gray-900" : "bg-white";

    toggable.forEach(element => {
        element.classList = isDark ? 
            "container toggable mx-auto mt-10 p-6 bg-gray-800 rounded-lg shadow-md max-w-lg" :
            "container toggable mx-auto mt-10 p-6 bg-gray-100 rounded-lg shadow-md max-w-lg";
    });

    formContainers.forEach(formContainer => {
        formContainer.classList = isDark ? "form-container bg-gray-700 p-4 rounded-md shadow" 
                                         : "form-container bg-white p-4 rounded-md shadow";
    });

    labels.forEach(label => {
        label.classList = isDark ? "block font-medium text-white pb-2" 
                                 : "block font-medium text-gray-800 pb-2";
    });

    labelMarkers.forEach(labelMarker => {
        labelMarker.classList = isDark ? "block font-bold text-orange-500 underline pb-2" 
                                       : "block font-bold text-orange-600 underline pb-2";
    });

    formElements.forEach(element => {
        element.classList = isDark ? 
            "w-full p-2 border border-orange-300 bg-gray-700 text-white rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400" :
            "w-full p-2 border border-orange-400 bg-white text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500";
    });

    localStorage.setItem('theme', isDark ? 'dark' : 'light');
}

// Apply saved theme
document.addEventListener("DOMContentLoaded", () => {
    const storedTheme = localStorage.getItem('theme');
    const isDark = storedTheme === 'dark';
    toggleTheme(isDark);
});

// Toggle theme on button click
buttons.forEach(button => {
    button.addEventListener('click', () => {
        const isDark = html.classList.contains('dark');
        toggleTheme(!isDark);
    });
});
