# **_Classify Chagas (Chagas Harmonization Tool)_**

## What is this project?

This repository contains a web application designed for the classification and management of clinical variables related to Chagas disease. The application is implemented using a combination of basic, _zero-dependency_* PHP and JavaScript and provides a questionnaire-based interface that allows users to input clinical parameters and automatically obtain the corresponding severity level for each classification system, directly on client-side.

***TailwindCSS and Google Fonts were inserted directly onto the Index for the styles.**

## Supported classifications

The tool currently generates results according to these different classification frameworks (stages ordered by severity): 
>- **The Kuschnir classification**, that categorizes patients in stages **"III", "II", "I" and "0"**. 
>- **The Second Brazilian Consensus**, that classifies cases in stages **"D", "C", "B2", "B1", "A" and "0"**. 
>- **The Latin-American Guidelines**, that classifies patients in stages **"D", "C", "B2", "B1" and "A"**.
>- **The guidelines of the Brazilian Society of Cardiology (SBC)**, that uses categories **"D", "C", "B2", "B1" and "A"**.

These systems are well established in the clinical management of Chagas disease, and further methodological and clinical details can be found and are discussed forward in the following: [Losada Galván I, García M, Hasslocher-Moreno AM, Ortiga A, Sanz S, Molina I et al. How do we classify organ involvement in Chagas disease? A systematic review of organ involvement since 1909, Highlighting the urgent need for a universal classification system in Chronic Chagas disease. 2024 PLoS Negl Trop Dis](https://journals.plos.org/plosntds/article?id=10.1371/journal.pntd.0012367).

## Web access

There are two main ways of accessing the tool via web:
> - The official ISGlobal subdomain, worldwide available at -> https://classifychagas.isglobal.org/chagastool/
> - A second option used for testing purposes at the REDCap server of ISGlobal's UBIOESGD -> https://datacapture.isglobal.org/chagastool/

If the doubt exists, it is always recommended to use the tool via their default gateway option (the first one).

**NOTE: The second option is no longer supported as of 04/12/2026 (v1.0). Testing phase ended, so you will need to access the tool via the first one.** 

## Local installation

Only if you have permissions, the project can be deployed and tested locally by cloning the repository from GitHub and accessing the project directory, using the following commands: 

`git clone https://github.com/UBIOESGD/chagas-tool.git`

`cd chagas-tool`

For development and validation purposes, the classification logic can be executed directly from the command line by running the script `php tests/classification_test.php`. Within this script, the parameters defined in the `$params` variable can be modified to simulate different form submissions and to verify the behavior and correctness of the classification rules.

## Changelog

If you want to check them, the history of changes can be found [here](https://github.com/UBIOESGD/chagas-tool/blob/main/CHANGELOG.md).


