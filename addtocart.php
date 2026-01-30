<?php
session_start(); 
include('db.php'); 

// Check if product id is passed
if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // Get product details from DB
    $sql = "SELECT * FROM products WHERE id = $product_id LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);

        // Initialize cart if not exists
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Check if product is already in cart
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += 1; // Increase quantity
        } else {
            // Add new product to cart
            $_SESSION['cart'][$product_id] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            ];
        }

        // Redirect back to product page
        header('Location: cart.php');
        exit();
    } else {
        echo "Product not found!";
    }
} else {
    echo "No product selected!";
}
?>
