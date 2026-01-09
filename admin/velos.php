<?php
// Include necessary files
include('../config/db_connect.php');
include('../includes/functions_velos.php');

// Get all bikes
$velos = getAllVelos($pdo);

// Handle bike deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    deleteVelo($pdo, $id);
    header('Location: velos.php');
}
?>

<html>
<head>
    <title>Manage Bikes</title>
</head>
<body>
    <h1>Manage Bikes</h1>
    <a href="velo_form.php">Add New Bike</a>
    <ul>
        <?php foreach ($velos as $velo): ?>
            <li>
                <img src="<?= $velo['image_url'] ?>" alt="<?= $velo['name'] ?>" width="100"/>
                <h2><?= $velo['name'] ?></h2>
                <p>Price: <?= $velo['price'] ?>€ per day</p>
                <a href="velo_form.php?id=<?= $velo['id'] ?>">Edit</a> |
                <a href="?delete=<?= $velo['id'] ?>">Delete</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
