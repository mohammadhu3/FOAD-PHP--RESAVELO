<?php
// Database connection settings
$host = 'localhost';  // Database server
$dbname = 'resavelo'; // Database name
$username = 'root';   // Database username
$password = '1234';       // Database password

try {
    // Create a PDO instance for connecting to the database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  // Set PDO to throw exceptions on errors
} catch (PDOException $e) {
    // If connection fails, output error message
    echo "Connection failed: " . $e->getMessage();
}
?>
