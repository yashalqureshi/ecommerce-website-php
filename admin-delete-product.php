<?php
session_start();
include 'db.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_user'])){
    header("Location: admin-login.php");
    exit;
}

// Validate ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Invalid Product ID");
}

$product_id = (int)$_GET['id'];

// First, get product image name
$result = $conn->query("SELECT image FROM products WHERE id = $product_id");
if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $image_path = "images/" . $row['image'];

    // Delete image file if exists
    if(file_exists($image_path) && !empty($row['image'])){
        unlink($image_path);
    }
}

// Delete product from database
$conn->query("DELETE FROM products WHERE id = $product_id");

// Redirect back to products page
header("Location: admin-products.php");
exit;
?>
