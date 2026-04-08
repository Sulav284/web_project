<?php
$conn = new mysqli("localhost", "root", "", "stock_db");

if ($conn->connect_error) {
    die("Connection failed");
}

$symbol = $_POST['symbol'];
$qty = $_POST['quantity'];

$sql = "INSERT INTO portfolio (symbol, quantity) VALUES ('$symbol', '$qty')";

if ($conn->query($sql) === TRUE) {
    echo "success";
} else {
    echo "error";
}

$conn->close();
?>