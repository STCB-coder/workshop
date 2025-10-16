#include <stdio.h>
#include <string.h>

void success() {
    printf("Access!\n"); 
}

void check_password() {
    char pass[18];
    char realpass[18]="hellolll";
    printf("Enter password: ");
    scanf("%s", pass);
    if (pass == realpass) {
	success();
	};
    // No auth check - pure buffer overflow exploit
    printf("Input: %s\n", pass);
}

int main() {
    check_password();
    return 0;
}
