<?php
$servername = "localhost";
$username = "np03cs4a250322";
$password = "7XHsjdRkMPydne";
$dbname = "np03cs4a250322";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>