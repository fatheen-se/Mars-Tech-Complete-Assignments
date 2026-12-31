# Assignment 07 – Grama Niladhari Residents Module (Web Programming)

- **Student:** M.N. Fatheen
- **Course:** Cyber Security – Batch 01
- **Subject:** Web Programming – PHP (ITE 2722 practical exam, September 2021)
- **Date:** 31 December 2026

## Folder layout

```
Assignment-07- Grama Niladhari/
Assignment-07- Grama Niladhari.pdf   (question paper)
config.php          (database connection)
index.php           (home page)
Form.php            (add resident form + validation)
Search.php          (search form)
Results.php         (search results + modify/delete links)
Edit.php            (modify resident form)
Update.php          (process update)
Delete.php          (delete confirmation + deletion)
residents.sql       (database and table setup + 10 sample records)
README.md
```

## Screenshots

The `screenshots/` folder contains the following images taken from the running module:

1. `01_registration_form.png` – Resident registration form
2. `02_search_results.png` – Search results page (search term `Kandy`, 4 matches)
3. `03_modify_resident.png` – Modify resident details page
4. `04_delete_confirmation.png` – Resident deletion confirmation page
5. `05_table_structure.png` – Database table structure (phpMyAdmin)
6. `06_sql_query_results.png` – SQL query results showing the 10 entered records

## Tools used

- XAMPP (Apache + PHP 8 + MySQL)
- Browser: Chromium

## Database setup

1. Open phpMyAdmin or the MySQL command line.
2. Run the script `residents.sql`. It creates the database `resident_database`,
   the table `residents`, and inserts 10 sample resident records.

## How to open the module on XAMPP

1. Copy all `*.php` files into
   `C:\\xampp\\htdocs\\Basic software assignment\\Task 07 (Grama Niladhari)\\`.
2. Open XAMPP Control Panel and click **Start** next to Apache and MySQL.
3. Open this address in the browser:

```
http://localhost/Basic software assignment/Task 07 (Grama Niladhari)/index.php
```

The module allows adding, searching, modifying, and deleting resident records.
Search works by full name, address (or part of it), and NIC number.

---


## Test inputs and results

All tests were done in the browser on the running XAMPP Apache server.

### Test 1 – Empty form submit

Input: click **Add Resident** with every field empty.

Result: the form stays on the same page and shows 7 errors (Full Name,
Date of Birth, NIC, Address, Phone, Email, Gender). Occupation is optional
and Registered Date defaults to today. No PHP warnings.

### Test 2 – Valid submit

Input: Full Name `Test User`, Date of Birth `1990-01-01`, NIC `TEST12345678`,
Address `No 1 Test Road`, Phone `0770000000`, Email `test@example.com`,
Occupation `Tester`, Gender `Male`, Registered Date `2024-01-01`.

Result: page shows "Resident Added Successfully" with all entered details.
No PHP warnings.

### Test 3 – Search by address part

Input: search term `Kandy`.

Result: 4 matching records are listed (Kamal Perera, Chathuri Jayawardena,
Sachini Herath, Ishara Dissanayake). Each card shows Modify and Delete links.
No PHP warnings.

### Test 4 – Modify record

Input: open Modify for resident id 1, keep values, click **Update**.

Result: page shows "Update Successful". No PHP warnings.

### Test 5 – Delete record

Input: open Delete for the test resident, click **Yes, Delete**.

Result: page shows "Deleted" and "Record deleted successfully." No PHP warnings.

### Test 6 – View all residents

Input: open `Results.php?all=1`.

Result: 10 resident cards are displayed. No PHP warnings.

### Test 7 – Direct page access

Input: open `Results.php`, `Edit.php`, `Update.php`, and `Delete.php` directly
without prior search or submit.

Result: no PHP warnings; `Results.php` shows "No matching records found",
`Edit.php` and `Delete.php` show "Resident not found", and `Update.php`
redirects to the home page.
