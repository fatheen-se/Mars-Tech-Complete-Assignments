# Assignment 03 – C Programming (String Handling)

- **Student:** M.N. Fatheen
- **Course:** Cyber Security – Batch 01
- **Subject:** C Programming – String Handling
- **Date:** 31 December 2026

## Question: Password Validation

Write a function `int check_password(char *password);` that takes a password
as a parameter, checks its strength and returns an integer rank from 0 to 9.
9 is the strongest password and 0 is the weakest.

The main function asks the user for a password, passes it to
`check_password`, gets the rank back and prints a message about the strength.

## Folder layout

```
Assignment-03-in-C-Programming/
Assignment-03-in-C-Programming.pdf
src/password_validation.c        (C source code)
build/password_validation.exe    (compiled program, made by gcc)
outputs/                         (real program output, saved from the run)
screenshots/                     (real screen captures of the runs)
README.md
```

## Tools used

- Compiler: `gcc` 8.1.0, MinGW-w64 (from Code::Blocks, `C:\Program Files\CodeBlocks\MinGW\bin\gcc.exe`)
- Build command:

```
gcc -Wall -Wextra -O2 src/password_validation.c -o build/password_validation.exe
```

- The file compiles with no errors and no warnings.

## How to build and run

Open a terminal in this folder:

```
gcc -Wall -Wextra -O2 src/password_validation.c -o build/password_validation.exe
build\password_validation.exe
```

## How the conditions are scored

| Condition | Score |
|---|---|
| Minimum 8 characters | 1 |
| At least 1 uppercase character | 2 |
| At least 3 lowercase characters | 2 |
| At least 1 symbol | 1 |
| At least 3 numeric characters that are not sequential | 3 |
| **Total** | **9** |

- A password with fewer than 8 characters is weak and gets rank 0 at once.
- Sequential numeric means a run of three digits in order like `123` or `321`.
  Such a password gets no score for the numeric condition.
- The rank is the sum of the scores of all satisfied conditions.
  Satisfying all conditions gives 9 (strongest). Satisfying none gives 0 (weakest).

## Rank to message

| Rank | Message |
|---|---|
| 0 | Weakest password |
| 1 – 2 | Weak password |
| 3 – 4 | Average password |
| 5 – 6 | Medium password |
| 7 – 8 | Strong password |
| 9 | Strongest password |

## Bonus: hidden password input

The password is typed without being shown, like the SSH password prompt.
The program reads each key with `_getch()`, so no character and no `*`
appears on the screen. The Backspace key removes the last character.

---

## Run 1 – short password

Password typed: `abc` (nothing is shown on the screen)

- Code: [src/password_validation.c](src/password_validation.c)
- Output: [outputs/run1_weakest.txt](outputs/run1_weakest.txt)
- Screenshot: [screenshots/run1_weakest.png](screenshots/run1_weakest.png)

Real output:

```
Password Strength Checker
========================
Enter a password:
Rank: 0 / 9
Message: Weakest password
```

![Run 1 output](screenshots/run1_weakest.png)

---

## Run 2 – sequential digits

Password typed: `hello123` (nothing is shown on the screen)

Length is 8 (+1), 5 lowercase letters (+2), digits `123` are sequential (+0).

- Code: [src/password_validation.c](src/password_validation.c)
- Output: [outputs/run2_average.txt](outputs/run2_average.txt)
- Screenshot: [screenshots/run2_average.png](screenshots/run2_average.png)

Real output:

```
Password Strength Checker
========================
Enter a password:
Rank: 3 / 9
Message: Average password
```

![Run 2 output](screenshots/run2_average.png)

---

## Run 3 – strong password

Password typed: `Hello135` (nothing is shown on the screen)

Length is 8 (+1), uppercase `H` (+2), lowercase `ello` (+2), digits `135` are
not sequential (+3). No symbol.

- Code: [src/password_validation.c](src/password_validation.c)
- Output: [outputs/run3_strong.txt](outputs/run3_strong.txt)
- Screenshot: [screenshots/run3_strong.png](screenshots/run3_strong.png)

Real output:

```
Password Strength Checker
========================
Enter a password:
Rank: 8 / 9
Message: Strong password
```

![Run 3 output](screenshots/run3_strong.png)

---

## Run 4 – strongest password

Password typed: `Hello@135` (nothing is shown on the screen)

Length is 8 (+1), uppercase `H` (+2), lowercase `ello` (+2), symbol `@` (+1),
digits `135` are not sequential (+3). Total 9.

- Code: [src/password_validation.c](src/password_validation.c)
- Output: [outputs/run4_strongest.txt](outputs/run4_strongest.txt)
- Screenshot: [screenshots/run4_strongest.png](screenshots/run4_strongest.png)

Real output:

```
Password Strength Checker
========================
Enter a password:
Rank: 9 / 9
Message: Strongest password
```

![Run 4 output](screenshots/run4_strongest.png)
