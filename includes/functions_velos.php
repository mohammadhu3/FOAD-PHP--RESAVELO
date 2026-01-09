<?php
// Fetch all bikes
function getAllVelos($pdo) {
    $sql = "SELECT * FROM velos";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get a bike by its ID
function getVeloById($pdo, $id) {
    $sql = "SELECT * FROM velos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Add a new bike
function addVelo($pdo, $data) {
    $sql = "INSERT INTO velos (name, price, quantity, description, image_url) 
            VALUES (:name, :price, :quantity, :description, :image_url)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
}

// Update bike details
function updateVelo($pdo, $id, $data) {
    $sql = "UPDATE velos SET name = :name, price = :price, quantity = :quantity, 
            description = :description, image_url = :image_url WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $data['id'] = $id;  // Add ID to data for update
    $stmt->execute($data);
}

// Delete a bike
function deleteVelo($pdo, $id) {
    $sql = "DELETE FROM velos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}
?>
