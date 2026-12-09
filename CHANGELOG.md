# Changelog

## [1.4.1] - PLOS ONE Journal revision nº1 - 09/12/2026 
### Added
- Added an additional 'References and external links' note to reflect the CSUC's CORA.RDR Dataverse upload of the v1.4.0 of the code.
- Added a small note in 'Credits & acknowledgements' in the README of the repo to reflect the CSUC's CORA.RDR Dataverse upload of the v1.4.0 of the code.

### Changed
- Changed the ecocardiography text note both in English and Spanish to reflect the reviewers' specifications.

### Fixed
- Fixed a typo error on the English version of the tool. 'Ecocardiography' -> 'Echocardiography'

## [1.4.0] - 21/05/2026
### Added
- Added a new ECG / Holter finding: 'QRS axis deviation to the left'. Considered 'abnormal' only to Kuschnir classification

### Changed
- The ECG / Holter finding 'Sinus bradycardia (Heart rate > 40bpm)' was re-labeled as 'Sinus bradycardia (Heart rate between 41-50 bpm)' both in the form and in 'Taking into account'
- The ECG / Holter finding 'Heart rate < 40bpm' was re-labeled as 'Bradycardia (Heart rate <= 40 bpm)' both in the form and in 'Taking into account'

## [1.3.1] - Public release of the code - 11/05/2026
### Added
- Added a new folder in /tests/csvTestWriter named 'passed', referring to the last versions of the use cases tests. It contains two files, the last versions of 'data.csv'/'outcome.csv' renamed into 'benchmark_cases.csv' and 'benchmark_results.csv' respectively. These files will be made public for anyone to see the last version of the results of the script.
- Added 'Credits' tab, containing a small self-promotion text
- Added references to the Github repo and the use cases to tabs 'Classification assumptions & test benchmark cases' and 'References and external links' 

### Changed
- Updated 'classification_test.php' to reflect recent changes to the params and algorithmic/categorization logic.
- Updated the 'README.md' in /tests/csvTestWriter to reflect new version changes to the structure of the files (see Added)
- Updated comments on multiple files, specially on 'Algorithm.php' to meet PSR-5 standards and adapt it to the public release
- Updated some text and formats on the 'About' and 'Classification' pages

### Fixed
- Fixed a bug in the data categorization logic where null LVEF values were being passed as empty strings into the algorithm, which caused errors in the handling of some cases.

## [1.3] - 21/04/2026
### Added
- Now, NYHA fields in the clinical form will include their respective value quoted between parenthesis e.g: (I) or (II)
- Added multiple hyperlinks across different pages of the tool (mostly linking to the 'About' page)

### Changed
- Now, the data categorization logic (Classifier.php) will make a distinction between cases where due to not enough information being passed by the client the Algorithm logic is not even called ('Minimum criteria to classify was not met...'), they will now be labeled as 'none' and cases where the Algorithm logic is called, but it doesn't find any match in any of the classification values, will be labeled still as null. 
- Some of the abnormal-considered ECG finds were changed for some classifications e.g: low_voltage is now not considered abnormal for SBC classification.

### Fixes
- Fixed a bug in the Algorithmic logic (Algorithm.php) in where cases with only null data for 'lvef' would result in the first step with an lvef comparison in their respective classification. For example, B2 was being targeted always in 2nd Brazilian and Latin American because null technically is < 45.

## [1.2] - 04/03/2026
### Changed
- Now, the ISGlobal's LOPD mail contact in 'Cookie Policy' will be displayed without a line break (instead of the two button system used previously).

### Fixes
- Fixed the translation of the 'Taking in account' section of Results. It was meant to say 'Taking into account'.

## [1.1] - 24/02/2026
### Added
- Added Google Tag Manager support, used for analytic cookie tracking purposes (Google Analytics).
- Added switches for toggling on/off analytic cookie tracking in the pop-up banner.
- Added a 'Manage Cookies' button in Cookie Policy to re-open the cookie consent pop-up banner.

### Changed
- Updated Cookie Policy page texts' to reflect the new cookie tracking policy.
- Now, entering Legal Note or Privacy Policy in a specific language will redirect to the specific language page in ISGlobal's main web.

## [1.0] - First public release - 04/02/2026
### Changed
- Updated some lines of 'Web access' and 'What is this project?' of the README file.

### Fixes
- Fixed a consistency issue were in mobile resolution screens only, that, upon clicked, the ISGlobal logo at the navbar did not take you to the 'Classification' tab but the 'About' tab instead.
- Fixed a small character issue in one of the texts of the 'About' tab. 

### Removed
- Removed the /old folder in /js. It contained old versions of the current JavaScript files for the project that are no longer used and were kept for consistency reasons.
- Removed /others folder in /public. It contained placeholder images that were used in old versions of the tool that are no longer used.
- Removed CSV files in /tests/csvTestWriter that were used for testing purposes.

## [0.4] - 02/02/2026
### Added
- Added back the 'LICENSE' file.
- Now, if the user does not input all the fields in the classification form the assumption message will appear in the 'Results' page. This message currently does not take into account NYHA or MRI fields, as one is completely optional depending if the user checks a CHF symptom or not and the other does not have actual involvement in any of the classifications, respectively.
- Assumptions texts were added for the English language in the 'About' page.

### Changed
- Now, the mobile menu will only be displayed with medium screen/window resolutions or lower, rather than large as before.
- Now, the 'Classify Chagas' title will be displayed under the ISGlobal logo ONLY in large screen/window resolution to save space between elements.
- Some descriptions and/or labels were updated in the 'About' page.
- Updated format, contents and visualization of the README file.
- Updated the title of 'index.php' to mimic ISGlobal's title of their web.

### Fixes
- Fixed some pieces of language in different pages not reflecting the formal tone established in the previous version.
- Fixed general issues in the algorithmic logic of different classifications.
- Fixed an issue in the calling of getSBC() in 'Classifier.php' that led to incorrect classification outputs.

## [0.3] - 22/01/2026
### Added
- Splitted 'Classifier.php' into two new classes for splitted functionality; 'Algorithm.php' and 'Classifier.php'. Algorithm class contains the pure-clean algorithm classification logic of the different systems, and Classifier still recieves the information retrieved from the user from other classes, calls the algorithm class and interprets its returns for each classification.
- Added a first version of the 'Cookie Policy' texts both in Spanish & English.

### Changed
- The version number appearing in the footers' opacity has been increased to 100%.
- Updated all the language pieces to reflect a more formal tone.

## [0.2] - 16/12/2025
### Added
- Added changelog and version control. Users can find now in the footer the version of the tool they are using.
- Added Cookie notice window when the user enters the page for the first time.
- Added Cookie Policy page, WIP for now.

### Changed
- Changed all pages' display to match corporate branding styles, both design, styles and web title from 'Chagas Harmonization Tool' to 'Classify Chagas'.
- 'Legal Note' and 'Privacy Policy' pages in the footer now link to each ISGlobal's specific page.

### Fixes
- Fixed some Kuschnir and Latin-American classification cases in the algorythm. 2nd Brazilian and SBC to be discussed further.

## [0.1] - 04/12/2025
### Changed
- Restructured ECG Findings and its labels on form.php. 