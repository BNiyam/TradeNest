<?php
include_once("includes/config.php");
include_once("includes/header.php");

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Login required']);
    exit;
}

$uid = $_SESSION['user_id'];
$iid = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($iid <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Item']);
    exit;
}

$check = $conn->query("SELECT id FROM saved_items WHERE user_id = $uid AND item_id = $iid");

if($check->num_rows > 0) {
    $conn->query("DELETE FROM saved_items WHERE user_id = $uid AND item_id = $iid");
    echo json_encode(['status' => 'removed']);
} else {
    $conn->query("INSERT INTO saved_items (user_id, item_id) VALUES ($uid, $iid)");
    echo json_encode(['status' => 'saved']);
}