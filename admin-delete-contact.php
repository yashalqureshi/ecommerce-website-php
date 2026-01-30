<?php
session_start();
include 'db.php'; 

// Check if admin is logged in
if(!isset($_SESSION['admin_user'])){
    header("Location: admin-login.php");
    exit;
}

// Check if ID is provided
if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    // Delete query
    $sql = "DELETE FROM contact WHERE id = $id";
    if($conn->query($sql)){
        // Redirect back to contact messages page
        header("Location: admin-contact-messages.php?deleted=success");
        exit;
    } else {
        echo "Error deleting message: " . $conn->error;
    }
} else {
    header("Location: admin-contact-messages.php");
    exit;
}
?>
