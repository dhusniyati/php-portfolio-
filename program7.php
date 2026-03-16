<?php

$marks = 85;

if($marks >= 90 && $marks <= 100)
{
    echo "Grade: A";
}
elseif($marks >= 80 && $marks <= 89)
{
    echo "Grade: B";
}
elseif($marks >= 70 && $marks <= 79)
{
    echo "Grade: C";
}
elseif($marks >= 60 && $marks <= 69)
{
    echo "Grade: D";
}
else
{
    echo "Grade: F";
}

?>  