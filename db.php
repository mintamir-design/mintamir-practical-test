<?php
$serverName = "localhost";
$userName = "root";
$passWord = "";
$dbName = "students_database";

// Connect to database
$conn = new mysqli($serverName, $userName, $passWord, $dbName);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
