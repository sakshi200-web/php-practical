<?php
// Create Indexed Array of size 10
$numbers = array (5, 10, 15, 20, 25, 30, 35, 40, 45, 50);

// Print using for loop
echo "<h3>Indexed Array Elements (Using For loop)</h3>";

for ($i = 0; $i < count ($numbers); $i++){
    echo "Element at index $i = " .
    $numbers[$i] . "<br>";
}
?>