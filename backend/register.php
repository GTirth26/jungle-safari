<?php
require_once __DIR__ . '/security_headers.php';
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    // Prevent client-side privilege escalation: public signup always assigns 'user'
    $role     = 'user';

    // Server-side validation
    if (empty($username) || strlen($username) < 2 || strlen($username) > 50) {
        die("Username must be between 2 and 50 characters. <a href='../frontend/register.html'>Go back</a>");
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please provide a valid email address. <a href='../frontend/register.html'>Go back</a>");
    }
    if (strlen($password) < 6) {
        die("Password must be at least 6 characters long. <a href='../frontend/register.html'>Go back</a>");
    }

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $check->close();
        echo "Email already registered. <a href='../frontend/login.html'>Login</a>";
        exit;
    }
    $check->close();

    // Hash password securely using bcrypt
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $hashedPassword, $role);

    if ($stmt->execute()) {
        header("Location: ../frontend/login.html?registered=1");
        exit;
    } else {
        echo "Error creating account. Please try again.";
    }
}
?>
