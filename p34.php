<?php
// Associative array of fruits and their prices
$fruits = array(
    "Apple" => 120,
    "Banana" => 40,
    "Mango" => 100,
    "Orange" => 80,
    "Grapes" => 60
);

echo "Original Array: \n";
print_r($fruits);

// Sorting by values (ascending order)
asort($fruits);
echo "\nArray sorted by values (asort): \n";
print_r($fruits);

// Sorting by keys (ascending order)
ksort($fruits);
echo "\nArray sorted by keys (ksort): \n";
print_r($fruits);
?>