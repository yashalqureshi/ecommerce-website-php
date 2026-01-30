<?php
session_start();
include('db.php');

// Initialize cart if not exists
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}
$cart = $_SESSION['cart'];

// ADD TO CART (from product page)
if(isset($_GET['id'])){
    $id = (int) $_GET['id'];

    $sql = "SELECT * FROM products WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    if($row = mysqli_fetch_assoc($result)){
        $product_name = $row['name'];
        $product_price = $row['price'];

        if(isset($_SESSION['cart'][$id])){
            $_SESSION['cart'][$id]['qty'] += 1;
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $product_name,
                'price' => $product_price,
                'qty' => 1
            ];
        }
    }

    header("Location: cart.php");
    exit;
}

// INCREMENT
if(isset($_GET['inc'])){
    $id = (int) $_GET['inc'];
    if(isset($cart[$id])){
        $cart[$id]['qty'] += 1;
    }
    $_SESSION['cart'] = $cart;
    header("Location: cart.php");
    exit;
}

// DECREMENT
if(isset($_GET['dec'])){
    $id = (int) $_GET['dec'];
    if(isset($cart[$id])){
        $cart[$id]['qty'] -= 1;
        if($cart[$id]['qty'] <= 0){
            unset($cart[$id]);
        }
    }
    $_SESSION['cart'] = $cart;
    header("Location: cart.php");
    exit;
}

// REMOVE
if(isset($_GET['remove'])){
    $id = (int) $_GET['remove'];
    unset($cart[$id]);
    $_SESSION['cart'] = $cart;
    header("Location: cart.php");
    exit;
}

// FETCH PRODUCTS
$products = [];
if(!empty($cart)){
    $ids_array = array_map('intval', array_keys($cart));
    $ids = implode(',', $ids_array);
    if(!empty($ids)){
        $sql = "SELECT * FROM products WHERE id IN ($ids)";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)){
            $products[$row['id']] = $row;
        }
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
            <nav class="navigation navbar navbar-expand-md navbar-dark ">
               <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample04"
                  aria-controls="navbarsExample04" aria-expanded="false" aria-label="Toggle navigation">
                  <span class="navbar-toggler-icon"></span>
               </button>
               <div class="collapse navbar-collapse" id="navbarsExample04">
                  <ul class="navbar-nav mr-auto">
                     <li class="nav-item ">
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

h2 {
    text-align: center;
    color: #4843a3;
    font-size: 36px;
    margin-top: 10px;
    margin-bottom: 40px;
}

.container {
    max-width: 1100px;
    margin: 0 auto;
}

.cart-row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center; 

    }

.card {
    background: #6a5acd; 
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    flex: 1 1 300px; 
    max-width: 320px; 
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 15px;
    color: white;
}

.card img {
    width: 100%;
    height: 200px;
    object-fit: contain;
    border-radius: 10px;
    background: #fff;
}

.card h5 {
    margin: 15px 0 10px 0;
    text-align: center;
    color: white; 
}

.card p {
    margin: 5px 0;
    text-align: center;
}

.qty-btns {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 10px;
}

.qty-btns a {
    padding: 5px 12px;
    margin: 0 5px;
    background: #48ca95;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: 500;
    transition: 0.3s;
}

.qty-btns a:hover {
    background: black;
    color: white;
}

.remove-btn, .checkout-btn {
    padding: 10px 20px;
    background: #48ca95;
    color: white;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    cursor: pointer;
    transition: 0.3s;
    font-weight: 500;
    display: inline-block; 
    text-align: center;
    margin: 10px auto 0 auto; 
}

.remove-btn:hover, .checkout-btn:hover {
    background: black;
    color: white;
}

.grand-total {
    text-align: center; 
    margin-top: 30px;
    margin-bottom:30px ;
    font-size: 22px;
    font-weight: bold;
    color: #333;
}

p.empty-cart {
    text-align: center;
    font-size: 20px;
    color: #ff4d4d;
    margin-top: 60px;
    margin-bottom:210px;
}

@media(max-width:768px){
    .card { 
        flex: 1 1 100%;
        max-width: 100%;
    }
}
</style>
<script>
const searchToggle = document.querySelector('.search-toggle');
const navSearch = document.querySelector('.nav-search');

searchToggle.addEventListener('click', function(e) {
    e.preventDefault();
    navSearch.classList.toggle('active');  
});
   
    </script>

<div class="container">
    <h2>🛒 My Cart</h2>

    <?php if(empty($cart) || empty($products)): ?>
        <p class="empty-cart">Your cart is empty.</p>
    <?php else: ?>
        <div class="cart-row">
            <?php 
            $grandTotal = 0;
            foreach($products as $row):
                $id = $row['id'];
                $qty = isset($cart[$id]['qty']) ? $cart[$id]['qty'] : 1;
                $price = (float) str_replace(',', '', $row['price']);
                $subtotal = $price * $qty;
                $grandTotal += $subtotal;
            ?>
                <div class="card">
                    <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    <h5><?php echo $row['name']; ?></h5>
                    <p>Price: Rs. <?php echo $row['price']; ?></p>

                    <div class="qty-btns mb-2">
                        <a href="cart.php?dec=<?php echo $id; ?>">−</a>
                        <strong><?php echo $qty; ?></strong>
                        <a href="cart.php?inc=<?php echo $id; ?>">+</a>
                    </div>

                    <p><strong>Subtotal: Rs. <?php echo $subtotal; ?></strong></p>

                    <a href="cart.php?remove=<?php echo $id; ?>" class="remove-btn">Remove</a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="grand-total">
            Grand Total: Rs. <?php echo $grandTotal; ?><br>
            <a href="checkout.php" class="checkout-btn">Place Your Order</a>
        </div>
    <?php endif; ?>
</div>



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
