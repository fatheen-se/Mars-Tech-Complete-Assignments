# Assignment 01 – Web Programming (Form Validation)

- **Student:** M.N. Fatheen
- **Course:** Cyber Security – Batch 01
- **Subject:** Web Programming – PHP Form Validation
- **Date:** 31 December 2026

## Folder layout

```
Assignment-01-Form-Validation/
Assignment-01-Form-Validation.pdf   (question paper)
web_programming_Assignment_01.php   (Question 1 form + Question 2 validation)
Output_Job_Application_form.php     (output page that shows the submitted data)
README.md
```

## Tools used

- XAMPP (Apache + PHP 8)
- Browser: Chromium

## How to open the form on XAMPP

1. Copy both `.php` files into `C:\xampp\htdocs\Basic software assignment\Task 01 (Web programming Assignment)\`.
2. Open XAMPP Control Panel and click **Start** next to Apache.
3. Open this address in the browser:

```
http://localhost/Basic software assignment/Task 01 (Web programming Assignment)/web_programming_Assignment_01.php
```

The form uses `method="post"` and `enctype="multipart/form-data"`. The result
opens in a new tab (`target="_blank"`).

---

## Question 1 – Job Application Form (40 Marks)

Create the HTML web form in Figure 1 for a Job Application with these inputs:

- Full Name
- Email Address
- Contact Number
- Date of Birth
- Position Applied For (Dropdown: Software Developer / Web Designer / Project Manager)
- Resume Upload (File Input)
- Cover Letter (Textarea)
- LinkedIn Profile (URL Input)
- Work Experience (Number of Years)
- Skills (Checkboxes: HTML / CSS / JavaScript / PHP / Java)

Code: [web_programming_Assignment_01.php](web_programming_Assignment_01.php)

- Position dropdown has the 3 options from the paper, with Software Developer first.
- LinkedIn Profile uses `type="url"` and Work Experience uses `type="number"`.
- Skills has 5 checkboxes: HTML, CSS, JavaScript, PHP, Java.

---

## Question 2 – PHP Validation (60 Marks)

Write PHP code to validate the fields:

- All fields must not be empty.
- Email must be in the correct format.
- Contact Number must be in a proper format.
- The uploaded resume must be a `.pdf` file.
- The page must show clear error messages.

How each rule is checked:

- Empty fields: `empty()` on every field, including the uploaded file and the skills.
- Email: `filter_var($Email, FILTER_VALIDATE_EMAIL)`.
- Contact Number: `preg_match("/^[0-9]{10}$/", $Contactnumber)` (10 digits).
- Resume: the file extension must be `pdf`, else "Only pdf files are allowed".
- Full Name: letters, spaces, dot, hyphen and apostrophe only.
- All text input goes through `test_input()` (`trim`, `stripslashes`, `htmlspecialchars`).

When all fields pass, the page saves the data in the session and redirects to
[Output_Job_Application_form.php](Output_Job_Application_form.php). The output
page shows the values and then clears the session.

---

## Test inputs and results

All tests were done in the browser on the running XAMPP Apache server.

### Test 1 – Empty form submit

Input: click **Apply** with every field empty.

Result: the form stays on the same page and shows 9 red errors:

```
* Full Name Required
* Email Required
* Contact number Required
* Date of Birth Required
* Resume Required
* Cover Letter Required
* LinkedIn Profile Required
* Work Experience Required
* Skills Required
```

No Position error shows because the dropdown always has Software Developer
selected.

### Test 2 – Wrong data

| Field | Input |
|---|---|
| Full Name | `M.N. Fatheen` |
| Email | `abc@def` |
| Contact Number | `12345` |
| Date of Birth | `2000-05-15` |
| Position Applied For | Web Designer |
| Resume | `resume.txt` |
| Cover Letter | `I am interested in this position.` |
| LinkedIn Profile | `https://www.linkedin.com/in/fatheen` |
| Work Experience | `2` |
| Skills | HTML, CSS |

Result: the form stays on the same page and shows:

```
* Invalid Email Format
* Only numbers with maximum 10 digits allowed
* Only pdf files are allowed
```

### Test 3 – Valid submit

| Field | Input |
|---|---|
| Full Name | `M.N. Fatheen` |
| Email | `fatheen@example.com` |
| Contact Number | `0712345678` |
| Date of Birth | `2000-05-15` |
| Position Applied For | Project Manager |
| Resume | `Resume_Fatheen.pdf` |
| Cover Letter | `I am interested in this position.` |
| LinkedIn Profile | `https://www.linkedin.com/in/fatheen` |
| Work Experience | `3` |
| Skills | HTML, CSS, Java |

Result: the page redirects to `Output_Job_Application_form.php` and shows:

```
Output
M.N. Fatheen
fatheen@example.com
0712345678
2000-05-15
Project Manager
Resume_Fatheen.pdf
I am interested in this position.
https://www.linkedin.com/in/fatheen
3
html, css, java
```

### Test 4 – Output page opened directly

Input: open `Output_Job_Application_form.php` in the browser with no form submit.

Result: the page shows `N/A` for all ten lines and no PHP errors.
