<?php
session_start();
include 'db.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_user'])){
    header("Location: admin-login.php");
    exit;
}

// Validate user ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Invalid User ID");
}

$user_id = (int)$_GET['id'];

// Delete user from database
$conn->query("DELETE FROM users WHERE id = $user_id");

// Optional: Delete all orders of this user
$conn->query("DELETE FROM orders WHERE user_id = $user_id");

// Redirect back to users page
header("Location: admin-users.php");
exit;
?>
