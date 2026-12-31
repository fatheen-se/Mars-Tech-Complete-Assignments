# Assignment 04 – C Programming (User Defined Functions)

- **Student:** M.N. Fatheen
- **Course:** Cyber Security – Batch 01
- **Subject:** C Programming – User Defined Functions
- **Date:** 31 December 2026

## Folder layout

```
Assignment-04-in-C-Programming/
src/q01_multiplication_table.c
src/q02_digit_decompose.c
src/q03_reverse_number.c
src/q04_rsrn.c
build/q01_multiplication_table.exe
build/q02_digit_decompose.exe
build/q03_reverse_number.exe
build/q04_rsrn.exe
outputs/q01_run.txt ... q04_run.txt   (real program output, saved from the run)
screenshots/q01..q04*.png             (real screen captures of the runs)
README.md
```

## Tools used

- Compiler: `gcc` 8.1.0, MinGW-w64 (`C:\Program Files\CodeBlocks\MinGW\bin\gcc.exe`)
- Build command (one file at a time):

```
gcc -Wall -Wextra -O2 src/q01_multiplication_table.c -o build/q01_multiplication_table.exe
gcc -Wall -Wextra -O2 src/q02_digit_decompose.c -o build/q02_digit_decompose.exe
gcc -Wall -Wextra -O2 src/q03_reverse_number.c -o build/q03_reverse_number.exe
gcc -Wall -Wextra -O2 src/q04_rsrn.c -o build/q04_rsrn.exe
```

- All four files compile with no errors and no warnings.

## How to run

From the `build` folder, for example:

```
.\q01_multiplication_table.exe
```

---

## Question 1 – Multiplication table

Create a user defined function to display a multiplication table for a given
number and input number should be greater 1.

- Function: `void print_table(int number)` prints the rows from 1 to 15.
- If the input is 1 or less (or not a number), the program prints an error
  message and asks again for a number greater than 1.
- Example in the PDF: input 5 gives `1 x 5 = 5` up to `15 x 5 = 75`.

- Code: [src/q01_multiplication_table.c](src/q01_multiplication_table.c)
- Output: [outputs/q01_run.txt](outputs/q01_run.txt)
- Screenshot: [screenshots/q01_multiplication_table.png](screenshots/q01_multiplication_table.png)

Run: the user first types `1` (rejected), then `5`.

Real output:

```
Multiplication Table
===================
Enter a number greater than 1: Invalid input! The number must be greater than 1.
Enter a number greater than 1:
Multiplication table of 5:
1 x 5 = 5
2 x 5 = 10
3 x 5 = 15
4 x 5 = 20
5 x 5 = 25
6 x 5 = 30
7 x 5 = 35
8 x 5 = 40
9 x 5 = 45
10 x 5 = 50
11 x 5 = 55
12 x 5 = 60
13 x 5 = 65
14 x 5 = 70
15 x 5 = 75
```

![Q1 output](screenshots/q01_multiplication_table.png)

---

## Question 2 – Decompose a number into digits

Create a user defined function to decompose a number into individual digits
and display them with their position value.

- Function: `void decompose(int number)` takes the digits from right to left.
- The digit in the 1s place is shown first, then the 10s place, and so on.
- Example in the PDF: input 1234 gives `No. of 1s = 4`, `No. of 10s = 3`,
  `No. of 100s = 2`, `No. of 1000s = 1`.

- Code: [src/q02_digit_decompose.c](src/q02_digit_decompose.c)
- Output: [outputs/q02_run.txt](outputs/q02_run.txt)
- Screenshot: [screenshots/q02_digit_decompose.png](screenshots/q02_digit_decompose.png)

Run: input `1234`.

Real output:

```
Digit Decomposer
================
Enter a number:
No. of 1s = 4
No. of 10s = 3
No. of 100s = 2
No. of 1000s = 1
```

![Q2 output](screenshots/q02_digit_decompose.png)

---

## Question 3 – Reverse a number

Create a user defined function to find a reverse number for the given input
number.

- Function: `int reverse_number(int number)` builds the reversed number from
  the digits taken from the right side and returns it.
- Example in the PDF: input 123 gives output 321.

- Code: [src/q03_reverse_number.c](src/q03_reverse_number.c)
- Output: [outputs/q03_run.txt](outputs/q03_run.txt)
- Screenshot: [screenshots/q03_reverse_number.png](screenshots/q03_reverse_number.png)

Run: input `123`.

Real output:

```
Reverse Number
==============
Enter a number:
Reverse of 123 = 321
```

![Q3 output](screenshots/q03_reverse_number.png)

---

## Question 4 – Reverse Square Reverse Number (RSRN)

Create a function to verify whether the given input is a
'Reverse Square Reverse Number'. Find such numbers from range 1 to 100.

- Rule: a number `n` is a RSRN when `sqr(n)` is equal to the reverse of
  `sqr(reverse(n))`.
- Example in the PDF: 12 is a RSRN because `sqr(12) = 144`, reverse of 12 is
  21, `sqr(21) = 441`, and reverse of 441 is 144. Both are equal.
- Functions: `int reverse_number(int number)` and `int is_rsrn(int number)`.
  `is_rsrn` returns 1 when the number is a RSRN, else 0.
- Numbers from 1 to 100 that are RSRN: 1, 2, 3, 11, 12, 13, 21, 22, 31.

- Code: [src/q04_rsrn.c](src/q04_rsrn.c)
- Output: [outputs/q04_run.txt](outputs/q04_run.txt)
- Screenshot: [screenshots/q04_rsrn.png](screenshots/q04_rsrn.png)

Run: input `12`.

Real output:

```
Reverse Square Reverse Number
=============================
Enter a number:
12 is a reverse square number.

Reverse square numbers from 1 to 100:
1 2 3 11 12 13 21 22 31
```

![Q4 output](screenshots/q04_rsrn.png)
