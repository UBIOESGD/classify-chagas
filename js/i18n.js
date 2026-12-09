/**
 * This script natively translates all the fields in the page using a dictionary for all possible
 * languages. Each translation label corresponds to their 'data_18n' in the HTML
 */

// Translation dict
const translations = {
    en: { // english

        classification: "CLASSIFICATION", // navbar
        about: "ABOUT",
        mode: "Mode",

        popup_message: "This site uses cookies to achieve its intended functionality. Edit your preferences below, or learn more by clicking 'Cookie Policy'.", // cookie popup
        popup_functional: "Functional Cookies",
        popup_analytics: "Analytic Cookies",
        popup_purpose_mandatory: "Mandatory",
        popup_purpose_optional: "Optional",
        popup_button: "Confirm your choices",
        cookies_popup: "Cookie Policy",

        form_title: "Classification Form", // form
        form_info: "Fill in the fields with the available information about the patient. Although most fields are not mandatory, the more data you enter, the more accurate the result will be and the fewer assumptions the application will have to make. If essential information is missing, it may not be possible to generate a classification. To learn about the assumptions applied when data is missing, see the <a href='index.php?action=about' class='hover:underline text-[#ff8100] font-semibold transition-colors'>about</a> page.",
        required_text: "* This field is required.",
        symptoms_label: "Symptoms:",
        nyha_label: "NYHA:",
        ecg_label: "ECG / Holter Findings:",
        xray_label: "X-Ray:",
        eco_label: "Echocardiography:",
        eco_note: "The definition of a relevant echocardiographic abnormality is not consistently specified across the original classification systems. Findings such as regional ventricular wall motion abnormalities and left ventricular systolic dysfunction are particularly relevant in Chagas cardiomyopathy. The interpretation of echocardiographic findings and their attribution to Chagas cardiomyopathy remain the responsibility of the evaluating physician.",
        lvef_label: "LVEF (%):",
        mri_label: "Cardiac MRI:",
        no_symptoms: "No symptoms",
        dizziness: "Dizziness",
        syncope: "Syncope",
        palpitations: "Palpitations",
        peripheral_edema: "Peripheral edema (CHF)",
        wheezing: "Wheezing (CHF)",
        fatigue: "Fatigue (CHF)",
        abdominal_distention: "Abdominal distention (CHF)",
        weight_gain: "Weight gain (CHF)",
        dyspnea: "Dyspnea (CHF)",
        chest_pain: "Chest pain",
        nyha1: "(I) No limitation of physical activity. Ordinary physical activity does not cause undue fatigue, palpitation or shortness of breath.",
        nyha2: "(II) Slight limitation of physical activity. Comfortable at rest. Ordinary physical activity results in fatigue, palpitation, shortness of breath or chest pain.",
        nyha3: "(III) Marked limitation of physical activity. Comfortable at rest. Less than ordinary activity causes fatigue, palpitation, shortness of breath or chest pain.",
        nyha4: "(IV) Symptoms of heart failure at rest. Any physical activity causes further discomfort.",
        normal_sinus: "Normal sinus rythm",
        sinus_brad: "Sinus bradycardia (Heart rate between 41-50 bpm)",
        heart_rate_40: "Bradycardia (Heart rate <= 40 bpm)",
        sinus_node: "Sinus node dysfunction",
        sinus_arrhythmia: "Sinus arrhythmia (non-respiratory)",
        sinus_tachycardia: "Sinus tachycardia",
        migratory_atrial: "Migratory atrial pacemaker",
        af_flutter: "AF: Atrial fibrillation / Flutter",
        pacemaker: "Pacemaker rhythm",
        ves: "VES: Isolated monomorphic ventricular extrasystoles",
        cva: "Ventricular arrhythmias (polymorphic/repetitive ventricular extrasystoles, nonsustained/sustained ventricular tachycardia or ventricular fibrillation)",
        first_degree_avb: "AVB: First degree atrioventricular block",
        irbb: "IRBB: Incomplete right bundle branch block",
        lafb: "LAFB: Left anterior fascicular block",
        other_avb: "Complete or 2nd degree AVB",
        bbb: "Complete right/left bundle branch block",
        st_t_changes: "Non-specific ST-T changes",
        t_changes: "Primary T wave changes",
        low_voltage: "Low voltage",
        inactive_areas: "Electrically inactive zones",
        qrs_deviation_left: "QRS axis deviation to the left",
        select_opt: "-- select an option --",
        select_xray_normal: "Normal",
        select_xray_cardiomegaly: "Mild/Moderate Cardiomegaly",
        select_eco_normal: "Normal",
        select_eco_abnormal: "Abnormal",
        select_mri_normal: "Normal",
        select_mri_fibrosis: "Myocardial fibrosis",
        send_button: "Classify",


        legal: "LEGAL NOTE", // footer
        cookies: "COOKIE POLICY",
        privacy: "PRIVACY POLICY",

        about_title: "Classify Chagas - About",
        about_sec_1: "What is this application for?",
        about1: "<strong>The Chagas Harmonization Tool</strong> is an application designed to address discrepancies between classifications by attempting to standardize the way clinical data is entered through a form-like interface, in order to simultaneously obtain the results of the most widely used classifications: Kuschnir, 2nd Brazilian Consensus, I Latin-American, and SBC Guidelines.",
        about1_2: "This computational tool aims to facilitate systematic conversion between the most widely used classification systems for Chagas disease, to improve comparability and standardization in both clinical and research applications.",
        about1_3: "However, this computational tool has been developed for informational purposes only and to support data standardization. It is not a medical device, has not been designed or validated for the diagnosis, monitoring, or clinical treatment of Chagas disease, and does not replace professional clinical judgment or current medical guidelines.",
        about1_4: "All information generated by this application is based on logical rules derived from published classification systems, but may contain errors, be incomplete, or not reflect the specifics of each clinical case. The developers do not guarantee the accuracy, completeness, timeliness, or suitability of the results for clinical or research use.",
        about1_5: "Use of the tool is the sole responsibility of the user. By using this application, the user acknowledges and accepts that the developers, collaborators, and associated entities assume no responsibility for damages, losses, clinical decisions, or other direct or indirect harm resulting from the use, misuse, or interpretation of the tool or its results. For any health-related decisions, the user should refer to qualified healthcare professionals and the relevant official regulations or clinical guidelines.",
        about_sec_2: "References and external links",
        about2: "General-use links regarding Chagas disease:",
        about2_2: "Source code of the tool is publicly available on <strong>GitHub</strong>:",
        about2_3: "Additionally, the source code of v1.4.0 of the tool is available on <strong>CSUC's CORA.RDR Dataverse repository</strong>:",
        about_sec_3: "Classification assumptions & test benchmark cases",
        about3: "Below are some of the assumptions that have been adopted for the different classifications. Some classifications specify which ECG abnormalities are considered relevant and which are not, so these specifications have been taken into account:",
        about3_2: "In addition, the systems and benchmark test cases used to review the algorithm and data categorization logic are publicly available at:",
        about3_3: "<a href='https://github.com/UBIOESGD/classify-chagas/blob/main/tests/csvTestWriter/passed/benchmark_cases.csv' class='hover:underline text-[#ff8100] font-semibold transition-colors' target='_blank'>Algorithm benchmark cases</a> • <a href='https://github.com/UBIOESGD/classify-chagas/blob/main/tests/csvTestWriter/passed/benchmark_results.csv' class='hover:underline text-[#ff8100] font-semibold transition-colors' target='_blank'>Algorithm benchmark results</a>",
        kuschnir_li: "A result can be provided when minimum data is available for the <u><i>Symptoms</i></u> field in addition to either <u><i>ECG / Holter Findings</i></u> or <u><i>X-Ray</i></u>, regardless of which of these latter two receives information. If no information is entered in the different fields, normality is assumed for classification purposes. Since this classification does not specify which types of electrocardiographic abnormalities are considered relevant, any abnormality from the listed ones is considered abnormal.",
        kuschnir_classification: "<i>Kuschnir classification:</i>",
        brazilian_li: "If no information is entered in the different fields (except for the <u><i>LVEF</i></u> field, where the value must be explicitly provided), normality is assumed for classification purposes. Furthermore, since this classification only considers cases with cardiac involvement, we have artificially created a <strong><i>'0'</i></strong> class representing cases without this type of involvement.",
        brazilian_classification: "<i>2nd Brazilian Consensus classification:</i>",
        la_li: "If no information is entered in the different fields (except for the <u><i>LVEF</i></u> field, where the value must be explicitly provided), normality is assumed for classification purposes. In addition, the <strong><i>'normal'</i></strong> and <strong><i>'reduced'</i></strong> LVEF values are not specifically defined in the original classification, so we have assumed a <strong><i>45%</i></strong> cutoff to indicate normality.",
        la_classification: "<i>1st Latin-American Guidelines classification:</i>",
        sbc_li: "If no information is entered in the different fields (except for the <u><i>LVEF</i></u> field, where the value must be explicitly provided), normality is assumed for classification purposes. On the other hand, the LVEF ranges expressed as ‘open’ intervals in the classification have been converted into closed intervals to establish the limits between the different stages; using cutoffs at <strong><i>25%</i></strong>, <strong><i>40%</i></strong>, and <strong><i>54%</i></strong>.",
        sbc_classification: "<i>SBC Guidelines classification:</i>",
        about_sec_4: "What is Chagas disease and how is it classified?",
        about4: "<strong>Chagas disease is one of 21 neglected tropical diseases (NTDs).</strong> It is estimated to affect 10 million people, is endemic in 21 countries in the Americas, and is present worldwide due to increasing global mobility. It is caused by the parasite <i>Trypanosoma cruzi</i>. It can be transmitted through contact with the feces of a triatomine insect that acts as a vector, through the consumption of contaminated food, from mother to child during pregnancy or childbirth, and through blood transfusions or organ transplants.",
        about4_2: "The acute phase often goes unnoticed, and during the chronic phase of the disease, if it is not diagnosed and treated early, approximately 30% of patients will present with varying degrees of cardiac involvement and 10-20% with digestive involvement.",
        about4_3: "Over the decades, various classification systems have been developed to stage Chagas disease according to the degree of involvement, especially in cardiac manifestations. These classifications use various clinical, radiological, and electrocardiographic criteria to assess the severity of the disease. However, discrepancies between these systems pose difficulties in clinical practice and research. This can lead to variations in therapeutic decisions and hinder the comparability of research results, preventing the development of unified clinical guidelines and complicating interregional studies.",
        about_sec_5: "Proper use of the tool",
        about5: "To use the application, go to the <a href='index.php?action=form' class='hover:underline text-[#ff8100] font-semibold transition-colors'>Classification</a> page, complete the form following the instructions, and click the orange <u><i>Submit</i></u> button located at the bottom of the page. This form includes the fields required to apply the different classifications of Chagas disease, such as symptoms, ECG, chest X-ray, echocardiogram, left ventricular ejection fraction (LVEF), and cardiac magnetic resonance imaging.",
        about5_2: "Most of the fields are not mandatory, so if a test has not been performed or data is not available, you can leave them blank. However, when key information is missing, the algorithm will apply certain assumptions based on standardized criteria in order to compute some classifications. Therefore, the more data you enter, the more accurate the final result will be and the fewer assumptions the algorithm will have to make. In some cases, if the minimum essential information is not available, the application will not be able to generate any classification.",
        about_sec_6: "Credits",
        about6: "Web application developed by <a href='https://www.isglobal.org/en/our-team/-/profiles/1502' class='hover:underline text-[#ff8100] font-semibold transition-colors' target='_blank'>Susana Méndez Bartolomé</a> and <a href='https://www.isglobal.org/en/our-team/-/profiles/43805' class='hover:underline text-[#ff8100] font-semibold transition-colors' target='_blank'>Carlos Carvajal Ramos</a> from the <a href='https://www.isglobal.org/en/biostatistics-and-data-management' class='hover:underline text-[#ff8100] font-semibold transition-colors' target='_blank'>ISGlobal's Biostatistics & Data Management Unit (UBIOESGD)</a> in the support of the doctoral research of <a href='https://orcid.org/0000-0002-5122-2039' class='hover:underline text-[#ff8100] font-semibold transition-colors' target='_blank'>Irene Losada Galván</a>.",

        cookie_policy: "Cookie Policy",
        cookie_policy_1: "This website uses cookies—files downloaded to your device to store and retrieve data regarding your browsing habits. The use of functional and technical cookies is strictly necessary to guarantee security, enable navigation, and provide the requested services. These first-party cookies allow us to optimize service quality and ensure that essential functions, such as access to specific pages or features, operate correctly.",
        cookie_policy_2: "Additionally, and on an optional basis, we use third-party analytical cookies (Google Analytics) to obtain statistical information on website usage, such as the most visited sections or time spent on the site. Processing this information helps us distinguish you from other users and identify operational errors. These third-party tools may also include cookies from social networks or other external sites if you interact with such elements.",
        cookie_policy_3: "As a user, you have the right to accept or reject the use of optional cookies at any time. Withholding consent for analytical cookies will not limit your access to content nor affect the website's core functionality. For any questions or inquiries, you may contact us at the following email address or manage your preferences via: <a class='text-[#ff8100] font-semibold hover:underline' href='mailto:lopd@isglobal.org'>lopd@isglobal.org</a>",
        manage_cookies: "Manage cookies",

        wip: "Work in progress!",

        unexpected: "Something unexpected ocurred while classifiyng data. Please try again.", // results
        results_title: "Results",
        results_classification: "Classification",
        results_value: "Value",
        cannot_determine: "Cannot determine which classification based on the retrieved inputs.",
        min_kuschnir: "The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG or X-Ray.",
        min_others: "The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG.",
        assumptions: "As not enough information has been given to fully classify, assumptions has been taken. Learn more in the <a href='index.php?action=about' class='hover:underline text-[#ff8100] font-semibold transition-colors'>about</a> page.",
        taking_into_account: "Taking into account:"


    },
    es: { // español

        classification: "CLASIFICACIÓN",
        about: "ACERCA DE",
        mode: "Tema",

        popup_message: "Esta página usa cookies para su correcta funcionalidad. Edite sus preferencias abajo, o haga click en 'Política de Cookies' si quiere saber más.", // cookie popup
        popup_functional: "Cookies funcionales",
        popup_analytics: "Cookies analíticas",
        popup_purpose_mandatory: "Obligatoria/s",
        popup_purpose_optional: "Opcional/es",
        popup_button: "Confirmar las opciones",
        cookies_popup: "Política de Cookies",

        form_title: "Formulario de Clasificación",
        form_info: "Complete los campos con la información disponible sobre el paciente. Aunque la mayoría no son obligatorios, cuantos más datos se introduzcan, más preciso será el resultado y menos suposiciones deberá realizar la aplicación. Si falta información esencial, es posible que no se pueda generar una clasificación. Para conocer las suposiciones aplicadas cuando faltan datos, consulte la página <a href='index.php?action=about' class='hover:underline text-[#ff8100] font-semibold transition-colors'>Acerca de</a>.",
        required_text: "* Este campo es obligatorio.",
        symptoms_label: "Síntomas:",
        nyha_label: "Clasificación NYHA:",
        ecg_label: "Hallazgos en ECG / Holter:",
        xray_label: "Rayos-X:",
        eco_label: "Ecocardiografía:",
        eco_note: "La definición de una anomalía ecocardiográfica relevante no se especifica de manera uniforme en los distintos sistemas de clasificación originales. Hallazgos como las anomalías regionales en el movimiento de la pared ventricular y la disfunción sistólica del ventrículo izquierdo son especialmente relevantes en la miocardiopatía de Chagas. La interpretación de los hallazgos ecocardiográficos y su atribución a la miocardiopatía de Chagas son responsabilidad del médico que realiza la evaluación.",
        lvef_label: "FEVI (%):",
        mri_label: "Resonancia magnética cardíaca:",
        no_symptoms: "Sin síntomas",
        dizziness: "Mareo/s",
        syncope: "Síncope",
        palpitations: "Palpitaciones",
        peripheral_edema: "Edema periférico (IC)",
        wheezing: "Sibilancias (IC)",
        fatigue: "Fatiga (IC)",
        abdominal_distention: "Distensión abdominal (IC)",
        weight_gain: "Incremento de peso corporal (IC)",
        dyspnea: "Dísnea (IC)",
        chest_pain: "Dolor de pecho",
        nyha1: "(I) Sin limitación de la actividad física. La actividad física habitual no causa fatiga excesiva, palpitaciones ni dificultad para respirar.",
        nyha2: "(II) Ligera limitación de la actividad física. Cómodo en reposo, pero la actividad ordinaria provoca síntomas.",
        nyha3: "(III) Limitación marcada de la actividad física. Cómodo en reposo, pero actividades menores a las habituales causan síntomas.",
        nyha4: "(IV) Incapacidad para realizar cualquier actividad física sin síntomas. Síntomas presentes incluso en reposo.",
        normal_sinus: "Ritmo sinusal normal",
        sinus_brad: "Bradicardia sinusal (Frecuencia cardíaca entre 41-50 lpm)",
        heart_rate_40: "Bradicardia (Frecuencia cardíaca <= 40 lpm)",
        sinus_node: "Disfunción del nodo sinusal",
        sinus_arrhythmia: "Arritmia sinusal (no respiratoria)",
        sinus_tachycardia: "Taquicardia sinusal",
        migratory_atrial: "Marcapasos auricular migratorio",
        af_flutter: "FA: Fibrilación auricular / Flutter auricular",
        pacemaker: "Ritmo de marcapasos",
        ves: "ESV: Extrasístoles ventriculares monomórficas aisladas",
        cva: "Arritmias ventriculares (extrasístoles ventriculares polimórficas/repetitivas, taquicardia ventricular no sostenida/sostenida o fibrilación ventricular)",
        first_degree_avb: "BAV: Bloqueo auriculoventricular de primer grado",
        irbb: "BIRD: Bloqueo incompleto de la rama derecha",
        lafb: "Hemibloqueo anterior de rama izquierda",
        other_avb: "BAV completo o de 2º grado",
        bbb: "Bloqueo completo de rama derecha y/o izquierda",
        st_t_changes: "Cambios inespecíficos en el segmento ST-T",
        t_changes: "Cambios primarios en la onda T",
        low_voltage: "Voltajes bajos",
        inactive_areas: "Zonas eléctricamente inactivas",
        qrs_deviation_left: "Desviación a la izquierda del eje medio de QRS",
        select_opt: "-- seleccione una opción --",
        select_xray_normal: "Normal",
        select_xray_cardiomegaly: "Cardiomegalia Leve/Moderada",
        select_eco_normal: "Normal",
        select_eco_abnormal: "Anormal/Alterado",
        select_mri_normal: "Normal",
        select_mri_fibrosis: "Fibrosis miocárdica",
        send_button: "Clasificar",

        legal: "AVISO LEGAL", // footer
        cookies: "POLÍTICA DE COOKIES",
        privacy: "POLÍTICA DE PRIVACIDAD",

        about_title: "Classify Chagas - Acerca de",
        about_sec_1: "¿Para qué sirve esta aplicación?",
        about1: "<strong>Chagas Harmonization Tool (Herramienta de Armonización de Chagas)</strong> es una aplicación diseñada para abordar las discrepancias entre clasificaciones, intentando unificar la forma en que se introducen los datos clínicos a través de una interfaz similar a un formulario, con el fin de obtener simultáneamente los resultados de las clasificaciones más utilizadas: Kuschnir, 2nd Brazilian Consensus, I Latin-American y SBC Guidelines.",
        about1_2: "Esta herramienta computacional pretende facilitar la conversión sistemática entre los sistemas de clasificación más utilizados para la enfermedad de Chagas, para mejorar la comparabilidad y la estandarización tanto en aplicaciones clínicas como de investigación.",
        about1_3: "Sin embargo, esta herramienta computacional ha sido desarrollada con fines exclusivamente informativos y de apoyo a la estandarización de datos. No es un producto sanitario, no ha sido diseñada ni validada para el diagnóstico, seguimiento ni tratamiento clínico de la enfermedad de Chagas, y no sustituye el juicio clínico profesional ni las guías médicas vigentes.",
        about1_4: "Toda la información generada por esta aplicación se basa en reglas lógicas derivadas de sistemas de clasificación publicados, pero puede contener errores, estar incompleta o no reflejar las especificidades de cada caso clínico. Los desarrolladores no garantizan la exactitud, integridad, actualidad ni adecuación de los resultados para su uso clínico o investigador.",
        about1_5: "El uso de la herramienta se realiza bajo la única responsabilidad del usuario. Al utilizar esta aplicación, el usuario reconoce y acepta que los desarrolladores, colaboradores y entidades asociadas no asumen ninguna responsabilidad por daños, pérdidas, decisiones clínicas u otros perjuicios directos o indirectos derivados del uso, mal uso o interpretación de la herramienta o de sus resultados. Para cualquier decisión relacionada con la salud, el usuario debe remitirse a profesionales sanitarios cualificados y a las normativas o guías clínicas oficiales pertinentes.",
        about_sec_2: "Referencias y enlaces externos",
        about2: "Enlaces de uso general en materia sobre la enfermedad de Chagas:",
        about2_2: "El código fuente de la herramienta está disponible de forma pública en <strong>GitHub</strong>:",
        about2_3: "Adicionalmente, el código fuente de la versión 1.4.0 de la herramienta está disponible en el <strong>repositorio de Dataverse de CSUC - CORA.RDR</strong>:",
        about_sec_3: "Criterios asumidos para la clasificación y tests de casos de prueba",
        about3: "A continuación detallamos algunas de las suposiciones que se han adoptado para las distintas clasificaciones. Algunas clasificaciones especifican qué alteraciones del ECG se consideran relevantes y cuáles no, de forma que se han computado esas especificaciones:",
        about3_2: "En caso de dudas adicionales, los sistemas y casos de prueba generados para corregir y pulir el algoritmo junto a la lógica de categorización de los datos están disponibles de forma pública en:",
        about3_3: "<a href='https://github.com/UBIOESGD/classify-chagas/blob/main/tests/csvTestWriter/passed/benchmark_cases.csv' class='hover:underline text-[#ff8100] font-semibold transition-colors' target='_blank'>Casos de prueba del algoritmo</a> • <a href='https://github.com/UBIOESGD/classify-chagas/blob/main/tests/csvTestWriter/passed/benchmark_results.csv' class='hover:underline text-[#ff8100] font-semibold transition-colors' target='_blank'>Resultado de los casos de prueba</a>",
        kuschnir_li: "Se permite dar un resultado en presencia de datos mínimos sobre los campos <u><i>Síntomas</i></u> en adición a <u><i>Hallazgos en ECG / Holter</i></u> o <u><i>Rayos-X</i></u>, sin importar cuál de estos dos últimos recibe información. Si no se introduce información en los diferentes campos, se asume normalidad a efectos de clasificación. Dado que esta clasificación no especifica el tipo de alteraciones electrocardiográficas que se consideran relevantes, se considera anormal cualquier alteración de las listadas.",
        kuschnir_classification: "<i>Clasificación Kuschnir:</i>",
        brazilian_li: "Si no se introduce información en los diferentes campos (excepto para el campo <u><i>FEVI</i></u>, donde el valor se ha de expresar de forma explícita), se asume normalidad a efectos de clasificación. Por otra parte, dado que esta clasificación sólo tiene en cuenta casos de afectación cardiológica, hemos creado artificialmente una clase <strong><i>‘0’</i></strong> que representaría a los casos sin afectación de este tipo.",
        brazilian_classification: "<i>Clasificación 2nd Brazilian Consensus:</i>",
        la_li: "Si no se introduce información en los diferentes campos (excepto para el campo <u><i>FEVI</i></u>, donde el valor se ha de expresar de forma explícita), se asume normalidad a efectos de clasificación. A parte, los valores de la FEVI <strong><i>'normal'</i></strong> y <strong><i>'reducida'</i></strong> no se definen de forma específica en la clasificación original, por lo que hemos asumido un corte del <strong><i>45%</i></strong> para indicar normalidad.",
        la_classification: "<i>Clasificación I Latin-American Guidelines:</i>",
        sbc_li: "Si no se introduce información en los diferentes campos (excepto para el campo <u><i>FEVI</i></u>, donde el valor se ha de expresar de forma explícita), se asume normalidad a efectos de clasificación. Por otro lado, los rangos de la FEVI expresados en la clasificación como ‘abiertos’ se han convertido en rangos cerrados para establecer los límites entre los diferentes estadíos; cortando entre el <strong><i>25%</i></strong>, el <strong><i>40%</i></strong> y el <strong><i>54%</i></strong>.",
        sbc_classification: "<i>Clasificación SBC Guidelines:</i>",
        about_sec_4: "¿Qué es y cómo se clasifica la enfermedad de Chagas?",
        about4: "<strong>La enfermedad de Chagas es una de las 21 enfermedades tropicales desatendidas</strong> (NTDs, por sus siglas en inglés), se estima que afecta a 10 millones de personas, siendo endémica en 21 países del continente americano y presente en todo el mundo en relación con la creciente movilidad global. Causada por el parásito <i>Trypanosoma cruzi</i>. Se puede transmitir a través del contacto con las heces de un insecto triatomino que actúa como vector, a través del consumo de alimentos contaminados, de madre a hijo durante el embarazo o el parto y a través de transfusiones de sangre o trasplante de órganos.",
        about4_2: "La fase aguda suele pasar desapercibida y durante la fase crónica de la enfermedad, si no es diagnosticada y tratada precozmente, aproximadamente 30% presentarán diferentes grados de afectación cardiológica y un 10-20% afectación digestiva.",
        about4_3: "A lo largo de las décadas, se han desarrollado diversos sistemas de clasificación para estadificar la enfermedad de Chagas* en función del grado de afectación, especialmente en las manifestaciones cardíacas. Estas clasificaciones emplean diversos criterios clínicos, radiológicos y electrocardiográficos para evaluar la gravedad de la enfermedad. Sin embargo, las discrepancias entre estos sistemas plantean dificultades en la práctica clínica y la investigación. Ello puede dar lugar a variaciones en las decisiones terapéuticas y a dificultar la comparabilidad de los resultados de las investigaciones, lo que impide el desarrollo de directrices clínicas unificadas y complica los estudios interregionales.",
        about_sec_5: "Uso correcto de la herramienta",
        about5: "Para utilizar la aplicación, acceda a la página <a href='index.php?action=form' class='hover:underline text-[#ff8100] font-semibold transition-colors'>Clasificación</a>, complete el formulario siguiendo las indicaciones y pulse el botón <u><i>Enviar</i></u>, de color naranja, situado al final de la página. Dicho formulario incluye los campos necesarios para aplicar las distintas clasificaciones de la enfermedad de Chagas, como síntomas, ECG, radiografía de tórax, ecocardiograma, fracción de eyección del ventrículo izquierdo (FEVI) y resonancia magnética cardiaca.",
        about5_2: "La mayoría de los campos no son obligatorios, por lo que, si alguna prueba no se ha realizado o no se dispone de datos, es posible dejarlos en blanco. No obstante, cuando falte información clave, el algoritmo aplicará ciertas suposiciones basadas en criterios estandarizados para poder computar algunas clasificaciones. Por tanto, cuantos más datos se introduzcan, más preciso será el resultado final y menos suposiciones deberá realizar el algoritmo; en algunos casos, si no se dispone de información mínima indispensable, la aplicación no podrá generar ninguna clasificación.",
        about_sec_6: "Créditos",
        about6: "Aplicación web desarrollada por <a href='https://www.isglobal.org/en/our-team/-/profiles/1502' class='hover:underline text-[#ff8100] font-semibold transition-colors' target='_blank'>Susana Méndez Bartolomé</a> y <a href='https://www.isglobal.org/en/our-team/-/profiles/43805' class='hover:underline text-[#ff8100] font-semibold transition-colors' target='_blank'>Carlos Carvajal Ramos</a>, pertenecientes a la <a href='https://www.isglobal.org/en/biostatistics-and-data-management' class='hover:underline text-[#ff8100] font-semibold transition-colors' target='_blank'>Unidad de Bioestadística y Gestión de Datos de ISGlobal (UBIOESGD)</a> en soporte a la investigación doctoral de <a href='https://orcid.org/0000-0002-5122-2039' class='hover:underline text-[#ff8100] font-semibold transition-colors' target='_blank'>Irene Losada Galván</a>.",

        cookie_policy: "Política de Cookies",
        cookie_policy_1: "Este sitio web utiliza cookies, archivos que se descargan en su dispositivo para almacenar y recuperar datos sobre su navegación. El uso de cookies funcionales y técnicas es estrictamente necesario para garantizar la seguridad, permitir la navegación y prestar los servicios solicitados. Estas cookies propias nos permiten optimizar la calidad del servicio y asegurar que funciones esenciales, como el acceso a determinadas páginas o funcionalidades operen correctamente.",
        cookie_policy_2: "Asimismo, y de forma opcional, utilizamos cookies de análisis de terceros (Google Analytics) para obtener información estadística sobre el uso de la web, como las secciones más visitadas o el tiempo de permanencia. El tratamiento de esta información nos ayuda a distinguirle de otros usuarios e identificar errores de funcionamiento. Estas herramientas de terceros pueden incluir también cookies de redes sociales u otras páginas externas si interactúa con dichos elementos.",
        cookie_policy_3: "Como usuario, tiene la facultad de aceptar o rechazar el uso de las cookies opcionales en cualquier momento. La denegación del consentimiento para las cookies de análisis no limitará el acceso al contenido ni afectará a la funcionalidad principal del sitio web. Para cualquier duda o consulta, puede contactar con nosotros en la siguiente dirección de correo, o editar sus preferencias de cookies desde: <a class='text-[#ff8100] font-semibold hover:underline' href='mailto:lopd@isglobal.org'>lopd@isglobal.org</a>",
        manage_cookies: "Gestionar cookies",

        wip: "¡En construcción!",

        unexpected: "Ha ocurrido un error inesperado mientras se clasificaban los datos. Por favor, inténtelo de nuevo.",
        results_title: "Resultados",
        results_classification: "Clasificación",
        results_value: "Valor",
        cannot_determine: "No se ha podido determinar el valor basándonos en los datos recibidos.",
        min_kuschnir: "Los criterios mínimos de clasificación no se han cumplido. Por favor, introduce datos mínimo para los Síntomas y ECG o Rayos-X.",
        min_others: "Los criterios mínimos de clasificación no se han cumplido. Por favor, introduce datos mínimo para los Síntomas y ECG.",
        assumptions: "No se ha introducido suficiente información para clasificar correctamente, así que se han asumido ciertos criterios. Consulte la página <a href='index.php?action=about' class='hover:underline text-[#ff8100] font-semibold transition-colors'>Acerca de</a> para saber como funciona.",
        taking_into_account: "Teniendo en cuenta:"

    }
};

