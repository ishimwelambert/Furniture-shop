<?php
session_start();
include 'connect.php';

$product_id = $_POST['product_id'];
$session_id = session_id();

$check = $conn->query("SELECT * FROM cart WHERE session_id='$session_id' AND product_id=$product_id");

if ($check->num_rows > 0) {
    $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE session_id='$session_id' AND product_id=$product_id");
} else {
    $conn->query("INSERT INTO cart (session_id, product_id) VALUES ('$session_id', $product_id)");
}

echo json_encode(['status' => 'success']);
?>
