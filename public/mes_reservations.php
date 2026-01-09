<?php
// public/mes_reservations.php
include dirname(__DIR__) . '/includes/functions_reservation.php';
require dirname(__DIR__) . '/config/db_connect.php';

// user_id = 1 for test
$reservations = getReservationsByUser($pdo, 1);

include dirname(__DIR__) . '/views/partials/header.php';
?>

<h1>Mes réservations</h1>

<table>
    <thead>
        <tr>
            <th>Vélo</th>
            <th>Start</th>
            <th>End</th>
            <th>Total (€)</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($reservations as $res): ?>
        <tr>
            <td><?= htmlspecialchars($res['velo_name']) ?></td>
            <td><?= htmlspecialchars($res['start_date']) ?></td>
            <td><?= htmlspecialchars($res['end_date']) ?></td>
            <td><?= htmlspecialchars($res['total_price']) ?></td>
            <td><?= htmlspecialchars($res['status']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include dirname(__DIR__) . '/views/partials/footer.php'; ?>
