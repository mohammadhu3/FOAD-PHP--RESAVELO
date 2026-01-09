<?php
// Create a new reservation
function createReservation($pdo, $user_id, $velo_id, $start_date, $end_date) {
    $sql = "INSERT INTO reservations (user_id, velo_id, start_date, end_date, total_price) 
            VALUES (:user_id, :velo_id, :start_date, :end_date, :total_price)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'user_id' => $user_id,
        'velo_id' => $velo_id,
        'start_date' => $start_date,
        'end_date' => $end_date,
        'total_price' => calculatePrice($velo_id, $start_date, $end_date)
    ]);
}

// Fetch all reservations
function getAllReservations($pdo) {
    $sql = "SELECT * FROM reservations";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Update reservation status (e.g. confirmed, rejected)
function updateReservationStatus($pdo, $id, $status) {
    $sql = "UPDATE reservations SET status = :status WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['status' => $status, 'id' => $id]);
}

// Cancel a reservation
function cancelReservation($pdo, $id) {
    $sql = "DELETE FROM reservations WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}
?>
