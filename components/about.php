<div class="container toggable mx-auto mt-10 p-6 mb-10 bg-gray-100 dark:bg-gray-800 rounded-lg shadow-md max-w-3xl">

    <h2 class="text-orange-600 text-3xl font-extrabold mb-4 text-center">Chagas Harmonization Tool</h2>
    
    <p class="mt-3 mb-3 font-semibold dark:text-white" data-i18n="about_desc">Here you will find all the information you need before proceeding to use this app.</p>

    <details class="mt-4 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
        <summary class="w-full font-semibold p-3 text-left bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white hover:bg-gray-300 dark:hover:bg-gray-600 cursor-pointer font-medium" data-i18n="about_sec_4">
            What is the Chagas disease?
        </summary>
        <div class="p-4 bg-gray-50 dark:bg-gray-700/50 text-gray-700 dark:text-gray-200">
            <p class="dark:text-white" data-i18n="about4">Chagas disease is a tropical parasitic illness caused by 'Trypanosoma cruzi', usually spread by triatomine bugs, endemic of South-American regions. It often starts with mild symptoms or mostly unnoticed but, if untreated, it can become a chronic disease developing serious heart or digestive problems.</p>
            <p class="dark:text-white mt-4" data-i18n="about4_2">Chagas disease is one of the many NTDs (Neglected Tropical Diseases) and faces a big problem in the form of not having a well-established general or global consensus for the diagnose and classification of chronic patients severity levels.</p>
            <p class="dark:text-white mt-4" data-i18n="about4_3">These issues, as well as the different classification systems we currently dispose of are covered and expanded further in Irene Losada's paper:</p><span class="dark:text-white font-semibold"><a href="https://drive.google.com/file/d/1bzqSaidY4T7NaXUtzwBXle9FEv3fOPgT/view?usp=sharing" target="_blank" class="underline hover:text-orange-600">https://drive.google.com/file/d/1bzqSaidY4T7NaXUtzwBXle9FEv3fOPgT/view?usp=sharing</a></span>        
        </div>
    </details>

    <details class="mt-4 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
        <summary class="w-full font-semibold p-3 text-left bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white hover:bg-gray-300 dark:hover:bg-gray-600 cursor-pointer font-medium" data-i18n="about_sec_1">
            What is this app for?
        </summary>
        <div class="p-4 bg-gray-50 dark:bg-gray-700/50 text-gray-700 dark:text-gray-200">
            <p class="dark:text-white" data-i18n="about1">Chagas Harmonization Tool is an application designed to tackle the previously-mentioned problem by trying to unify a way of entering clinical data in a form-like page to get the results of the Kuschnir, 2nd Brazilian Consenus, Latin-American and SBC Guidelines classifications at the same time and compare the results.</p>
            <p class="dark:text-white mt-4" data-i18n="about1_2">To use the app properly, complete the form as described in the 'Classification' page with the inputs you want and then click on the 'Send' button, highlighted in orange at the bottom of the page.</p>
        </div>
    </details>

    <details class="mt-4 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
        <summary class="w-full font-semibold p-3 text-left bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white hover:bg-gray-300 dark:hover:bg-gray-600 cursor-pointer font-medium" data-i18n="about_sec_3">
            Classification assumptions
        </summary>
        <div class="p-4 bg-gray-50 dark:bg-gray-700/50 text-gray-700 dark:text-gray-200">
            <p class="dark:text-white" data-i18n="about3">In the absence of a standardized consensus for several classification scenarios, certain inputs have been interpreted or assumed at our discretion. Below is a list of the assumptions made:</p>
            <ul class="mt-4 list-disc ml-6 mr-6 space-y-2">
                <li class="dark:text-white">
                    <strong data-i18n="kuschnir_classification">Kuschnir classification:</strong>
                    <span data-i18n="kuschnir_li">We assumed a '0' classification doesn't require a 'normal' X-Ray input if both Symptoms and ECG don't have altered values.</span>
                </li>
                <li class="dark:text-white">
                    <strong data-i18n="brazilian_classification">2nd Brazilian Consenus classification:</strong>
                    <span data-i18n="brazilian_li">A new classification value not originally present in the classification table was added for cases of no affectation, '0'. We assumed that in a case of 'C' value, it is not required to input Chagas suggestive ECG findings. We also assumed that, in a case of normal inputs but CHF Symptoms its value will be treated as a '0'.</span>
                </li>
                <li class="dark:text-white">
                    <strong data-i18n="la_classification">Latin-American classification:</strong>
                    <span data-i18n="la_li">LVEF values 'normal' and 'reduced' are not strictally defined. We assumed a 45% threshold for normality. We also assumed that, in a 'C' value case, it is not mandatory to enter data for ECG findings or Ecocardio and that in a case of normal inputs but CHF Symptoms its value will be treated as an 'A'.</span>
                </li>
                <li class="dark:text-white">
                    <strong data-i18n="sbc_classification">SBC classification:</strong>
                    <span data-i18n="sbc_li">We assumed a 'B2' classification value requires a 'normal' input on X-Ray. In cases of no affectation, if the LVEF input is lower than 55%, it will be treated as a 'B2'. Also, in a 'B2' or 'B1' case it is not mandatory to enter data for a normal X-Ray.</span>
                </li>
            </ul>        
        </div>
    </details>

    <details class="mt-4 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
        <summary class="w-full font-semibold p-3 text-left bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white hover:bg-gray-300 dark:hover:bg-gray-600 cursor-pointer font-medium" data-i18n="about_sec_2">
            References and external links
        </summary>
        <div class="p-4 bg-gray-50 dark:bg-gray-700/50 text-gray-700 dark:text-gray-200">
            <p class="dark:text-white" data-i18n="about2">Learn more about Chagas disease:</p>
            <p class="dark:text-white"><a href="https://infochagas.org/" target="_blank" class="underline hover:text-orange-600 font-semibold">https://infochagas.org/</a></p>        
        </div>
    </details>

</div>