
<?php
// Create an array of 6 elements
$numbers = array(10, 20, 30, 40, 50, 60);

echo "<h3>Original Array:</h3>";
foreach ($numbers as $num) {
    echo $num . " ";
}

// ---------------- Without array_reverse() ----------------
echo "<h3>Array in Reverse Order (Without array_reverse):</h3>";
for ($i = count($numbers) - 1; $i >= 0; $i--) {
    echo $numbers[$i] . " ";
}

// ---------------- With array_reverse() ----------------
echo "<h3>Array in Reverse Order (Using array_reverse):</h3>";
$reversed = array_reverse($numbers);
foreach ($reversed as $num) {
    echo $num . " ";
}
?>