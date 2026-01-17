<?php
$servername = "localhost"; // Change if needed
$username = "root"; // Your DB username
$password = "Bappa@1430"; // Your DB password
$database = "hostel"; // Your database name

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
