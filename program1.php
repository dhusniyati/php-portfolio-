<?php

// Declare an array
$numbers = array(12, 45, 7, 89, 34, 23);

// Assume the first element is the biggest
$biggest = $numbers[0];

// Loop through the array
for ($i = 1; $i < count($numbers); $i++) {
    if ($numbers[$i] > $biggest) {
        $biggest = $numbers[$i];
    }
}

// Print the biggest number
echo "The biggest number in the array is: " . $biggest;

?>