/**
 * Main function that processes the translation of the page for each element
 * that can be translated with the "data-i18n" tag, saving it to localStorage
 * for persistence between pages.
 * @param {string} lang as the language from the dict 
 */
function translatePage(lang) {
    localStorage.setItem("lang", lang); // save config in localstorage
    document.getElementById("language-selector").value = lang; // sync both language selectors
    document.getElementById("mobile-language-selector").value = lang;
    const privacyLink = document.getElementById("privacy_policy");
    const legalLink = document.getElementById("legal_note");
    if (lang == "es") {
        privacyLink.href = "https://www.isglobal.org/es/privacy-policy";
        legalLink.href = "https://www.isglobal.org/es/legal-warning";
    }
    document.querySelectorAll("[data-i18n]").forEach(el => { // for each element we translate
        el.innerHTML = translations[lang][el.dataset.i18n];
    });
    const languageChangeEvent = new CustomEvent('languageChanged', { // dispatch custom event for results page translation
        detail: { language: lang }
    });
    document.dispatchEvent(languageChangeEvent);
}

// Event listener for page loaded translating to the saved language in localstorage
document.addEventListener("DOMContentLoaded", () => {
    const lang = localStorage.getItem("lang") || "en";
    document.getElementById("language-selector").value = lang;
    translatePage(lang);
});

// Event listener for language selector toggle
document.getElementById("language-selector").addEventListener("change", function () {
    translatePage(this.value);
    location.reload();
});