<?php
// 1. Connect to MySQL (update credentials if needed)
$conn = new mysqli("localhost", "root", "", "greenhome");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Get POST data
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// 3. Password match check
if ($password !== $confirm_password) {
    echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
    exit;
}

// 4. Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// 5. Insert user (use prepared statement to avoid SQL injection)
$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $hashedPassword);

if ($stmt->execute()) {
    // Registration successful, redirect to home
    header("Location: green_home.html");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

// 6. Close connection
$stmt->close();
$conn->close();
?>
