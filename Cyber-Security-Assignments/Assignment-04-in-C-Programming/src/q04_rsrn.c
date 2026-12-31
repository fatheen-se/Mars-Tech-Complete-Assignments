/* Assignment 04 - Question 4
 * Reverse Square Reverse Number (RSRN).
 * A number is a RSRN when its square is equal to the reverse of the
 * square of its reverse number.
 * Example: 12 -> 12 x 12 = 144, reverse of 12 is 21, 21 x 21 = 441,
 *          reverse of 441 = 144. Both are equal, so 12 is a RSRN.
 */
#include <stdio.h>

int reverse_number(int number)
{
    int reversed = 0;

    while (number > 0) {
        reversed = reversed * 10 + number % 10;
        number = number / 10;
    }

    return reversed;
}

int is_rsrn(int number)
{
    int reversed = reverse_number(number);
    int square = number * number;
    int reversed_square = reverse_number(reversed * reversed);

    return square == reversed_square;
}

int main(void)
{
    int number;
    int i;

    printf("Reverse Square Reverse Number\n");
    printf("=============================\n");
    printf("Enter a number: ");

    if (scanf("%d", &number) != 1) {
        printf("Invalid input!\n");
        return 1;
    }

    if (is_rsrn(number)) {
        printf("\n%d is a reverse square number.\n", number);
    } else {
        printf("\n%d is not a reverse square number.\n", number);
    }

    printf("\nReverse square numbers from 1 to 100:\n");
    for (i = 1; i <= 100; i++) {
        if (is_rsrn(i)) {
            printf("%d ", i);
        }
    }
    printf("\n");

    return 0;
}
