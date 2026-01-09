<?php
// Include necessary files
include('../config/db_connect.php');
include('../includes/functions_reservation.php');

// Get all reservations
$reservations = getAllReservations($pdo);

// Handle changing the status of a reservation (approve, reject, or cancel)
if (isset($_GET['status']) && isset($_GET['id'])) {
    $status = $_GET['status'];
    $id = $_GET['id'];
    updateReservationStatus($pdo, $id, $status);
    header('Location: reservations.php');
}
?>

<html>
<head>
    <title>Manage Reservations</title>
</head>
<body>
    <h1>Manage Reservations</h1>
    <ul>
        <?php foreach ($reservations as $reservation): ?>
            <li>
                <p>Reservation ID: <?= $reservation['id'] ?></p>
                <p>Bike ID: <?= $reservation['velo_id'] ?> | Start: <?= $reservation['start_date'] ?> | End: <?= $reservation['end_date'] ?></p>
                <p>Status: <?= $reservation['status'] ?? 'Pending' ?></p>
                <a href="?status=approved&id=<?= $reservation['id'] ?>">Approve</a> |
                <a href="?status=rejected&id=<?= $reservation['id'] ?>">Reject</a> |
                <a href="?status=canceled&id=<?= $reservation['id'] ?>">Cancel</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
