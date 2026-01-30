<?php
session_start();
include 'db.php';        
include 'admin-header.php';

if(!isset($_SESSION['admin_user'])){
    header("Location: admin-login.php");
    exit;
}
$adminName = $_SESSION['admin_user']; // session variable for admin name

// Fetch dynamic values
// 1. Products count
$product_result = $conn->query("SELECT COUNT(*) as total_products FROM products");
$product_count = $product_result->fetch_assoc()['total_products'];

// 2. Orders count
$order_result = $conn->query("SELECT COUNT(*) as total_orders FROM orders");
$order_count = $order_result->fetch_assoc()['total_orders'];

// 3. Users count
$user_result = $conn->query("SELECT COUNT(*) as total_users FROM users");
$user_count = $user_result->fetch_assoc()['total_users'];

// 4. Revenue sum
$revenue_result = $conn->query("SELECT SUM(total_amount) as total_revenue FROM orders");
$revenue = $revenue_result->fetch_assoc()['total_revenue'];
$revenue = $revenue ? $revenue : 0; 


// 5. Contact Messages count
$contact_result = $conn->query("SELECT COUNT(*) as total_messages FROM contact");
$contact_count = $contact_result->fetch_assoc()['total_messages'];

?>

<div style="min-height:80vh; background:#f5f5f5; padding:40px;">

    <!-- Welcome -->
    <h2 style="color:#4843a3; text-align:center; margin-bottom:35px; font-weight:700;">
        Welcome Admin
    </h2>

    <!-- Summary Cards -->
    <div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:center; margin-bottom:40px;">

        <!-- Products -->
        <div style="flex:1 1 200px; max-width:220px; background:#fff; padding:25px;
            text-align:center; box-shadow:0 8px 25px rgba(0,0,0,0.1);">
            <h3 style="color:#000;">Products</h3>
            <p style="font-size:24px; font-weight:600; color:#4843a3;">
                <?= $product_count ?>
            </p>
        </div>

        <!-- Orders -->
        <div style="flex:1 1 200px; max-width:220px; background:#fff; padding:25px;
            text-align:center; box-shadow:0 8px 25px rgba(0,0,0,0.1);">
            <h3 style="color:#000;">Orders</h3>
            <p style="font-size:24px; font-weight:600; color:#4843a3;">
                <?= $order_count ?>
            </p>
        </div>

        <!-- Users -->
        <div style="flex:1 1 200px; max-width:220px; background:#fff; padding:25px;
            text-align:center; box-shadow:0 8px 25px rgba(0,0,0,0.1);">
            <h3 style="color:#000;">Users</h3>
            <p style="font-size:24px; font-weight:600; color:#4843a3;">
                <?= $user_count ?>
            </p>
        </div>

        <!-- Revenue -->
        <div style="flex:1 1 200px; max-width:220px; background:#fff; padding:25px;
            text-align:center; box-shadow:0 8px 25px rgba(0,0,0,0.1);">
            <h3 style="color:#000;">Revenue</h3>
            <p style="font-size:24px; font-weight:600; color:#4843a3;">
                Rs <?= number_format($revenue, 2) ?>
            </p>
        </div>


         <!-- Contact Messages -->
<div style="flex:1 1 200px; max-width:220px; background:#fff; padding:25px;
    text-align:center; box-shadow:0 8px 25px rgba(0,0,0,0.1);">
    <h3 style="color:#000;">Contact Messages</h3>
    <p style="font-size:24px; font-weight:600; color:#4843a3;">
        <?= $contact_count ?>
    </p>
</div>

    </div>

    <!-- Quick Action Buttons -->
    <div style="display:flex; flex-wrap:wrap; gap:15px; justify-content:center;">

        <a href="admin-products.php"
           style="background:#4843a3; color:#fff; padding:12px 22px;
           text-decoration:none; font-weight:500; transition:0.3s;"
           onmouseover="this.style.background='#000'"
           onmouseout="this.style.background='#4843a3'">
           View Products
        </a>

        <a href="admin-add-edit-product.php"
           style="background:#4843a3; color:#fff; padding:12px 22px;
           text-decoration:none; font-weight:500; transition:0.3s;"
           onmouseover="this.style.background='#000'"
           onmouseout="this.style.background='#4843a3'">
           Add / Edit Product
        </a>

        <a href="admin-orders.php"
           style="background:#4843a3; color:#fff; padding:12px 22px;
           text-decoration:none; font-weight:500; transition:0.3s;"
           onmouseover="this.style.background='#000'"
           onmouseout="this.style.background='#4843a3'">
           View Orders
        </a>

        <a href="admin-users.php"
           style="background:#4843a3; color:#fff; padding:12px 22px;
           text-decoration:none; font-weight:500; transition:0.3s;"
           onmouseover="this.style.background='#000'"
           onmouseout="this.style.background='#4843a3'">
           View Users
        </a>

        <a href="admin-contact-messages.php"
   style="background:#4843a3; color:#fff; padding:12px 22px;
   text-decoration:none; font-weight:500; transition:0.3s;"
   onmouseover="this.style.background='#000'"
   onmouseout="this.style.background='#4843a3'">
   View Contact Messages
</a>
    </div>

</div>





<?php include 'admin-footer.php'; ?>
