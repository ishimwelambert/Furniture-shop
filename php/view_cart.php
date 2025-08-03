<?php
session_start();
include 'connect.php';

$session_id = session_id();

$sql = "SELECT p.name, p.price, p.image_path, c.quantity
        FROM cart c
        JOIN products p ON c.product_id = p.product_id
        WHERE c.session_id = '$session_id'";

$result = $conn->query($sql);
$cart = [];

while ($row = $result->fetch_assoc()) {
    $cart[] = $row;
}

echo json_encode($cart);
?>
