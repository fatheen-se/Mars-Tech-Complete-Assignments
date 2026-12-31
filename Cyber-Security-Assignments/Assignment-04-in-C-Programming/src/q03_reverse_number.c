/* Assignment 04 - Question 3
 * Find the reverse number of a given input number.
 */
#include <stdio.h>

int reverse_number(int number)
{
    int reversed = 0;
    int digit;

    if (number < 0) {
        number = -number;
    }

    while (number > 0) {
        digit = number % 10;
        reversed = reversed * 10 + digit;
        number = number / 10;
    }

    return reversed;
}

int main(void)
{
    int number;

    printf("Reverse Number\n");
    printf("==============\n");
    printf("Enter a number: ");

    if (scanf("%d", &number) != 1) {
        printf("Invalid input!\n");
        return 1;
    }

    printf("\nReverse of %d = %d\n", number, reverse_number(number));

    return 0;
}
