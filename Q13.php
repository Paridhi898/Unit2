<?php

//Write a PHP program that reads 10 numbers and stops input when a negative number is entered.
$numbers = array(); // Array to store numbers

for ($i = 1; $i <= 10; $i++) {
    // Read input from user
    echo "Enter number $i: ";
    $handle = fopen("php://stdin", "r");
    $num = (int)trim(fgets($handle));

    // Stop if negative number is entered
    if ($num < 0) {
        echo "Negative number entered. Stopping input.\n";
        break;
    }

    // Store number
    $numbers[] = $num;
}

// Display the numbers entered
echo "Numbers entered: " . implode(", ", $numbers) . "\n";
?>
