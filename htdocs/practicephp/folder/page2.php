<?php

function HelloWorld($number , $number2) {
    $number3 = $number + $number2;
    echo "Hello, World! " . $number . "<br>" . "Hello, World! " . $number2 . "<br>" . "Hello, World! " . $number3 . "<br>";
}

HelloWorld(5, 10);

$text = "WAOW";
echo strlen($text); // Length of string
echo strtoupper($text); // Convert to uppercase
echo strtolower($text); // Convert to lowercase

// Math functions
echo rand(1, 10); // Random number between 1 and 10
echo round(3.7); // Round to nearest integer

// Date functions
echo date("Y-m-d"); // Current date
echo date("H:i:s"); // Current time

if (isset($numebr3))
{
    echo "The variable is set and its value is: " . $number3;
} else {
    echo "The variable is not set.";
}

?>