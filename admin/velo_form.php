<?php
// Include necessary files
include('../config/db_connect.php');
include('../includes/functions_velos.php');

// If editing a bike
if (isset($_GET['id'])) {
    $velo = getVeloById($pdo, $_GET['id']);
} else {
    $velo = null;
}

// Handle form submission for adding or updating a bike
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'quantity' => $_POST['quantity'],
        'description' => $_POST['description'],
        'image_url' => $_POST['image_url']
    ];

    if ($velo) {
        updateVelo($pdo, $velo['id'], $data);
        header('Location: velos.php');
    } else {
        addVelo($pdo, $data);
        header('Location: velos.php');
    }
}
?>

<html>
<head>
    <title><?= $velo ? 'Edit Bike' : 'Add New Bike' ?></title>
</head>
<body>
    <h1><?= $velo ? 'Edit Bike' : 'Add New Bike' ?></h1>
    <form method="POST">
        <label for="name">Bike Name:</label>
        <input type="text" name="name" value="<?= $velo['name'] ?? '' ?>" required><br>
        <label for="price">Price per Day (€):</label>
        <input type="number" name="price" value="<?= $velo['price'] ?? '' ?>" required><br>
        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" value="<?= $velo['quantity'] ?? '' ?>" required><br>
        <label for="description">Description:</label>
        <textarea name="description"><?= $velo['description'] ?? '' ?></textarea><br>
        <label for="image_url">Image URL:</label>
        <input type="text" name="image_url" value="<?= $velo['image_url'] ?? '' ?>"><br>
        <button type="submit"><?= $velo ? 'Update Bike' : 'Add Bike' ?></button>
    </form>
</body>
</html>
