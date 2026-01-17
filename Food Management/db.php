<?php
$host = "localhost";
$username = "root";
$password = "Bappa@1430";
$database = "hostel";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
