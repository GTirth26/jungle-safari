<?php
require_once __DIR__ . '/security_headers.php';
require_once 'db.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$showPayment = false;
$bookingData = [
    'park' => '',
    'name' => '',
    'phone' => '',
    'email' => '',
    'persons' => '',
    'total' => '',
    'date' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $park = trim($_POST['nationalPark'] ?? '');
    $name = trim(($_POST['firstName'] ?? '') . ' ' . ($_POST['middleName'] ?? '') . ' ' . ($_POST['lastName'] ?? ''));
    $name = preg_replace('/\s+/', ' ', $name);
    $phone = trim($_POST['contactNumber'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $persons = filter_var($_POST['numPersons'] ?? 0, FILTER_VALIDATE_INT);

    // Server-side validation
    if (empty($park) || strlen($name) < 2) {
        die("Please provide a valid park and full name.");
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please provide a valid email address.");
    }
    if (!preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
        die("Please provide a valid contact number.");
    }
    if ($persons === false || $persons < 1 || $persons > 50) {
        die("Number of persons must be between 1 and 50.");
    }

    $showPayment = true;
    $bookingData['park'] = $park;
    $bookingData['name'] = $name;
    $bookingData['phone'] = $phone;
    $bookingData['email'] = $email;
    $bookingData['persons'] = $persons;
    $bookingData['total'] = '₹' . ($persons * 1000);
    $bookingData['date'] = date('d/m/Y');

    $stmt = $conn->prepare("INSERT INTO bookings (park, name, phone, email, persons, total, date) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssiss", $bookingData['park'], $bookingData['name'], $bookingData['phone'], $bookingData['email'], $bookingData['persons'], $bookingData['total'], $bookingData['date']);

    if ($stmt->execute()) {
        header("Location: ../frontend/success.html");
        exit();
    } else {
        echo "Error saving booking. Please try again.";
    }

    $stmt->close();
    $conn->close();

} elseif (!empty($_GET)) {
    $showPayment = true;
    $bookingData['park'] = htmlspecialchars($_GET['park'] ?? '', ENT_QUOTES, 'UTF-8');
    $bookingData['name'] = htmlspecialchars($_GET['name'] ?? '', ENT_QUOTES, 'UTF-8');
    $bookingData['phone'] = htmlspecialchars($_GET['phone'] ?? '', ENT_QUOTES, 'UTF-8');
    $bookingData['email'] = htmlspecialchars($_GET['email'] ?? '', ENT_QUOTES, 'UTF-8');
    $bookingData['persons'] = htmlspecialchars($_GET['persons'] ?? '', ENT_QUOTES, 'UTF-8');
    $bookingData['total'] = htmlspecialchars($_GET['total'] ?? '', ENT_QUOTES, 'UTF-8');
    $bookingData['date'] = htmlspecialchars($_GET['date'] ?? '', ENT_QUOTES, 'UTF-8');
}
?>
