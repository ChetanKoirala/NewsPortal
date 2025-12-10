<?php
// echo "Attempting to connect to MySQL server...<br>";

// Development Connection
$host = "localhost"; // Server name or IP
$user = "root";      // MySQL username
$pass = "";          // MySQL password
$db = "news-portal"; // Database name

// Creating a connection to the DataBase
$con = mysqli_connect($host, $user, $pass, $db);

// Check if the connection is successful
if (!$con) {
    die("Database Connection Error: " . mysqli_connect_error());
} 
?>
