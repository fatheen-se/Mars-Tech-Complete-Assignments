/* Assignment 03 - C Programming
 * Password Validation
 * Checks the strength of a password and returns a rank from 0 to 9.
 */
#include <stdio.h>
#include <string.h>
#include <ctype.h>
#include <io.h>
#include <conio.h>

#define MAX_LEN 100

/* Read a password from the console without showing anything on the
 * screen, like the SSH password prompt. The Backspace key works too. */
void read_password(char *password, int size)
{
    int i = 0;
    int ch;

    while (i < size - 1) {
        ch = _getch();
        if (ch == '\r' || ch == '\n') {
            break;
        }
        if (ch == '\b') {
            if (i > 0) {
                i--;
            }
            continue;
        }
        if (ch >= 32 && ch <= 126) {
            password[i++] = (char)ch;
        }
    }
    password[i] = '\0';
    printf("\n");
}

/* Check the password strength. Returns a rank from 0 to 9.
 * Score: length >= 8 gives 1, one uppercase gives 2,
 * three lowercase gives 2, one symbol gives 1,
 * three digits that are not sequential gives 3. Total 9.
 * A password with less than 8 characters gets rank 0. */
int check_password(char *password)
{
    int length = (int)strlen(password);
    int upper = 0;
    int lower = 0;
    int symbol = 0;
    int digit = 0;
    int sequential = 0;
    int score = 0;
    int i;
    char digits[MAX_LEN];
    int digit_count = 0;

    /* Condition 1: minimum 8 characters, else weak and ranked 0 */
    if (length < 8) {
        return 0;
    }
    score += 1;

    /* Count characters by type and keep digits in the order typed */
    for (i = 0; i < length; i++) {
        unsigned char c = (unsigned char)password[i];

        if (isupper(c)) {
            upper++;
        } else if (islower(c)) {
            lower++;
        } else if (isdigit(c)) {
            digit++;
            if (digit_count < MAX_LEN) {
                digits[digit_count] = password[i];
                digit_count++;
            }
        } else if (c > 32) {
            symbol++;
        }
    }

    /* Condition 2: at least one uppercase character */
    if (upper >= 1) {
        score += 2;
    }

    /* Condition 3: at least three lowercase characters */
    if (lower >= 3) {
        score += 2;
    }

    /* Condition 4: at least one symbol */
    if (symbol >= 1) {
        score += 1;
    }

    /* Condition 5: at least three digits and not sequential.
     * A run like 123 or 321 in the typed order is sequential. */
    for (i = 0; i + 2 < digit_count; i++) {
        int a = digits[i] - '0';
        int b = digits[i + 1] - '0';
        int c = digits[i + 2] - '0';

        if ((b == a + 1 && c == b + 1) || (b == a - 1 && c == b - 1)) {
            sequential = 1;
            break;
        }
    }
    if (digit >= 3 && !sequential) {
        score += 3;
    }

    return score;
}

int main(void)
{
    char password[MAX_LEN];
    int rank;

    printf("Password Strength Checker\n");
    printf("========================\n");
    printf("Enter a password: ");
    fflush(stdout);

    /* On a console the password is hidden. If input comes from a pipe
     * or a file, read it with fgets so the program works there too. */
    if (_isatty(_fileno(stdin))) {
        read_password(password, MAX_LEN);
    } else {
        if (fgets(password, MAX_LEN, stdin) == NULL) {
            return 0;
        }
        password[strcspn(password, "\r\n")] = '\0';
        printf("\n");
    }

    rank = check_password(password);

    printf("Rank: %d / 9\n", rank);

    if (rank == 0) {
        printf("Message: Weakest password\n");
    } else if (rank <= 2) {
        printf("Message: Weak password\n");
    } else if (rank <= 4) {
        printf("Message: Average password\n");
    } else if (rank <= 6) {
        printf("Message: Medium password\n");
    } else if (rank <= 8) {
        printf("Message: Strong password\n");
    } else {
        printf("Message: Strongest password\n");
    }

    return 0;
}
