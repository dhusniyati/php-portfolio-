<?php

// Declare the number
$number = 5;
$factorial = 1;

// Calculate factorial using loop
for($i = 1; $i <= $number; $i++) {
    $factorial = $factorial * $i;
}

// Display result
echo "Factorial of $number is: $factorial";

?>