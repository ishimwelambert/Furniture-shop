<?php
// Connect to database
$conn = new mysqli("localhost", "root", "", "furniture_shop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get and sanitize input
$first_name = $_POST['first_name'];
$second_name = $_POST['second_name'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Use prepared statement
$sql = "INSERT INTO users (first_name, second_name, dob, gender, phone, email, password) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $first_name, $second_name, $dob, $gender, $phone, $email, $password);

if ($stmt->execute()) {
    echo "✅ Registration successful!";
    // header("Location: login.html");
    // exit();
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
