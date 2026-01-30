<?php

session_start();
include("db.php");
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
<div class="container my-4">
    <h2 class="text-center mb-4">Search Results</h2>

    <?php
    $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

    if(empty($search)){
        echo "<h4 class='text-center'>Please type something to search.</h4>";
    } else {
        
        $sql = "SELECT * FROM products 
        WHERE 
        name LIKE '$search %'
        OR name LIKE '% $search'
        OR name = '$search'";

$result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) == 0){
            echo "<h4 class='text-center'>No products found</h4>";
        } else {
            echo '<div class="container-fluid bg-transparent my-4 p-3"><div class="row g-4">';
            while($product = mysqli_fetch_assoc($result)){
                ?>
                <div class="col-12 col-sm-6 col-md-6 col-lg-3"> 
                    <div class="card h-100 shadow-sm1"> 
                        <a href="product-detail.php?id=<?= $product['id'] ?>">
                            <img src="images/<?= $product['image'] ?>" class="card-img-top" alt="<?= $product['name'] ?>" />
                        </a>

                        <div class="label-top shadow-sm1">
                            <a class="text-white" href="#"><?= $product['brand'] ?></a>
                        </div>

                        <div class="card-body">
                            <div class="clearfix mb-3">
                                <span class="float-start badge rounded-pill bg-success">Rs. <?= $product['price'] ?></span>
                            </div>

                            <h5 class="card-title">
                                <a href="product-detail.php?id=<?= $product['id'] ?>"><?= $product['name'] ?></a>
                            </h5>

                            <div class="d-grid gap-2 my-3">
                                <a href="addtocart.php?id=<?= $product['id'] ?>" class="btn btn-warning bold-btn">Add to Cart</a>
                            </div>

                        </div>
                    </div>
                </div>
                <?php
            }
            echo '</div></div>';
        }
    }
    ?>
</div>

<style>
.row.g-4 {
    row-gap: 30px;   
}

/* -------- CARD -------- */
.card {
    position: relative;
    display: flex;
    flex-direction: column;
    background-color: #fff;
    border: 1px solid rgba(0, 0, 0, .125);
    border-radius: .25rem;
    transition: 0.3s ease;

}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 22px rgba(0,0,0,0.2);
}

/* -------- IMAGE -------- */
.card-img-top {
    height: 120px;
    object-fit: contain;
    display: block;
    margin: 10px auto 10px auto;  
    margin-top: 35px;
}

/* -------- CARD BODY -------- */
.card-body {
    padding: 0.75rem;
}

/* -------- PRICE BADGE (Rs) -------- */
.badge {
    background-color: #4843a3 !important;
    color: #fff !important;
    font-size: 0.8rem;
    padding: 4px 8px;
    border-radius: 10px;

    /* LEFT SIDE ONLY */
    float: left;
}

/* -------- BRAND LABEL -------- */
.label-top {
    position: absolute;
    top: 3px;
    left: 3px;
    background-color: #4843a3;
    padding: 4px 4px;
    border-radius: 3px;
    font-size: 0.75rem;
    
}

.label-top a {
    color: #fff;
    text-decoration: none;
}

/* -------- ADD TO CART BUTTON -------- */
.btn-warning {
    background-color: #4843a3;
    color: #fff;
    border: none;
    box-shadow: 0 4px 10px rgba(72,67,163,0.4);
}

.btn-warning:hover {
    background-color: black;
    color: #fff;
}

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


   </style>

<script>
   const searchToggle = document.querySelector('.search-toggle');
const navSearch = document.querySelector('.nav-search');

searchToggle.addEventListener('click', function(e) {
    e.preventDefault();
    navSearch.classList.toggle('active');  // show/hide search bar
});
   </script>

      </header>
      
   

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

    <!-- Centered copyright using flex -->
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

