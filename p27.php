<?php
// Create an indexed array
$numbers = array(45, 12, 78, 34, 90, 23, 56);

echo "<h3>Original Array:</h3>";
foreach ($numbers as $num) {
    echo $num . " ";
}

// ---------------- Ascending Order using sort() ----------------
$asc = $numbers;   // copy original array
sort($asc);
echo "<h3>Array in Ascending Order (using sort):</h3>";
foreach ($asc as $num) {
    echo $num . " ";
}

// ---------------- Descending Order using rsort() ----------------
$desc = $numbers;  // copy original array
rsort($desc);
echo "<h3>Array in Descending Order (using rsort):</h3>";
foreach ($desc as $num) {
    echo $num . " ";
}
?>