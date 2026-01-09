<?php
// Calculate the total price based on the number of days
function calculatePrice($price_per_day, $start_date, $end_date) {
    $start_date = strtotime($start_date);
    $end_date = strtotime($end_date);
    $days = ($end_date - $start_date) / (60 * 60 * 24); // Calculate number of days
    return $days * $price_per_day;  // Return total price
}
?>
