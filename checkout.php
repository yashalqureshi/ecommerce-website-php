<?php 
 include 'db.php';
 session_start(); 
 if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
 
 if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// HANDLE QUANTITY CHANGES AND REMOVE
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

    // Increment / Decrement
    if(isset($_POST['action']) && isset($_SESSION['cart'][$id])){
        $action = $_POST['action'];

        // Ensure qty exists
        if(!isset($_SESSION['cart'][$id]['qty'])){
            $_SESSION['cart'][$id]['qty'] = 1;
        }

        if($action == 'inc'){
            $_SESSION['cart'][$id]['qty']++;
        } elseif($action == 'dec'){
            $_SESSION['cart'][$id]['qty']--;
            if($_SESSION['cart'][$id]['qty'] <= 0){
                unset($_SESSION['cart'][$id]);
            }
        }
    }

    // Remove Item
    if(isset($_POST['remove_item']) && isset($_SESSION['cart'][$id])){
        unset($_SESSION['cart'][$id]);
    }
}
?>
 
<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>PC CENTRE</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- bootstrap css -->
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <!-- style css -->
      <link rel="stylesheet" href="css/style.css">
      <!-- Responsive-->
      <link rel="stylesheet" href="css/responsive.css">
      <!-- fevicon -->
      <link rel="icon" href="images/fevicon.png" type="image/gif" />
      <!-- Scrollbar Custom CSS -->
      <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
      <!-- Tweaks for older IEs-->
      <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
   </head>
   <!-- body -->
   <body class="main-layout inner_posituong">
      <!-- loader  -->
      <!-- <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#" /></div>
      </div> -->
      <!-- end loader -->
      <!-- header -->
      <header>
         <!-- header inner -->
         <div class="header">
   <div class="container-fluid">
      <div class="row">
         <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col logo_section">
            <div class="full">
               <div class="center-desk">
                  <div class="logo">
                     <a href="index.php"><img src="images/logopc.png" alt="#" /></a>
                  </div>
               </div>
            </div>
         </div>

         <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
            <nav class="navigation navbar navbar-expand-md navbar-dark">
               <button class="navbar-toggler" type="button" data-toggle="collapse"
                  data-target="#navbarsExample04">
                  <span class="navbar-toggler-icon"></span>
               </button>

               <div class="collapse navbar-collapse" id="navbarsExample04">
                  <ul class="navbar-nav mr-auto">

                     <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" href="product.php">Products</a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" href="product-detail.php">Product detail</a>
                     </li>
                     <li class="nav-item active">
                        <a class="nav-link" href="contact.php">Contact Us</a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" href="about.php">About Us</a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" href="FAQS.php">FAQ</a>
                     </li>

                     <?php if(isset($_SESSION['user_email'])): ?>
                       
                        <li class="nav-item">
                           <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                     <?php else: ?>
                        <li class="nav-item d_none">
                           <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item d_none">
                           <a class="nav-link" href="Signup.php">Signup</a>
                        </li>
                         <li class="nav-item nav-search">
    <a class="nav-link search-toggle" href="#"><i class="fa fa-search"></i></a>
    <form action="search.php" method="GET" class="search-form">
        <input 
            type="text" 
            name="search" 
            class="search-input" 
            placeholder="Search products..."
        >
    </form>
</li>
                     <?php endif; ?> 
                  </ul>
               </div>
            </nav>
         </div>
      </div>
   </div>
</div>

      </header>

