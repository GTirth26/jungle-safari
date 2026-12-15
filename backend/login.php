<?php
require_once __DIR__ . '/security_headers.php';
session_start();
require_once "db.php";
require_once "rate_limiter.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Server-side validation
    if (empty($email) || empty($password) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please enter a valid email and password. <a href='../frontend/login.html'>Go back</a>");
    }

    // Rate limit check (max 5 failed attempts -> 5 min lockout)
    $limit = check_login_rate_limit($email);
    if (!$limit['allowed']) {
        $mins = ceil($limit['remaining_seconds'] / 60);
        die("Too many failed login attempts. Please try again in {$mins} minute(s). <a href='../frontend/login.html'>Go back</a>");
    }

    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            clear_login_rate_limit($email);
            session_regenerate_id(true);
            $_SESSION['user_id']  = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = $row['role'];

            if ($row['role'] === 'admin') {
                header("Location: ../frontend/admin.html");
            } else {
                header("Location: ../frontend/home.html");
            }
            exit;
        }
    }

    $fail = record_failed_login($email);
    if ($fail['locked']) {
        die("Too many failed attempts. Account locked for 5 minutes. <a href='../frontend/login.html'>Go back</a>");
    }
    echo "Invalid email or password. (" . $fail['attempts_left'] . " attempt(s) left) <a href='../frontend/login.html'>Try again</a>";
}
?>
