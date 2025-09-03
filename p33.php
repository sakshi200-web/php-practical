<?php
// Associative array of students and their marks
$students = array(
    "aryan" => 85,
    "Sakshi" => 90,
    "disha" => 78,
    "ojasvi" => 92
);

// Key to check
$key = "Aman";

// Using array_key_exists() to check if key exists
if (array_key_exists($key, $students)) {
    echo "Key '$key' exists in the array with value: " . $students[$key];
} else {
    echo "Key '$key' does not exist in the array.";
}
?>