<div class="checkout-container">
    <h2 class="checkout-heading">🛒 Checkout</h2>
    <div class="checkout-main">

        <!-- Billing Form -->
        <div class="billing">
            <h3>Billing Details</h3>
            <form method="post" id="checkout-form">

                <div class="form-group">
                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
                </div>

                <div class="form-group">
                    <label for="address">Address:</label>
                    <input type="text" id="address" name="address" placeholder="Enter your address" required>
                </div>

                <div class="form-group">
                    <label for="city">City:</label>
                    <input type="text" id="city" name="city" placeholder="Enter your city" required>
                </div>

                <div class="form-group">
                    <label for="zip">ZIP Code:</label>
                    <input type="text" id="zip" name="zip" placeholder="Enter ZIP code" required>
                </div>

                <button type="submit" name="place_order" class="checkout-btn">Place Order</button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="order-summary">
            <h3>Your Order</h3>

            <?php
            if(!empty($_SESSION['cart'])){
                $total = 0;
                $order_items = [];
                echo '<div class="order-cards">';

                foreach($_SESSION['cart'] as $id => $item){
                    $qty = isset($item['qty']) ? $item['qty'] : 1;
                    $subtotal = $item['price'] * $qty;
                    $total += $subtotal;

                    $order_items[] = [
                        'name' => $item['name'],
                        'price' => $item['price'],
                        'qty' => $qty
                    ];

                    $image = isset($item['image']) ? $item['image'] : 'placeholder.png';

                    echo '
                    <div class="product-card">
                        <img src="images/'.$image.'" alt="'.$item['name'].'">
                        <div class="product-info">
                            <h4>'.$item['name'].'</h4>
                            <p>Price: Rs. '.$item['price'].'</p> <!-- only unit price -->

                            <div class="qty-remove-wrapper">
                                <!-- Decrement -->
                                <form method="post" class="inline-form">
                                    <input type="hidden" name="product_id" value="'.$id.'">
                                    <button type="submit" name="action" value="dec" class="qty-btn">−</button>
                                </form>

                                <span class="qty-count">'.$qty.'</span>

                                <!-- Increment -->
                                <form method="post" class="inline-form">
                                    <input type="hidden" name="product_id" value="'.$id.'">
                                    <button type="submit" name="action" value="inc" class="qty-btn">+</button>
                                </form>

                                <!-- Remove -->
                                <form method="post" class="inline-form">
                                    <input type="hidden" name="product_id" value="'.$id.'">
                                    <button type="submit" name="remove_item" class="remove-btn">Remove</button>
                                </form>
                            </div>

                        </div>
                    </div>
                    ';
                }

                echo '</div>';
                echo '<div class="grand-total">Grand Total: Rs. '.$total.'</div>';

                // Place Order Handling
                if(isset($_POST['place_order'])){
                    $name = mysqli_real_escape_string($conn,$_POST['name']);
                    $email = mysqli_real_escape_string($conn,$_POST['email']);
                    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
                    $address = mysqli_real_escape_string($conn,$_POST['address']);
                    $city = mysqli_real_escape_string($conn,$_POST['city']);
                    $zip = mysqli_real_escape_string($conn,$_POST['zip']);
                    $order_items_json = mysqli_real_escape_string($conn,json_encode($order_items));

                    $sql = "INSERT INTO orders (user_id, name, email, phone, address, order_items, city, zip, total_amount, order_date)
                            VALUES ('$user_id','$name','$email','$phone','$address','$order_items_json','$city','$zip','$total', NOW())";
                    mysqli_query($conn,$sql);

                    unset($_SESSION['cart']);
                    echo "<p style='color:green; text-align:center; margin-top:15px;'>✅ Order placed successfully!</p>";
                }

            } else {
                echo "<p>Your cart is empty.</p>";
            }
            ?>
        </div>

    </div>
</div>

<style>
   .nav-search .search-form {
    display: none;   
    position: absolute;  
    top: 130%;          
    right: 0;
    padding: 5px 10px;
    border-radius: 4px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    z-index: 999;
}

.nav-search.active .search-form {
    display: block;
}

