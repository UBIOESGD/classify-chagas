# **Classify Chagas (Chagas Harmonization Tool)**

This repository contains the source code of <a href='https://classifychagas.isglobal.org' target='_blank'>_**Classify Chagas**_</a>, a web application designed for the harmonization and standardization of the classification systems of cardiac clinical inputs related to Chagas disease. 

&nbsp;

<div align="center">
  <img alt="github-badge" src="https://img.shields.io/badge/github-repo-blue?logo=github">
  <img alt="lang-badge" src="https://img.shields.io/badge/lang-en | es-green">
  <img alt="license-badge" src="https://img.shields.io/badge/license-GPL v3.0-yellow">
  <img alt="php-badge" src="https://img.shields.io/badge/php-8.4-777BB4?logo=php">
  <img alt="js-badge" src="https://img.shields.io/badge/javascript-ES6+-yellow?logo=javascript">
</div>

&nbsp;

## General Information

**Chagas disease** is one of the <a href='https://www.who.int/health-topics/neglected-tropical-diseases' target='_blank'>21 NTDs (Neglected Tropical Diseases)</a> recognized by the <a href='https://www.who.int/es/news-room/fact-sheets/detail/chagas-disease-(american-trypanosomiasis)' target='_blank'>WHO (World Health Organization)</a> as of 2026. It is caused by the parasite *Trypanosoma cruzi*, and it is a significant health issue in regions of Latin America, where the parasite is endemic.

Its clinical presentation is variable, although it is often characterized by an initial acute phase that may be asymptomatic or present with mild, non-specific symptoms, followed by a long-standing chronic phase.

The disease’s evolution is complex, and accurately staging the severity of the infection is a challenge for healthcare professionals. Additionally, the countries where the disease is endemic often do not have the resources necessary to research or provide precise results.

**_Classify Chagas_** aims to provide a solution for the standardization of clinical classification using different but relevant classification systems based on cardiac clinical parameters often found on Chagas disease infection cases.

## Supported classification systems

The tool currently generates results according to the following classification frameworks (stages ordered from highest to lowest severity):

<div align='center'>

| *Classification System*                             | *Stages*                  |
| ---------------------------------------------------- | ----------------------- |
| Kuschnir classification system                         | III → II → I → 0        |
| Second Brazilian Consensus                       | D → C → B2 → B1 → A → 0 |
| I Latin American Guidelines                        | D → C → B2 → B1 → A     |
| Brazilian Society of Cardiology (SBC) Guidelines | D → C → B2 → B1 → A     |

</div>

As stated earlier, these classification systems were chosen because of their current relevance in the clinical management of Chagas disease. Further methodological and clinical details on how they were translated into algorithms can be found and are discussed in the following article: <a href='https://journals.plos.org/plosntds/article?id=10.1371/journal.pntd.0012367' target="_blank">Losada Galván I, García M, Hasslocher-Moreno AM, Ortiga A, Sanz S, Molina I et al. How do we classify organ involvement in Chagas disease? A systematic review of organ involvement since 1909, Highlighting the urgent need for a universal classification system in Chronic Chagas disease. 2024 PLoS Negl Trop Dis</a>

## Tool development

The application is implemented and developed using a lightweight, _zero-dependency_ **_[1]_** technology stack based on <u>**Hypertext Preprocessor (PHP)**</u> and <u>**JavaScript (JS)**</u>. It follows a modular three-layer architecture based on a Model-View-Controller (MVC) web application paradigm/design. 

From the user perspective, the application provides a questionnaire-based graphical interface that emulates a clinical assessment form. Through this interface, users can enter the requested parameters for the classification of Chagas disease and obtain the corresponding severity level for each evaluated system explained previously.

Even though it is based on a MVC architecture, the app is executed on the client-side only and does NOT interact nor send any information to internal DDBB of any sorts **_[2]_**. 

> **[1]** *<u>TailwindCSS</u> and <u>Google Fonts</u> are imported via external CDN resources in the application's main index file for styling purposes only*
>
>**[2]** *Third-party cookies (<u>Google Analytics</u>) are used to monitor web activity with research purposes and aren't mandatory to access the main functionality of the app in any case*

## Local installation

The app can be installed locally by cloning this repo and accessing the project directory, using the following commands: 

`git clone https://github.com/UBIOESGD/classify-chagas.git`

`cd classify-chagas`

If you wish to deploy a local version of the app, you can do so easily using the integrated PHP command:

`php -S localhost:<PORT>`

For development and validation purposes, you may navigate to the **/tests** folder (`cd tests`), where you will find an additional <a href='https://github.com/UBIOESGD/classify-chagas/blob/main/tests/README.md'>`README.md`</a> file explaining how you can test the project and the internal algorithm classes. 

## Changelog

Version control was introduced halfway through the project's development. An internal changelog has been used to keep track of changes since then. Even if it serves more of dev notes rather than a usual record of changes, if you want to check them they can be found [here](https://github.com/UBIOESGD/classify-chagas/blob/main/CHANGELOG.md).

## Credits & acknowledgements

This project was developed by <a href='https://www.isglobal.org/en/biostatistics-and-data-management' target="_blank">ISGlobal's UBIOESGD</a> (*Unitat de Bioestadística i Gestió de Dades*) members' <a href='https://www.isglobal.org/en/our-team/-/profiles/1502' target="_blank">Susana Méndez Bartolomé</a> and <a href='https://www.isglobal.org/en/our-team/-/profiles/43805' target="_blank">Carlos Carvajal Ramos</a> in support of the doctoral work of Chagas disease researcher <a href='https://orcid.org/0000-0002-5122-2039' target="_blank">Irene Losada Galván</a>.

Irene's doctoral research regarding the application is on its way of being published as a journal and will be available here when it becomes public.

The tool's source code (corresponding to its v1.4.0 release) is also archived and citable at CSUC's CORA.RDR research data repository: <a href="https://dataverse.csuc.cat/dataset.xhtml?persistentId=doi:10.34810/DATA4025" target="_blank">doi:10.34810/DATA3600</a>.
