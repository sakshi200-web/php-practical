<?php
// Associative array of countries and their capital cities
$countries = array(
    "India" => "New Delhi",
    "France" => "Paris",
    "Japan" => "Tokyo",
    "Germany" => "Berlin",
    "Canada" => "Ottawa"
);

// Value to search (capital city)
$capital = "Tokyo";

// Using array_search() to find the country
$country = array_search($capital, $countries);

if ($country !== false) {
    echo "The capital city '$capital' belongs to country: $country";
} else {
    echo "The capital city '$capital' was not found in the array.";
}
?>