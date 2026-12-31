# Assignment 06 – Data Selection and Billing (Web Programming)

- **Student:** M.N. Fatheen
- **Course:** Cyber Security – Batch 01
- **Subject:** Web Programming – PHP (ITE 2722 practical exam, September 2021)
- **Date:** 31 December 2026

## Folder layout

```
Assignment-06-Data-Selection-and-Billing/
Assignment-06-Data-Selection-and-Billing.pdf   (question paper)
Form.php                 (input form + validation)
Bill.php                 (usage bill output page)
README.md
```

## Tools used

- XAMPP (Apache + PHP 8)
- Browser: Chromium

## How to open the form on XAMPP

1. Copy `Form.php` and `Bill.php` into
   `C:\\xampp\\htdocs\\Basic software assignment\\Task 06 (Data Selection and Billing)\\`.
2. Open XAMPP Control Panel and click **Start** next to Apache.
3. Open this address in the browser:

```
http://localhost/Basic software assignment/Task 06 (Data Selection and Billing)/Form.php
```

The form uses `method="post"`. After a valid submit the page redirects to
`Bill.php`. The **Clear** button resets all fields.

---

## What the PDF asks

Write a web program to generate the internet usage summary from the customer
inputs (Figure 1). When the user clicks the **Calculate** button, display the
usage summary (Figure 2).

Internet package monthly rentals:

| Package | Monthly Rental (Rs.) |
|---|---|
| Basic | 760 |
| Web Lite | 1520 |
| Any Blast | 2340 |
| Family Plan | 3790 |

Extra GB charges (tiered):

| Extra GB | Charge per GB (Rs.) |
|---|---|
| 1 GB to 4 GB | 100 |
| 5 GB to 19 GB | 85 |
| 20 GB to 49 GB | 75 |
| 50 GB upwards | 60 |

- For fiber connections, an additional rental of Rs. 760 is charged.
- Example: 54 extra GB = (4 * 100) + (15 * 85) + (30 * 75) + (5 * 60) = 4225.

Input fields: Client's Name, Account Number, Connection Type (4G / Fibre, Fibre default),
Internet Package, and Extra GB Used. The total is the monthly rental plus the
fiber rental (if fiber) plus the tiered extra GB charges.

Code: [Form.php](Form.php) and [Bill.php](Bill.php)

---

## Test inputs and results

All tests were done in the browser on the running XAMPP Apache server.

### Test 1 – Empty form submit

Input: click **Calculate** with every field empty.

Result: the form stays on the same page and shows 4 errors (Client's Name,
Account Number, Internet Package, Extra GB Used). The Connection Type defaults to Fibre.
No PHP warnings.

### Test 2 – Valid submit (example from the paper, Figure 2)

Input:

| Field | Value |
|---|---|
| Client's Name | `Kamal Perera` |
| Account Number | `905276495` |
| Connection Type | Fibre (selected) |
| Internet Package | `Any Blast` |
| Extra GB Used | `54` |

Result: redirects to `Bill.php` and shows:

```
Internet Usage Bill of Account Number: 905276495
Customer Name: Kamal Perera
Internet Package: Any Blast
Rental: Fiber
Fiber Rental: 760.00
Monthly Rental (Any Blast): 2,340.00
Extra GB Charges: 54 units, 4,225.00
Total: Rs. 7,325.00
```

Matches the paper's example exactly (2340 + 760 + 4225 = 7325).

### Test 3 – Wrong data

Input: Client Name `123`, Account Number `abc`, Package `X`, Extra GB `-5`.

Result: the form stays on the same page and shows errors:
"Client name must contain letters only", "Account number must be numeric",
"Please select an internet package", "Extra GB must be 0 or more".
No PHP warnings.

### Test 4 – Non-fiber connection

Input: Client Name `Kamal Perera`, Account Number `905276495`, Connection Type `4G`,
Package `Basic`, Extra GB `0`.

Result: redirects to `Bill.php` and shows Monthly Rental (Basic) 760.00 and
Total Rs. 760.00 (no fiber rental row). No PHP warnings.

### Test 5 – Report page opened directly

Input: open `Bill.php` in the browser with no form submit.

Result: no PHP warnings; the page redirects to `Form.php` because there is
no session data.