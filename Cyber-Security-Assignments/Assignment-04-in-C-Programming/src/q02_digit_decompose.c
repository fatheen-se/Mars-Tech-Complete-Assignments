/* Assignment 04 - Question 2
 * Decompose a number into its individual digits and display them
 * with their position value.
 */
#include <stdio.h>

void decompose(int number)
{
    int place = 1;
    int digit;

    if (number < 0) {
        number = -number;
    }
    if (number == 0) {
        printf("No. of 1s = 0\n");
        return;
    }

    while (number > 0) {
        digit = number % 10;
        printf("No. of %ds = %d\n", place, digit);
        number = number / 10;
        place = place * 10;
    }
}

int main(void)
{
    int number;

    printf("Digit Decomposer\n");
    printf("================\n");
    printf("Enter a number: ");

    if (scanf("%d", &number) != 1) {
        printf("Invalid input!\n");
        return 1;
    }

    printf("\n");
    decompose(number);

    return 0;
}
