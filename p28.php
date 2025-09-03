<?php
// Create an array
$fruits = array("Apple", "Banana", "Mango", "Orange", "Grapes");

// Value to search
$search = "Mango";

echo "<h3>Array Elements:</h3>";
foreach ($fruits as $f) {
    echo $f . " ";
}

// Check if value exists using in_array()
if (in_array($search, $fruits)) {
    echo "<h3>Value '$search' exists in the array ✅</h3>";
} else {
    echo "<h3>Value '$search' does NOT exist in the array ❌</h3>";
}
?>