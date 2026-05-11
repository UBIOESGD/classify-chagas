# *CSV Test Writer*

This script is an **internal testing utility** used during the development of Classify Chagas / Chagas Harmonization Tool. It automates the comparison of classification results produced by `Classifier.php` against a set of predefined expected outcomes stored in a CSV file.

> [!NOTE]
> This is **not** the main README of the project. See the [root README](https://github.com/UBIOESGD/classify-chagas/blob/main/README.md) for general information and setup instructions.

## Purpose

`csv_test_writer.php` reads a pre-formatted CSV file (`data.csv`) containing test cases with clinical parameters and their expected classification results across four classification systems (Kuschnir, Brazilian Consensus, Latin American, and SBC). For each case, the script:

1. Feeds the parameters into `Classifier::classify()`.
2. Compares the actual output against the expected values.
3. Writes the results (pass/fail flags and actual values) into an output CSV file (`outcome.csv`).

This process is part of the internal validation workflow and is not required to use or deploy the tool.

## The `passed/` folder

The `passed/` directory contains **snapshots of the last successfully validated test run**:

| File | Description |
|---|---|
| `benchmark_cases.csv` | The input test cases used in the last validated run. |
| `benchmark_results.csv` | The corresponding output with all comparison results passing. |

These files serve as a reference benchmark. They document the state of the classifier at the time the algorithmic logic was last fully validated and updated (v1.3).

## Usage (optional)

The instructions below are provided for completeness. Running this script is **not necessary** to use the tool — it is intended for internal development and validation purposes only.

**1.** Make sure you have PHP available and full access to the project in a shell/bash environment.

**2.** Place the CSV file in the root of this folder (`/tests/csvTestWriter/`) and rename it to **`data.csv`**. Note that you will need to know which specific CSV format you have to use. If unsure, refrain from using this script, or use `benchmark_cases.csv` as mentioned earlier.

> [!IMPORTANT]
> The file name **must** be `data.csv` for the script to work. The filename is configurable in the script source, but changing it is not recommended.

**4.** Run the script from the root of `/tests/csvTestWriter/`:

```bash
php csv_test_writer.php
```

The results will be written to `outcome.csv` in the same directory.