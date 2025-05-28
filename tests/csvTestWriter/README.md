# Chagas Harmonization Tool - CSV Test Writer

This README file corresponds to the instructions and usage of the **csvTestWriter.php** script for expected results comparison and writing in CSV format.

This is **NOT** the main README of the tool. Check the root of the project to find the main file.

## Usage

**1.-** Make sure you have full access to the project in shell/bash environment.

**2.-** Download the "Casos de prueba" tab from "Comparative table chagas classification" Google Spreadsheet in the shared drive folder as a CSV format. If you don't know or don't recognise this document, you shouldn't use this test.

**3.-** Move the CSV downloaded file in the root of this folder (/csvTestWriter) and change its name to **"data.csv"**. 
> [!IMPORTANT]
> The file name **MUST** be **data.csv** in order for the script to work. You theoretically **COULD** change its name into something else using the attributes in the script, but it is not recommended.

**4.-** Run the script making sure you are in the root of /csvTestWriter:
```bash
php csv_test_writer.php
```

## Disclaimer

As mentioned earlier, this testing script intended use is to read a pre-formatted CSV file to test different rows of different cases and to compare them with the results of the "Classifier.php" class and write the outcome into the same CSV file. If you are not familiar with this tool or the pre-built format of the CSV, please refrain from using this script. Instead, you can use "classification_test.php", which its instructions are mentioned in the main README file in the root of the project.