# Assignment 04 – BMI Calculation (Web Programming)

- **Student:** M.N. Fatheen
- **Course:** Cyber Security – Batch 01
- **Subject:** Web Programming – PHP (ITE 2722 practical exam, August 2019)
- **Date:** 31 December 2026

## Folder layout

```
Assignment-04-BMI-Calculation/
Assignment-04-BMI-Calculation.pdf   (question paper)
BMI_Chart.txt                      (BMI chart, converted to an array in PHP)
Form.php                           (input form + validation)
BMI_Report.php                     (BMI report output page)
README.md
```

## Tools used

- XAMPP (Apache + PHP 8)
- Browser: Chromium

## How to open the form on XAMPP

1. Copy `Form.php`, `BMI_Report.php` and `BMI_Chart.txt` into `C:\xampp\htdocs\Basic software assignment\Task 04 (BMI Calculation)\`.
2. Open XAMPP Control Panel and click **Start** next to Apache.
3. Open this address in the browser:

```
http://localhost/Basic software assignment/Task 04 (BMI Calculation)/Form.php
```

The form uses `method="post"`. After a valid submit the page redirects to
`BMI_Report.php`. The **Clear** button resets all fields.

---

## What the PDF asks

Write a web program in PHP that calculates the Body Mass Index (BMI) of a
person from the inputs shown in Figure 1. If the user clicks the Clear
button, all fields must be cleared. When the user clicks Submit, the BMI
report must be shown as in Figure 2. The BMI chart is given as
`BMI_Chart.txt`; convert it to an array.

BMI categories:

- Under Healthy weight: < 18.5
- Healthy Weight: 18.5 – 24.9
- Overweight: 25 – 29.9
- Obese I: 30 – 34.9
- Obese II: 35 – 39.9
- Obese III: >= 40

Hints: 1 kg = 2.205 lb; 1 inch = 2.54 cm; 1 foot = 12 inch.

The input fields are Name, Gender, Age, Height (in) and Weight (lb).
BMI is calculated as `703 * weight(lb) / height(in)^2`.

Code: [Form.php](Form.php) and [BMI_Report.php](BMI_Report.php)

---

## Test inputs and results

All tests were done in the browser on the running XAMPP Apache server.

### Test 1 – Empty form submit

Input: click **Submit** with every field empty.

Result: the form stays on the same page and shows 5 errors (Name, Gender,
Age, Height, Weight). No PHP warnings.

### Test 2 – Valid submit

Input:

| Field | Value |
|---|---|
| Name | `John Doe` |
| Gender | `Male` |
| Age | `30` |
| Height (in) | `70` |
| Weight (lb) | `160` |

Result: redirects to `BMI_Report.php` and shows:

```
Name: John Doe
Gender: Male
Age: 30
Height: 70 in
Weight: 160 lb
BMI: 22.96
Category: Healthy Weight
```

The BMI chart table is printed and the matching row (Healthy Weight) is
highlighted. `22.96` is in the Healthy Weight range (18.5 – 24.9).

### Test 3 – Wrong data

Input: Name `123`, Gender `X`, Age `0`, Height `abc`, Weight `-5`.

Result: the form stays on the same page and shows 5 errors:
"Only letters and white space allowed", "Invalid gender",
"Age must be a positive number", "Height must be a positive number",
"Weight must be a positive number". No PHP warnings.

### Test 4 – Report page opened directly

Input: open `BMI_Report.php` in the browser with no form submit.

Result: no PHP warnings; the page redirects to `Form.php` because there is
no session data.