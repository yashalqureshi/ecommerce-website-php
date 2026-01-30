<?php
session_start();
include 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $zip = $_POST['zip'];

    // Calculate total from session cart
    $total = 0;
    if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $item){
            $total += $item['price'] * $item['qty'];
        }
    }

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO orders (name,email,phone,address,city,zip,total_amount) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssd",$name,$email,$phone,$address,$city,$zip,$total);

    if($stmt->execute()){
        unset($_SESSION['cart']); // Clear cart
        echo "<script>alert('Order Placed Successfully!'); window.location='index.php';</script>";
    } else {
        echo "Error: ".$stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
