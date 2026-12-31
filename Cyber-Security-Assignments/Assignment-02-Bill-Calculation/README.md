# Assignment 02 – Bill Calculation (Web Programming)

- **Student:** M.N. Fatheen
- **Course:** Cyber Security – Batch 01
- **Subject:** Web Programming – PHP Form and Session
- **Date:** 31 December 2026

## Folder layout

```
Assignment-02-Bill-Calculation/
Assignment-02-Bill-Calculation.pdf   (question paper)
Bill Calculation.php                (input form + validation)
Your Total Bill.php                 (output page that shows the total bill)
README.md
```

## Tools used

- XAMPP (Apache + PHP 8)
- Browser: Chromium

## How to open the form on XAMPP

1. Copy both `.php` files into `C:\xampp\htdocs\Basic software assignment\Task 02 (Bill Calculation)\`.
2. Open XAMPP Control Panel and click **Start** next to Apache.
3. Open this address in the browser:

```
http://localhost/Basic software assignment/Task 02 (Bill Calculation)/Bill Calculation.php
```

The form uses `method="post"`. After a valid submit the page redirects to
`Your Total Bill.php`.

---

## What the PDF asks

Page 1 shows a form called "Grocery Bill Calculation". The user types a
quantity for each grocery item, then clicks "Calculate Bill". Each item has a
fixed price per unit.

Page 2 shows the result page. The output must look like:

- Heading: `Your Total Bill`
- Text: `Total Bill: Rs325`
- Link: `Go Back`

The PDF picture uses these quantities: Biscuits 1, Noodles 1, Bread 1,
Milk 1, Eggs 0, Dhal 1. That gives `50 + 100 + 40 + 60 + 0 + 75 = 325`.

## Form fields and prices

| Field | Price per unit |
|---|---|
| Biscuits | Rs50 each |
| Noodles | Rs100 each |
| Bread | Rs40 each |
| Milk | Rs60 each |
| Eggs | Rs5 each |
| Dhal | Rs75 each kg |

- All six fields must be filled in.
- Each field must contain only numbers.
- The quantity is stored in the session, then the page redirects to the
  output page.
- The output page multiplies each quantity by its price and shows the total.
- If the output page is opened directly, it shows `Total Bill: Rs0`.

Code: [Bill Calculation.php](Bill Calculation.php) and
[Your Total Bill.php](Your Total Bill.php)

---

## Test inputs and results

All tests were done in the browser on the running XAMPP Apache server.

### Test 1 – Empty form submit

Input: click **Calculate Bill** with every field empty.

Result: the form stays on the same page and shows "Input required" for all
six fields. No PHP warnings.

### Test 2 – Valid submit with zeros

Input: `1, 0, 0, 0, 0, 0` for Biscuits, Noodles, Bread, Milk, Eggs, Dhal.

Result: redirects to `Your Total Bill.php` and shows:

```
Your Total Bill
Total Bill: Rs50
Go Back
```

This confirms that `0` is accepted as a valid quantity.

### Test 3 – PDF example (output Rs325)

Input: `1, 1, 1, 1, 0, 1` for Biscuits, Noodles, Bread, Milk, Eggs, Dhal.

Result: redirects to `Your Total Bill.php` and shows:

```
Your Total Bill
Total Bill: Rs325
Go Back
```

This matches the PDF picture.

### Test 4 – Wrong data

Input: `abc, -5, 2.5, (space), 1x, 9999999999`.

Result: the form stays on the same page and shows "Only numbers are allowed"
for five fields (the space is treated as empty and shows "Input required").
The typed values stay in the fields. No PHP warnings.

### Test 5 – Output page opened directly

Input: open `Your Total Bill.php` in the browser with no form submit.

Result: the page shows `Total Bill: Rs0` and no PHP errors.
