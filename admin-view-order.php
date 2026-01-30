<?php
session_start();
include 'db.php';        
include 'admin-header.php';

// Check admin session
if(!isset($_SESSION['admin_user'])){
    header("Location: admin-login.php");
    exit;
}

// Check ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    echo "<div style='padding:40px; text-align:center; color:red; font-weight:600;'>Invalid Order ID!</div>";
    exit;
}

$order_id = (int)$_GET['id'];

// Fetch order
$sql = "SELECT * FROM orders WHERE id = $order_id";
$result = $conn->query($sql);

if($result->num_rows == 0){
    echo "<div style='padding:40px; text-align:center; color:red; font-weight:600;'>Order not found!</div>";
    exit;
}

$order = $result->fetch_assoc();
?>

<div style="min-height:80vh; background:#f0f2f5; padding:60px; display:flex; justify-content:center; align-items:flex-start;">

    <div style="
        max-width:400px;
        width:100%;
        background:#fff;
        padding:45px 35px;
        box-shadow:0 18px 45px rgba(0,0,0,0.15);
        border-radius:15px;
        text-align:center;
        font-family: 'Arial', sans-serif;
        color:#000;
        line-height:2;
        transition:0.3s;
    " onmouseover="this.style.boxShadow='0 22px 55px rgba(0,0,0,0.2)'" onmouseout="this.style.boxShadow='0 18px 45px rgba(0,0,0,0.15)'">

        <h2 style="color:#4843a3; margin-bottom:35px; font-size:28px; font-weight:700;">
            Order #<?= $order['id'] ?>
        </h2>

        <div style="font-size:16px;">
            <p><strong>Name:</strong> <?= htmlspecialchars($order['name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
            <p><strong>City:</strong> <?= htmlspecialchars($order['city']) ?></p>
            <p><strong>Total Amount:</strong> <span style="font-weight:600;">Rs <?= number_format($order['total_amount'],2) ?></span></p>
            <p><strong>Status:</strong> 
                <span style="
                    padding:6px 18px;
                    color:#fff;
                    background:<?= $order['status'] == 'Completed' ? 'green' : '#777' ?>;
                    border-radius:8px;
                    font-size:13px;
                    font-weight:600;
                    text-transform:uppercase;
                    letter-spacing:0.5px;">
                    <?= htmlspecialchars($order['status']) ?>
                </span>
            </p>
            <p><strong>Order Date:</strong> <?= date("d-m-Y", strtotime($order['order_date'])) ?></p>
        </div>

        <!-- Back Button -->
        <div style="margin-top:45px;">
            <a href="admin-orders.php" 
               style="
               padding:8px 18px;
               background:#4843a3;
               color:#fff;
               text-decoration:none;
               border-radius:6px;
               font-weight:600;
               display:inline-block;
               transition:0.3s;
               box-shadow:0 5px 15px rgba(0,0,0,0.1);"
               onmouseover="this.style.background='#000'; this.style.boxShadow='0 6px 18px rgba(0,0,0,0.15)';"
               onmouseout="this.style.background='#4843a3'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.1)';">
               Back to Orders
            </a>
        </div>

    </div>

</div>

<?php include 'admin-footer.php'; ?>
