&nbsp;

<div align="center">
    <img src="public/full-title.png">
</div>

&nbsp;

## ❓​ What's this?

A simple web application for classifying and managing variables related to Chagas disease according to the Kuschnir, Brazilian, Latin-American, and SBC classifications. Developed in PHP and JS, it presents a questionnaire format that displays the "severity" level for each classification based on user inputs.

&nbsp;

## 📊 Classifications

This tool provides results for four different classification systems:

- **Kuschnir Classification**: Ranges from 0 to III
- **2nd Brazilian Consensus**: Ranges from 0 to D
- **Latin-American Guidelines**: Ranges from A to D
- **SBC Guidelines**: Ranges from A to D

If you want to know more about these classification systems, check this [journal](https://journals.plos.org/plosntds/article?id=10.1371/journal.pntd.0012367).

&nbsp;

## 🌐 Access

To access via web to the most recent stable version of the tool, enter using your browser of choice at: [https://datacapture.isglobal.org/chagastool/](https://datacapture.isglobal.org/chagastool/)

&nbsp;

## 💻 Local installation

You can always clone this repo to test and deploy this project locally:

```bash
git clone https://github.com/UBIOESGD/chagas-tool.git
cd chagas-tool
```

&nbsp;

## 🔧​ Console Testing

If you have access to the project locally, you can test the classification system via console:

```bash
php tests/classification_test.php
```

You can modify the parameters to the specified values of `$params` commented in the script to simulate the form submitting.

&nbsp;


