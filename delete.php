<?php
$conn = new mysqli("localhost", "root", "", "stock_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$symbol = $_POST['id'];

if ($symbol === '') {
    echo "error: no symbol provided";
    exit;
}


$sql = "DELETE FROM portfolio WHERE symbol = '$symbol'";

if ($conn->query($sql)) {
    echo "deleted";
} else {
    echo "error: " . $conn->error;
}

$stmt->close();
$conn->close();
?>