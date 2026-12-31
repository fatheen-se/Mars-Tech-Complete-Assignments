# Assignment 05 – Hotel Reservation (Web Programming)

- **Student:** M.N. Fatheen
- **Course:** Cyber Security – Batch 01
- **Subject:** Web Programming – PHP (ITE 2722 practical exam, January 2021)
- **Date:** 31 December 2026

## Folder layout

```
Assignment-05-Reservation/
Assignment-05-Reservation.pdf   (question paper)
Reservation.php                (reservation form + validation)
Charges.php                   (charges report output page)
README.md
```

## Tools used

- XAMPP (Apache + PHP 8)
- Browser: Chromium

## How to open the form on XAMPP

1. Copy `Reservation.php` and `Charges.php` into `C:\xampp\htdocs\Basic software assignment\Task 05 (Reservation)\`.
2. Open XAMPP Control Panel and click **Start** next to Apache.
3. Open this address in the browser:

```
http://localhost/Basic software assignment/Task 05 (Reservation)/Reservation.php
```

The form uses `method="post"`. After a valid submit the page redirects to
`Charges.php`. The **Clear** button resets all fields.

---

## What the PDF asks

Write a web program for a hotel to calculate the charges for a stay from the
user inputs (Figure 1). When the user clicks the Reserve button, display the
charges (Figure 2).

Hotels and room charges per day:

| Hotel | Standard Double | Deluxe Twin Room | Executive Suite |
|---|---|---|---|
| Riverside hotel | Rs. 7500 | Rs. 8500 | Rs. 10000 |
| Lagoon view hotel | Rs. 8500 | Rs. 10000 | Rs. 12500 |
| Nature Villa | Rs. 10000 | Rs. 12500 | Rs. 15000 |
| Beach Resort | Rs. 12500 | Rs. 15000 | Rs. 20000 |

Activity charges per hour:

| Activity | Charge |
|---|---|
| Spa | Rs. 5000 |
| Cycling | Rs. 400 |
| Swimming | Rs. 1000 |
| Gym | Rs. 850 |

- For full board an additional fee of Rs. 3500 is charged.
- For half board, only the room charges are applied.

Example from the paper: `(12,500 * 2) + 3,500 + (5,000 * 2) + (1,000 * 1) = 39,500`

Input fields: Hotel Name, Room Type, No. of Days, Board Basis (Full / Half),
and activity hours for Spa, Cycling, Swimming and Gym.

Code: [Reservation.php](Reservation.php) and [Charges.php](Charges.php)

---

## Test inputs and results

All tests were done in the browser on the running XAMPP Apache server.

### Test 1 – Empty form submit

Input: click **Reserve** with every field empty.

Result: the form stays on the same page and shows 4 errors (Hotel Name,
Room Type, No. of Days, Board Basis). Activity hours are optional.
No PHP warnings.

### Test 2 – Valid submit (example from the paper)

Input:

| Field | Value |
|---|---|
| Hotel Name | `Beach Resort` |
| Room Type | `Standard Double` |
| No. of Days | `2` |
| Board Basis | `Full Board` |
| Spa (hrs) | `2` |
| Swimming (hrs) | `1` |
| Cycling (hrs) | `0` |
| Gym (hrs) | `0` |

Result: redirects to `Charges.php` and shows:

```
Hotel Name: Beach Resort
Room Type: Standard Double
No. of Days: 2
Board Basis: Full Board
Room Charges (12,500 x 2): 25,000
Board Charges (Full Board): 3,500
Spa (2 hr x Rs. 5,000): 10,000
Swimming (1 hr x Rs. 1,000): 1,000
Total Charges: Rs. 39,500
```

Matches the paper's example exactly.

### Test 3 – Wrong data

Input: Hotel `X`, Room Type `X`, Days `0`, Board `X`, Spa `-1`, Cycling `abc`.

Result: the form stays on the same page and shows errors:
"Please select a hotel", "Days must be a positive number",
"Please select a board type", "Hours must be 0 or more" (twice).
No PHP warnings.

### Test 4 – Report page opened directly

Input: open `Charges.php` in the browser with no form submit.

Result: no PHP warnings; the page redirects to `Reservation.php` because there
is no session data.