<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start a session
session_start();

// Connect to database
$conn = new mysqli("localhost", "root", "", "furniture_shop");

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// Get and sanitize input
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Simple validation
if (empty($email) || empty($password)) {
    die("❌ Please fill in both email and password.");
}

// Check if user exists
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("❌ SQL error: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "❌ No account found with that email. <a href='../html/register.html'>Register here</a>";
} else {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        // Login successful
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];

        echo "✅ Login successful! Welcome, " . htmlspecialchars($user['first_name']) . ".";
        // You can redirect instead:
        // header("Location: dashboard.html");
    } else {
        echo "❌ Incorrect password. Please try again.";
    }
}

$stmt->close();
$conn->close();
?>

