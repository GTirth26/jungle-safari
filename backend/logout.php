<?php
require_once __DIR__ . '/security_headers.php';
session_start();
session_unset();
session_destroy();
header("Location: ../frontend/login.html");
exit;
?>
