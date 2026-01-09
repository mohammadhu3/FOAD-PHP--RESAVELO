<?php
// Include necessary files
include('../config/db_connect.php');
include('../includes/functions_velos.php');
include('../includes/functions_reservation.php');

// Get bike details using the bike ID from the URL
$velo_id = $_GET['velo_id'];
$velo = getVeloById($pdo, $velo_id);

// If form is submitted, create the reservation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get user input
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $user_id = 1; // Example: User ID is hardcoded (should be dynamic)

    // Create reservation
    createReservation($pdo, $user_id, $velo_id, $start_date, $end_date);

    echo "Your reservation has been created!";
}
?>

<html>
<head>
    <title>Reservation Form</title>
</head>
<body>
    <h1>Reserve <?= $velo['name'] ?></h1>
    <form method="POST">
        <label for="start_date">Start Date:</label>
        <input type="date" name="start_date" required><br>
        <label for="end_date">End Date:</label>
        <input type="date" name="end_date" required><br>
        <button type="submit">Confirm Reservation</button>
    </form>
</body>
</html>
