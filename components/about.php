<div class="container toggable mx-auto mt-10 p-8 mb-10 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-2xl shadow-2xl max-w-2xl lg:max-w-4xl border border-gray-200 dark:border-gray-700">

    <h2 class="text-orange-600 dark:text-orange-500 text-4xl font-black mb-6 text-center tracking-tight">Chagas Harmonization Tool</h2>
    
    <p class="mt-4 mb-6 font-medium text-gray-700 dark:text-gray-200 text-center" data-i18n="about_desc">Here you will find all the information you need before proceeding to use this app.</p>

    <details class="mt-5 border-2 border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-all duration-300">
        <summary class="w-full font-bold p-4 text-left bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 text-gray-800 dark:text-white hover:from-gray-200 hover:to-gray-300 dark:hover:from-gray-700 dark:hover:to-gray-600 cursor-pointer transition-all duration-200" data-i18n="about_sec_4">
            What is the Chagas disease?
        </summary>
        <div class="p-6 bg-white dark:bg-gray-800/50 text-gray-700 dark:text-gray-200">
            <p class="dark:text-white leading-relaxed" data-i18n="about4">Chagas disease is a tropical parasitic illness caused by 'Trypanosoma cruzi', usually spread by triatomine bugs, endemic of South-American regions. It often starts with mild symptoms or mostly unnoticed but, if untreated, it can become a chronic disease developing serious heart or digestive problems.</p>
            <p class="dark:text-white mt-4 leading-relaxed" data-i18n="about4_2">Chagas disease is one of the many NTDs (Neglected Tropical Diseases) and faces a big problem in the form of not having a well-established general or global consensus for the diagnose and classification of chronic patients severity levels.</p>
            <p class="dark:text-white mt-4 leading-relaxed" data-i18n="about4_3">These issues, as well as the different classification systems we currently dispose of are covered and expanded further in this journal:</p><span class="dark:text-white font-semibold"><a href="https://journals.plos.org/plosntds/article?id=10.1371/journal.pntd.0012367" target="_blank" class="underline hover:text-orange-600 dark:hover:text-orange-500 transition-colors">Losada Galván et al., PLOS NTD, 2024 – doi:10.1371/journal.pntd.0012367</a></span>        
        </div>
    </details>

    <details class="mt-5 border-2 border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-all duration-300">
        <summary class="w-full font-bold p-4 text-left bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 text-gray-800 dark:text-white hover:from-gray-200 hover:to-gray-300 dark:hover:from-gray-700 dark:hover:to-gray-600 cursor-pointer transition-all duration-200" data-i18n="about_sec_1">
            What is this app for?
        </summary>
        <div class="p-6 bg-white dark:bg-gray-800/50 text-gray-700 dark:text-gray-200">
            <p class="dark:text-white leading-relaxed" data-i18n="about1">Chagas Harmonization Tool is an application designed to tackle the previously-mentioned problem by trying to unify a way of entering clinical data in a form-like page to get the results of the Kuschnir, 2nd Brazilian Consenus, Latin-American and SBC Guidelines classifications at the same time and compare the results.</p>
            <p class="dark:text-white mt-4 leading-relaxed" data-i18n="about1_2">To use the app properly, complete the form as described in the 'Classification' page with the inputs you want and then click on the 'Send' button, highlighted in orange at the bottom of the page.</p>
        </div>
    </details>

    <details class="mt-5 border-2 border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-all duration-300">
        <summary class="w-full font-bold p-4 text-left bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 text-gray-800 dark:text-white hover:from-gray-200 hover:to-gray-300 dark:hover:from-gray-700 dark:hover:to-gray-600 cursor-pointer transition-all duration-200" data-i18n="about_sec_3">
            Classification assumptions
        </summary>
        <div class="p-6 bg-white dark:bg-gray-800/50 text-gray-700 dark:text-gray-200">
            <p class="dark:text-white leading-relaxed" data-i18n="about3">In the absence of a standardized consensus for several classification scenarios, certain inputs have been interpreted or assumed at our discretion. Below is a list of the assumptions made:</p>
            <ul class="mt-5 list-disc ml-6 mr-6 space-y-3">
                <li class="dark:text-white leading-relaxed">
                    <strong class="text-orange-600 dark:text-orange-500" data-i18n="kuschnir_classification">Kuschnir classification:</strong>
                    <span data-i18n="kuschnir_li">We assumed a '0' classification doesn't require a 'normal' X-Ray input if both Symptoms and ECG don't have altered values.</span>
                </li>
                <li class="dark:text-white leading-relaxed">
                    <strong class="text-orange-600 dark:text-orange-500" data-i18n="brazilian_classification">2nd Brazilian Consenus classification:</strong>
                    <span data-i18n="brazilian_li">A new classification value not originally present in the classification table was added for cases of no affectation, '0'. We assumed that in a case of 'C' value, it is not required to input Chagas suggestive ECG findings. We also assumed that, in a case of normal inputs but CHF Symptoms its value will be treated as a '0'.</span>
                </li>
                <li class="dark:text-white leading-relaxed">
                    <strong class="text-orange-600 dark:text-orange-500" data-i18n="la_classification">Latin-American classification:</strong>
                    <span data-i18n="la_li">LVEF values 'normal' and 'reduced' are not strictally defined. We assumed a 45% threshold for normality. We also assumed that, in a 'C' value case, it is not mandatory to enter data for ECG findings or Ecocardio and that in a case of normal inputs but CHF Symptoms its value will be treated as an 'A'.</span>
                </li>
                <li class="dark:text-white leading-relaxed">
                    <strong class="text-orange-600 dark:text-orange-500" data-i18n="sbc_classification">SBC classification:</strong>
                    <span data-i18n="sbc_li">We assumed a 'B2' classification value requires a 'normal' input on X-Ray. In cases of no affectation, if the LVEF input is lower than 55%, it will be treated as a 'B2'. Also, in a 'B2' or 'B1' case it is not mandatory to enter data for a normal X-Ray.</span>
                </li>
            </ul>        
        </div>
    </details>

    <details class="mt-5 border-2 border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-all duration-300">
        <summary class="w-full font-bold p-4 text-left bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 text-gray-800 dark:text-white hover:from-gray-200 hover:to-gray-300 dark:hover:from-gray-700 dark:hover:to-gray-600 cursor-pointer transition-all duration-200" data-i18n="about_sec_2">
            References and external links
        </summary>
        <div class="p-6 bg-white dark:bg-gray-800/50 text-gray-700 dark:text-gray-200">
            <p class="dark:text-white leading-relaxed" data-i18n="about2">Learn more about Chagas disease:</p>
            <p class="dark:text-white mt-3"><a href="https://infochagas.org/" target="_blank" class="underline hover:text-orange-600 dark:hover:text-orange-500 font-semibold transition-colors">https://infochagas.org/</a></p>        
        </div>
    </details>

</div>