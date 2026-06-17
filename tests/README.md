# Classify Chagas - _Testing & local scripts_

This `README.md` contains information and instructions of replication usage of the test scripts used for the validation of the algorithmic classes of _**Classify Chagas**_.

&nbsp;

<div align='center'>
  <strong>NOTE → This is <u><strong>NOT</strong></u> the main <code>README.md</code> file of the repository. See the <a href='https://github.com/UBIOESGD/classify-chagas/blob/main/README.md'>root document</a> for general information regarding the project, requirements and setup instructions.</strong>
</div>

&nbsp;

## `classification_test.php`

This script provides a classification output in the same way that the 'Results' page of the web application does, but printing the results via terminal instead of displaying them in a table.

It uses a json file named `params.json` that you will find in the same level as the script as the input parameters for the classification output. You will need to manually configure the parameters following this structure:

```
{
    "symptoms": "<SYMPTOMS_VALUE>",   ## ["no-symptoms"], ["no-chf"], ["chf"] (array format - multiple values)
    "ecg": "<ECG_VALUE>",             ## ["normal"], ["sinus_brad"], ["heart_rate_40"], etc. (array formatted ecg findings - you will find the full list commented in the code of the script)
    "xray": "<XRAY_VALUE>"            ## "normal" / "cardiomegaly" (single choice)
    "nyha": "<NYHA_VALUE>",           ## "nyha1" / "nyha2" / "nyha3" / "nyha4" (single choice)
    "ecocardio": "<ECHO_VALUE>",      ## "normal" / "abormal" (single choice)
    "lvef": "<LVEF_VALUE>",           ## "0-100" (numeric value between quotes)
    "mri": "<MRI_VALUE>"              ## "normal" / "myocardial-f" (single choice)
}
```

Note that for each one of these parameters, you can also simply state `"null"` if you want to simulate not having information for that specific input. **You will also find all of the structure needed to follow in order for the script to run in the heading comments of the script.**

Once the preferred parameters are hard-coded in, you can run the script via the following command:

`php classification_test.php`

If everything went well, you will get a printed output via terminal similar to:

```
Loading parameters from file: <PATH>/classify-chagas/tests/params.json

=== TEST PARAMS ===
Symptoms: <SYMPTOMS_VALUE>
ECG: <ECG_VALUE>
X-Ray: <XRAY_VALUE>
NYHA: <NYHA_VALUE>
Eco: <ECHO_VALUE>
LVEF: <LVEF_VALUE>
MRI: <MRI_VALUE>

=== RESULTS ===
Assumptions taken: <YES/NO>
KUSCHNIR: <KUSCHNIR_OUTPUT>
2ND BRAZILIAN: <BRAZILIAN_OUTPUT>
LATIN AMERICAN: <LA_OUTPUT>
SBC: <SBC_OUTPUT>
```

## CSV Test Writer (`/csvTestWriter`)

This folder provides **internal testing utilities** used during the algorithmic development of _**Classify Chagas**_. These are meant to automate the comparison of classification results produced by the data categorization logic class (<a href='https://github.com/UBIOESGD/classify-chagas/blob/main/utils/Classifier.php'>`Classifier.php`</a>) against a set of predefined expected outcomes stored in a CSV file.

The research environment on how these utilities were used to test and keep a record of algorithm changes for the application are discussed in further detail in the tool's journal. You will find the link in the repo's main <a href='https://github.com/UBIOESGD/classify-chagas/blob/main/README.md'>`README.md`</a> file.

### `csv_test_writer.php`

This script reads the pre-formatted CSV file (`data.csv`) in the root of this folder containing test cases with the clinical parameters expected by the app and their expected classification results across all of the classification systems. For each case, the script:

1. Feeds the parameters into `Classifier::classify()`.
2. Compares the actual output of the classification against the expected values.
3. Writes the results (pass/fail flags and actual values) into an output CSV file (`outcome.csv`).

As stated earlier, this process was used as a part of the internal validation of the algorithmic classes and is not required to use nor deploy the tool.

### Usage

Before executing the script, you will need to navigate to the root of the folder (`cd /csvTestWriter`) and create the `data.csv` input file containing the test cases. If you don't know the structure of this file, read the next section of the document.

When everything is ready, you may run the script using the following command:

`php csv_test_writer.php`

The resulting file will be written to `outcome.csv` in the same directory.

**Note that the instructions above are provided for completeness purposes and are <u>NOT</u> meant to be followed.** If you wish to, they work, but they are meant to keep a record of the process followed to run the scripts during the development of the algorithmic classes of the tool.

### `/passed` folder

The `/passed` directory contains **snapshots of the last successfully validated test run before the publishing of the tool's journal** (<u>v1.3</u> for the web and <u>v1.0.0</u> for the algorithm). 

<div align='center'>

| File | Description |
|---|---|
| <a href='https://github.com/UBIOESGD/classify-chagas/blob/main/tests/csvTestWriter/passed/benchmark_cases.csv'>`benchmark_cases.csv`</a> | The input test cases (what `data.csv` would be) |
| <a href='https://github.com/UBIOESGD/classify-chagas/blob/main/tests/csvTestWriter/passed/benchmark_results.csv'>`benchmark_results.csv`</a> | The corresponding output of the input test cases (what `outcome.csv` would be) |

</div>

If you wish to replicate the results of the data categorization + algorithm logic stated in the doctoral research of this tool, you can use `benchmark_cases.csv` as the input CSV (`data.csv`) stated earlier to get as a result an `outcome.csv` file with the same contents as `benchmark_results.csv`.

