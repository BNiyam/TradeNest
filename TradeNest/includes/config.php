<?php
session_start();

// Database Connection
$host = "sql202.infinityfree.com";
$user = "if0_41312072";
$pass = "v49q1KMcDgmlaSV";
$db   = "if0_41312072_tradenest_db"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Global User Data: This makes $userData available everywhere
$userData = null;
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $user_query = $conn->query("SELECT * FROM users WHERE id = $uid");
    if ($user_query && $user_query->num_rows > 0) {
        $userData = $user_query->fetch_assoc();
    }
}

// Utility function for clean prices
function formatPrice($price) {
    return "Rs. " . number_format($price);
}
?>