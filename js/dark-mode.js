// // Document attributes
// const icon = document.getElementById('theme-icon');
// const text = document.getElementById('theme-text');
// const html = document.documentElement;
// const body = document.querySelector("body");
// const toggable = document.querySelectorAll(".toggable");
// const labels = document.querySelectorAll("label");
// const buttons = document.querySelectorAll('.theme-toggle');
// const formElements = document.querySelectorAll(".form-element");

// /**
//  * Function that toggles the theme
//  * @param {boolean} isDark 
//  */
// function toggleTheme(isDark) {
//     html.classList.toggle('dark', isDark);
    
//     if (icon) icon.textContent = isDark ? '🌙' : '☀️';
//     if (text) text.textContent = isDark ? 'Mode' : 'Mode';

//     const h2 = document.querySelector("h2");
//     if (h2) {
//         h2.className = isDark ? "text-orange-500 text-3xl font-extrabold mb-4 text-center" 
//                               : "text-orange-600 text-3xl font-extrabold mb-4 text-center";
//     }

//     const inform = document.getElementById("inform");
//     if (inform) {
//         inform.className = isDark ? "text-white mt-4 mb-6 text-sm font-semibold italic"
//                                   : "text-gray-800 mt-4 mb-6 text-sm font-semibold italic";
//     }

//     buttons.forEach(button => {
//         button.className = isDark ? 
//             "block text-center text-white dark py-2 px-6 bg-gray-800 rounded-lg transition duration-300 hover:ring-2 hover:ring-blue-300 hover:scale-105" :
//             "block text-center text-white py-2 px-6 bg-blue-500 rounded-lg transition duration-300 hover:ring-2 hover:ring-blue-300 hover:scale-105";
//     });

//     body.className = isDark ? "bg-gray-900" : "bg-white";

//     const aboutParagraphs = document.querySelectorAll(".about");
//     aboutParagraphs.forEach(p => {
//         p.className = isDark ? "about text-white" : "about text-black-800";
//     })

//     toggable.forEach(element => {
//         element.className = isDark ? 
//             "container toggable mx-auto mt-10 p-6 bg-gray-800 rounded-lg shadow-md max-w-lg" :
//             "container toggable mx-auto mt-10 p-6 bg-gray-100 rounded-lg shadow-md max-w-lg";
//     });

//     document.querySelectorAll(".form-container").forEach(formContainer => {
//         formContainer.className = isDark ? "form-container bg-gray-700 p-4 rounded-md shadow" 
//                                          : "form-container bg-white p-4 rounded-md shadow";
//     });

//     labels.forEach(label => {
//         label.className = isDark ? "block font-medium text-white pb-2" 
//                                  : "block font-medium text-gray-800 pb-2";
//     });

//     document.querySelectorAll("#marker").forEach(labelMarker => {
//         labelMarker.className = isDark ? "block font-bold text-orange-400 underline pb-2" 
//                                        : "block font-bold text-orange-600 underline pb-2";
//     });

//     formElements.forEach(element => {
//         element.className = isDark ? 
//             "w-full p-2 border border-orange-300 bg-gray-700 text-white rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400" :
//             "w-full p-2 border border-orange-400 bg-white text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500";
//     });

//     localStorage.setItem('theme', isDark ? 'dark' : 'light');
// }

// // Function to apply theme from localStorage
// function applyStoredTheme() {
//     const storedTheme = localStorage.getItem('theme') === 'dark';
//     toggleTheme(storedTheme); 
// }

// // Apply theme when DOM is loaded
// document.addEventListener("DOMContentLoaded", applyStoredTheme);

// // Toggle theme on button click (only if buttons exist)
// if (buttons.length > 0) {
//     buttons.forEach(button => {
//         button.addEventListener('click', () => {
//             const isDark = html.classList.contains('dark');
//             toggleTheme(!isDark);
//         });
//     });
// }

// // Expose theme functions globally
// window.getCurrentTheme = () => html.classList.contains('dark');
// window.applyStoredTheme = applyStoredTheme;
