<?php
// Create Indexed Array of size 10
$numbers = array(5, 10, 15, 20, 25, 30, 35, 40, 45, 50);

// Print using foreach loop
echo "<h3>Indexed Array Elements (Using Foreach Loop)</h3>";

foreach ($numbers as $index => $value) {
    echo "Element at index $index = " . $value . "<br>";
}
?>