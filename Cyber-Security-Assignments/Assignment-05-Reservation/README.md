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

1. Copy `Reservation.php` and `Charges.php` into `C:\\xampp\\htdocs\\Basic software assignment\\Task 05 (Reservation)\\`.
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

Input fields: Customer Name, Hotel Name, Room Type, Check-in Date,
Check-out Date, Board Basis (Full / Half), and activity hours for Spa,
Cycling, Swimming and Gym. The Check-in and Check-out dates use a calendar
picker (`<input type="date">`) and are stored in `YYYY-MM-DD` format. The
number of days is calculated from the two dates.

Code: [Reservation.php](Reservation.php) and [Charges.php](Charges.php)

---

## Test inputs and results

All tests were done in the browser on the running XAMPP Apache server.

### Test 1 – Empty form submit

Input: click **Reserve** with every field empty.

Result: the form stays on the same page and shows 6 errors (Customer Name,
Hotel Name, Room Type, Check-in Date, Check-out Date, Board Basis). Activity
hours are optional (0). No PHP warnings.

### Test 2 – Valid submit (example from the paper, Figure 2)

Input:

| Field | Value |
|---|---|
| Customer Name | `Saman Ratnayake` |
| Hotel Name | `Nature Villa` |
| Room Type | `Deluxe Twin Room` |
| Check-in Date | `2021-01-21` (calendar picker) |
| Check-out Date | `2021-01-23` (calendar picker) |
| Board Basis | `Full Board` |
| Spa (hrs) | `2` |
| Swimming (hrs) | `1` |
| Cycling (hrs) | `0` |
| Gym (hrs) | `0` |

Result: redirects to `Charges.php` and shows:

```
Customer Name: Saman Ratnayake
Hotel Name: Nature Villa
Room Type: Deluxe Twin Room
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

Input: Customer Name `123`, Hotel `X`, Room Type `X`, Check-in `13/40/2021`,
Check-out `2020-01-01`, Board `X`, Spa `-5`.

Result: the form stays on the same page and shows errors:
"Customer name must contain letters only", "Please select a hotel",
"Invalid check-in date", "Please select a board type", "Hours must be 0 or more".
(Check-out `2020-01-01` is a valid date, but the check-in is invalid, so the
check-out comparison is skipped.)
No PHP warnings.

### Test 4 – Report page opened directly

Input: open `Charges.php` in the browser with no form submit.

Result: no PHP warnings; the page redirects to `Reservation.php` because there
is no session data.