# Changelog

## [0.3] - In progress
### Added
- Splitted 'Classifier.php' into two new classes for splitted functionality; 'Algorithm.php' and 'Classifier.php'. Algorithm class contains the pure-clean algorithm classification logic of the different systems, and Classifier still recieves the information retrieved from the user from other classes, calls the algorithm class and interprets its returns for each classification.
- Added a first version of the 'Cookie Policy' texts both in Spanish & English.

### Changed
- Now the 'assumptions' message in the Results page will appear if the user doesn't complete all the fields in the form (except for NYHA or MRI).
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