<?php
// Connect to the database
$conn = new mysqli("localhost", "root", "", "my_website");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Find user by email
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        echo "Login successful. Welcome, " . htmlspecialchars($user["username"]) . "!";
        // Here you could redirect or start a session
    } else {
        echo "Invalid email or password.";
    }

    $stmt->close();
}

$conn->close();
?>
