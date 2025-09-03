<?php
// Create Indexed Array
$numbers = array(25, 78, 12, 56, 89, 43, 7, 90, 34, 62);

// Find largest and smallest using built-in functions
$largest = max($numbers);
$smallest = min($numbers);

// Print the array
echo "<h3>Numbers in the Array:</h3>";
foreach ($numbers as $num) {
    echo $num . " ";
}

// Print largest and smallest
echo "<h3>Largest Number = " . $largest . "</h3>";
echo "<h3>Smallest Number = " . $smallest . "</h3>";
?>