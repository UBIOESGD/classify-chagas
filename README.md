# Chagas Harmonization Tool

A simple web application for classifying and managing variables related to Chagas disease according to the Kuschnir, Brazilian, Latin-American, and SBC classifications. Developed in PHP and JS, it presents a questionnaire format that displays the "severity" level for each classification based on user inputs.

## 📊 Classifications

This tool provides results for four different classification systems:

- **Kuschnir Classification**: Ranges from 0 to III
- **2nd Brazilian Consensus**: Ranges from 0 to D
- **Latin-American Guidelines**: Ranges from A to D
- **SBC Guidelines**: Ranges from A to D

If you want to know more about these classification systems, check this [paper](https://drive.google.com/file/d/1bzqSaidY4T7NaXUtzwBXle9FEv3fOPgT/view?usp=sharing).

## 🌐 Access

To access via web to the most recent stable version of the tool, enter using your browser of choice at: [https://datacapture.isglobal.org/chagastool/](https://datacapture.isglobal.org/chagastool/)

## 💻 Local installation

You can always clone this repo to test and deploy this project locally:

```bash
git clone https://github.com/UBIOESGD/chagas-tool.git
cd chagas-tool
```

## 🔧​ Console Testing

If you have access to the project locally, you can test the classification system via console:

```bash
php tests/classification_test.php
```

You can modify the parameters to the specified values of `$params` commented in the script to simulate the form submitting.

## 📄 License

This project is licensed under the Apache 2.0 License - see the LICENSE file for further details.
