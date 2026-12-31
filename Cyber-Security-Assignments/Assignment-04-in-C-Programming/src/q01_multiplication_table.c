/* Assignment 04 - Question 1
 * Multiplication table of a given number.
 * The input number must be greater than 1.
 */
#include <stdio.h>

void print_table(int number)
{
    int i;

    for (i = 1; i <= 15; i++) {
        printf("%d x %d = %d\n", i, number, i * number);
    }
}

int main(void)
{
    int number = 0;

    printf("Multiplication Table\n");
    printf("===================\n");
    printf("Enter a number greater than 1: ");

    for (;;) {
        if (scanf("%d", &number) != 1) {
            printf("Invalid input! The number must be greater than 1.\n");
            while (getchar() != '\n' && !feof(stdin))
                ;
            if (feof(stdin)) {
                return 1;
            }
        } else if (number <= 1) {
            printf("Invalid input! The number must be greater than 1.\n");
        } else {
            break;
        }
        printf("Enter a number greater than 1: ");
    }

    printf("\nMultiplication table of %d:\n", number);
    print_table(number);

    return 0;
}
