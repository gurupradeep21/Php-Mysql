<?php

$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "test_db";

$conn = new mysqli($servername, $username, $password);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "<h2>PHP and MySQL are working!</h2>";

$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "Database '$dbname' is ready.";
} else {
    echo "Error creating database: " . $conn->error;
}

$conn->close();
?>