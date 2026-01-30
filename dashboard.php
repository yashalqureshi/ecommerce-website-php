<?php
session_start();
include 'db.php';

//  Redirect if not logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user_email'];
$user_name  = $_SESSION['user_name'];

// user_id from users table
$userQuery = "SELECT id FROM users WHERE email='$user_email'";
$userRes = mysqli_query($conn, $userQuery);
$userRow = mysqli_fetch_assoc($userRes);
$user_id = $userRow['id'];

//  Fetch orders (NO created_at)
$orderQuery = "SELECT * FROM orders WHERE user_id='$user_id'";
$orderResult = mysqli_query($conn, $orderQuery);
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
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css"
      media="screen">
   <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
</head>
<!-- body -->

<body class="main-layout inner_posituong contact_page">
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
/* ===== DASHBOARD CONTAINER ===== */
.dashboard-wrapper{
    max-width: 1100px;
    margin: 60px auto;
    padding: 20px;
    animation: fadeIn 1s ease;
}

/* ===== WELCOME CARD ===== */
.welcome-card{
    background:#6a5acd;
    color:#fff;
    padding:40px;
    border-radius:12px;
    margin-bottom:30px;
    text-align:center;
}

.welcome-card h2{
    font-size:32px;
    margin-bottom:10px;
}

.welcome-card span{
    color:#48ca95;
    font-weight:bold;
    animation: glow 2s infinite alternate;
}

.welcome-card p{
    opacity:0.9;
}

/* ===== ORDERS CARD ===== */
.orders-card{
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.orders-card h3{
    margin-bottom:20px;
    color:#4843a3;
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#6a5acd;
    color:white;
    padding:12px;
    text-align:left;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#f7f7ff;
}

/* ===== STATUS BADGE ===== */
.badge{
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    color:#fff;
}

.pending{
    background: linear-gradient(135deg, rgb(106, 90, 205), #5f9cff);
    color: #fff;
}
.completed{ background:#48ca95; }
.cancelled{ background:#dc3545; }

/* ===== VIEW BUTTON ===== */
.view-btn{
    padding:6px 14px;
    background:#48ca95;
    color:white;
    text-decoration:none;
    border-radius:4px;
    font-size:14px;
}

.view-btn:hover{
    background:black;
}

/* ===== LOGOUT BUTTON ===== */
.logout-wrap{
    text-align:center;
    margin-top:30px;
}

.logout-btn{
    padding:12px 35px;
    background:#48ca95;
    color:white;
    text-decoration:none;
    border-radius:6px;
    transition:0.3s;
}

.logout-btn:hover{
    background:black;
}

/* ===== EMPTY STATE ===== */
.empty{
    text-align:center;
    padding:30px;
    color:#777;
}

/* ===== ANIMATIONS ===== */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

@keyframes glow{
    from{text-shadow:0 0 5px #48ca95;}
    to{text-shadow:0 0 15px #48ca95;}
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
   
</head>

<body>

<div class="dashboard-wrapper">

    <!-- Welcome -->
    <div class="welcome-card">
        <h2>Welcome, <span><?php echo htmlspecialchars($user_name); ?></span></h2>
        <p><?php echo htmlspecialchars($user_email); ?></p>
    </div>

    <!-- Orders -->
    <div class="orders-card">
        <h3>Your Orders</h3>

        <?php if(mysqli_num_rows($orderResult) > 0): ?>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Total</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while($order = mysqli_fetch_assoc($orderResult)): ?>
            <tr>
                <td>#<?php echo $order['id']; ?></td>
                <td>Rs. <?php echo $order['total_amount']; ?></td>
                <td><?php echo date("d M Y", strtotime($order['order_date'])); ?></td>
                <td>
                    <?php $status = strtolower($order['status'] ?? 'pending'); ?>
                      <span class="badge <?php echo $status; ?>">
                          <?php echo ucfirst($status); ?>
                       </span>
                </td>
                <td>
                    <a href="order_view.php?id=<?php echo $order['id']; ?>" class="view-btn">View</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <?php else: ?>
            <div class="empty">
                😔 No orders found yet.
            </div>
        <?php endif; ?>
    </div>

    <!-- Logout -->
    <div class="logout-wrap">
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

</div>





<!--  footer -->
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
      </body>
</html>



