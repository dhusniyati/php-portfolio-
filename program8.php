<?php

$num1 = 24;
$num2 = 36;
$hcf = 1;

// Find the smaller number
$small = ($num1 < $num2) ? $num1 : $num2;

// Loop to find HCF
for($i = 1; $i <= $small; $i++)
{
    if($num1 % $i == 0 && $num2 % $i == 0)
    {
        $hcf = $i;
    }
}

echo "HCF of $num1 and $num2 is: $hcf";

?>