.search-input {
    width: 200px;
    padding: 5px 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.checkout-container { max-width:1000px; margin:auto; padding:20px; font-family:Arial,sans-serif; }
.checkout-heading { text-align:center; color:#4843a3; margin-bottom:25px; font-size:36px; }
.checkout-main { display:flex; justify-content:space-between; gap:20px; flex-wrap:wrap; }
.billing { background:#6a5acd; padding:25px; border-radius:12px; flex:1; min-width:320px; box-shadow:0 8px 20px rgba(0,0,0,0.2); color:white; }
.form-group { margin-bottom:15px; }
label { display:block; color:white; margin-bottom:5px; font-weight:normal; }
input { width:100%; padding:10px; font-size:16px; border:none; border-radius:6px; color:white; background-color:rgba(255,255,255,0.1); }
input::placeholder { color:#ddd; }
.checkout-btn { width:100%; padding:12px; background-color:#48ca95; color:white; border:none; border-radius:6px; cursor:pointer; font-size:16px; transition:0.3s; margin-top:10px; }
.checkout-btn:hover { background-color:black; color:white; }

.order-summary { flex:1; min-width:300px; }
.order-cards { display:flex; flex-direction:column; gap:15px; }
.product-card { display:flex; align-items:center; background:#6a5acd; padding:15px; border-radius:10px; color:white; box-shadow:0 6px 15px rgba(0,0,0,0.15); gap:15px; }
.product-card img { width:60px; height:60px; object-fit:contain; border-radius:6px; background:white; padding:3px; }
.product-info h4 { margin:0 0 5px 0; color:white; font-size:18px; }
.product-info p { margin:2px 0; font-size:15px; color:white; }
.qty-remove-wrapper { display:flex; align-items:center; gap:8px; margin-top:10px; }
.inline-form { display:inline-block; margin:0; padding:0; }
.qty-btn, .remove-btn { background-color:#48ca95; color:white; padding:5px 12px; border-radius:5px; border:none; cursor:pointer; font-weight:bold; font-size:14px; display:inline-flex; align-items:center; justify-content:center; transition:0.3s; min-width:40px; min-height:32px; text-align:center; }
.qty-btn:hover, .remove-btn:hover { background-color:black; color:white; }
.qty-count { font-size:14px; color:white; font-weight:normal; min-width:20px; text-align:center; }
.grand-total { text-align:center; font-size:20px; font-weight:bold; margin-top:20px; color:#4843a3; }
</style>

<script>
   const searchToggle = document.querySelector('.search-toggle');
const navSearch = document.querySelector('.nav-search');

searchToggle.addEventListener('click', function(e) {
    e.preventDefault();
    navSearch.classList.toggle('active');  
});
   </script>


      <footer>
  <div class="footer">
    <div class="container">
      <div class="row">
        <!-- Logo -->
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
          <img class="logo1" src="images/logopc.png" alt="#" />
        </div>

        <!-- About Us -->
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
          <h3><a href="about.php" style="color: inherit; text-decoration: none;">About Us</a></h3>
          <ul class="about_us">
            <li>
              Computer Accessories<br>
              Gaming Accessories<br>
              Sound quality<br>
              Scanners<br>
              Printers
            </li>
          </ul>
        </div>

        <!-- Contact Us -->
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
          <h3><a href="contact.php" style="color: inherit; text-decoration: none;">Contact Us</a></h3>
          <ul class="conta">
            <li>
              021-345569<br>
              4231890005<br>
              03122000987<br>
            </li>
          </ul>
        </div>

        <!-- Quick Links -->
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
          <h3 style="text-align: center;">Quick Links</h3>
          <ul class="quick_links" style="list-style: none; padding: 0; text-align: center;">
            <li><a href="index.php" style="color: white; text-decoration: none; display: block; margin: 5px 0;">Home</a></li>
            <li><a href="product.php" style="color: white;  text-decoration: none; display: block; margin: 5px 0;">Products</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="copyright" style="display: flex; justify-content: center; align-items: center; padding: 10px 0;">
      <p style="margin: 0;">© 2026 All Rights Reserved. Design by <a href="https://html.design/">The Computer Centre</a></p>
    </div>
  </div>
</footer>
     <!-- end footer -->
     <!-- Javascript files-->
     <script src="js/jquery.min.js"></script>
     <script src="js/popper.min.js"></script>
     <script src="js/bootstrap.bundle.min.js"></script>
     <script src="js/jquery-3.0.0.min.js"></script>
     <!-- sidebar -->
     <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
     <script src="js/custom.js"></script>
  </body>
</html>