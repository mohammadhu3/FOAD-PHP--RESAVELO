<?php
// Include necessary files
include('../config/db_connect.php');
include('../includes/functions_velos.php');

// Get all bikes from the database
$velos = getAllVelos($pdo);
?>

<html>
<head>
    <title>Bike Rental Catalogue</title>
    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>
    <h1>Available Bikes for Rent</h1>
    <ul>
        <?php foreach ($velos as $velo): ?>
            <li>
                <img src="<?= $velo['image_url'] ?>" alt="<?= $velo['name'] ?>" />
                <h2><?= $velo['name'] ?></h2>
                <p>Price: <?= $velo['price'] ?>€ per day</p>
                <a href="reservation_form.php?velo_id=<?= $velo['id'] ?>">Reserve Now</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
