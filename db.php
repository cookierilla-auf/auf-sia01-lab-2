<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "users";

// Create connection
try {
    $conn = new mysqli($servername, $username, $password, $dbname);
} catch (Exception $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    echo "System currently unavailable. Please try again later.";
    exit();
}
?>