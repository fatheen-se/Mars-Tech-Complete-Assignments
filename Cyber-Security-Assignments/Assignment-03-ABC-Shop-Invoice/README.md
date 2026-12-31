# Assignment 03 – ABC Shop Invoice (Web Programming)

- **Student:** M.N. Fatheen
- **Course:** Cyber Security – Batch 01
- **Subject:** Web Programming – PHP (ITE 2722 practical exam, August 2019)
- **Date:** 31 December 2026

## Folder layout

```
Assignment-03-ABC-Shop-Invoice/
Assignment-03-ABC-Shop-Invoice.pdf   (question paper)
Form.php                            (input form + validation)
Invoice.php                         (invoice output page)
README.md
```

## Tools used

- XAMPP (Apache + PHP 8)
- Browser: Chromium

## How to open the form on XAMPP

1. Copy both `.php` files into `C:\xampp\htdocs\Basic software assignment\Task 03 (ABC Shop Invoice )\`.
2. Open XAMPP Control Panel and click **Start** next to Apache.
3. Open this address in the browser:

```
http://localhost/Basic software assignment/Task 03 (ABC Shop Invoice )/Form.php
```

The form uses `method="post"`. After a valid submit the page redirects to
`Invoice.php`. The **Clear** button resets all fields.

---

## What the PDF asks

Write a web program (PHP) that generates the invoice of a shop from the
customer inputs. If the user clicks the clear button, all fields must be
cleared. If the user clicks Submit, the invoice must be shown. The price in
the invoice is the total price for each item (quantity times unit price).

The form collects:

- Shop Name
- Address
- Contact Number
- Email Address
- Item rows (4 rows): Item Code, Item Name, Quantity, Price

## Discount rules

Discounts are calculated per item:

- If the quantity is greater than 10 → 2% discount.
- If the quantity is greater than 20 → 10% discount.
- If the quantity is greater than 50 → 5 items are free for each 30 items.

Only the highest matching rule is applied to each item.

Code: [Form.php](Form.php) and [Invoice.php](Invoice.php)

---

## Test inputs and results

All tests were done in the browser on the running XAMPP Apache server.

### Test 1 – Empty form submit

Input: click **Submit** with every field empty.

Result: the form stays on the same page and shows 20 errors (4 shop fields
plus 4 fields for each of the 4 item rows). No PHP warnings.

### Test 2 – Valid submit

Input:

| Field | Value |
|---|---|
| Shop Name | `ABC Shop` |
| Address | `12 Main St, Colombo` |
| Contact Number | `011-234-5678` |
| Email Address | `abc@shop.lk` |
| Item 1 | Code `A1`, Name `Item One`, Qty `5`, Price `100` |
| Item 2 | Code `A2`, Name `Item Two`, Qty `15`, Price `50` |
| Item 3 | Code `A3`, Name `Item Three`, Qty `25`, Price `40` |
| Item 4 | Code `A4`, Name `Item Four`, Qty `60`, Price `10` |

Result: redirects to `Invoice.php` and shows:

```
ABC Shop
12 Main St, Colombo
Contact: 011-234-5678
Email: abc@shop.lk
Item Code  Item Name   Quantity  Price
A1         Item One    5         500
A2         Item Two    15        750
A3         Item Three  25        1000
A4         Item Four   60        600
Discount   215
Total      2635
```

Price column is the total per item (5*100, 15*50, 25*40, 60*10).
Discounts: 0 + (750*0.02=15) + (1000*0.1=100) + (10*10=100) = 215.
Total: 500 + (750-15) + (1000-100) + (600-100) = 2635.

### Test 3 – Wrong data

Input: bad contact number `123` and bad email `not-email`, with valid items.

Result: the form stays on the same page and shows "Invalid Contact Format"
and "Invalid Email Format". No PHP warnings.

### Test 4 – Invoice page opened directly

Input: open `Invoice.php` in the browser with no form submit.

Result: no PHP warnings; the page redirects to `Form.php` because there is
no session data.