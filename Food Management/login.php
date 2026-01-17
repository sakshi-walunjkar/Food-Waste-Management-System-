<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if user is a customer
    $sql = "SELECT * FROM customer WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['username'] = $username;
        header("Location: index.html");
    } else {
        // Check if user is an administrator
        $sql_admin = "SELECT * FROM administrator WHERE username = '$username' AND password = '$password'";
        $result_admin = $conn->query($sql_admin);

        if ($result_admin->num_rows > 0) {
            $_SESSION['admin'] = $username;
            header("Location: admin_dashboard.php");
        } else {
            echo "Invalid username or password";
        }
    }
}
?>
