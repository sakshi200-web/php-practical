<?php
// Create Indexed Array
$numbers = array(5, 10, 15, 20, 25, 30, 35, 40, 45, 50);

// Initialize sum
$sum = 0;

// Loop through array and calculate sum
foreach ($numbers as $value) {
    $sum += $value;
}

// Print the array and sum
echo "<h3>Numbers in the Array:</h3>";
foreach ($numbers as $num) {
    echo $num . " ";
}

echo "<h3>Sum of All Numbers = " . $sum . "</h3>";
?>