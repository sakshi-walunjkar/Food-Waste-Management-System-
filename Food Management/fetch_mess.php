<?php
include 'db.php';

$sql = "SELECT * FROM mess";
$result = $conn->query($sql);

$messData = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $messData[] = $row;
    }
}

echo json_encode($messData);
?>
