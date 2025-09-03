<?php
// Create an indexed array with duplicate values
$numbers = array(10, 20, 30, 20, 40, 10, 50, 30, 60);

echo "<h3>Original Array (with Duplicates):</h3>";
foreach ($numbers as $num) {
    echo $num . " ";
}

// Remove duplicates using array_unique()
$unique = array_unique($numbers);

echo "<h3>Array after Removing Duplicates:</h3>";
foreach ($unique as $num) {
    echo $num . " ";
}
?>