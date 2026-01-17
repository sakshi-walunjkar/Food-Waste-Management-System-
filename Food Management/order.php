<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_username = $_SESSION['username'];
    $food_item = $_POST['food_item'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO `order` (customer_username, food_item, quantity) VALUES ('$customer_username', '$food_item', '$quantity')";

    if ($conn->query($sql) === TRUE) {
        echo "Order placed successfully";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
