<?php
// Include necessary files
include('../config/db_connect.php');
include('../includes/functions_velos.php');
include('../includes/functions_reservation.php');

// Get the total number of bikes
$velos_count = count(getAllVelos($pdo));

// Get the total number of reservations
$reservations_count = count(getAllReservations($pdo));

// Get active reservations count
$active_reservations = 0;
$reservations = getAllReservations($pdo);
foreach ($reservations as $reservation) {
    if ($reservation['status'] == 'active') {
        $active_reservations++;
    }
}
?>

<head>
    <title>Bike Rental Catalogue</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>

<body>
    <h1>Admin Dashboard</h1>
    <p>Total Bikes: <?= $velos_count ?></p>
    <p>Total Reservations: <?= $reservations_count ?></p>
    <p>Active Reservations: <?= $active_reservations ?></p>
    <a href="velos.php">Manage Bikes</a> | <a href="reservations.php">Manage Reservations</a>
</body>
</html>
