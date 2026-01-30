<?php
session_start();
include('db.php');
$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);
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
      
      <!-- end header -->



      <!-- products -->

<br>

<div class="container-fluid bg-transparent my-4 p-3">
    <div class="row g-4"> 
        <?php while($product = $result->fetch_assoc()): ?>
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
        <?php endwhile; ?>
    </div>
</div>

        <style>
   @import url('https://fonts.googleapis.com/css2?family=Fira+Sans+Extra+Condensed:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Heebo:wght@100;200;300;400;500;600;700;800;900&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
@import url("https://use.fontawesome.com/releases/v5.13.0/css/all.css");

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


:root {
    --font1: 'Heebo', sans-serif;
    --font2: 'Fira Sans Extra Condensed', sans-serif;
    --font3: 'Roboto', sans-serif;

    --btnbg: #4843a3;
    --btnfontcolor: white;
    --btnfontcolorhover: rgb(255, 255, 255);
    --btnbghover: #4843a3;
    --btnactivefs: rgb(241, 195, 46);

    --label-index: #960796;
    --danger-index: #5bc257;
/* PAGINATE */
    --link-color: #000;
    --link-color-hover: #fff;
    --bg-content-color: #ffcc00;

}


.card {
    background: #fff;
    box-shadow: 0 6px 10px rgba(0, 0, 0, .08), 0 0 6px rgba(0, 0, 0, .05);
    transition: .3s transform cubic-bezier(.155, 1.105, .295, 1.12), .3s box-shadow, .3s -webkit-transform cubic-bezier(.155, 1.105, .295, 1.12);
    border: 0;
    border-radius: 1rem;
}

.card-img,
.card-img-top {
    border-top-left-radius: calc(1rem - 1px);
    border-top-right-radius: calc(1rem - 1px);
}

.card h5 {
    overflow: hidden;
    height: 55px;
    font-weight: 300;
    font-size: 1rem;
}

.card h5 a {
  color: black;
  text-decoration: none;
} 

.card-img-top {
    width: 100%;
    min-height: 250px;
    max-height: 250px;
    object-fit: contain;
    padding: 30px;
}

.card h2 {
    font-size: 1rem;
}

.card:hover {
    transform: scale(1.02);
    box-shadow: 0 10px 20px rgba(0, 0, 0, .12), 0 4px 8px rgba(0, 0, 0, .06);
}

/* Centered text */
.label-top {
    position: absolute;
    background-color: var(--label-index);
    color: #fff;
    top: 8px;
    right: 8px;
    padding: 5px 10px 5px 10px;
    font-size: .7rem;
    font-weight: 600;
    border-radius: 3px;
    text-transform: uppercase;
}

.top-right {
    position: absolute;
    top: 24px;
    left: 24px;

    width: 90px;
    height: 90px;
    border-radius: 50%;
    font-size: 1rem;
    font-weight: 900;
    background: #8bc34a;
    line-height: 90px;
    text-align: center;
    color: white;
}

.top-right span {
    display: inline-block;
    vertical-align: middle;
}

.aff-link {
    font-weight: 500;
}

.over-bg {
    background: rgba(53, 53, 53, 0.85);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
    backdrop-filter: blur(0.0px);
    -webkit-backdrop-filter: blur(0.0px);
    border-radius: 10px;
}

.bold-btn {
    font-size: 1rem;
    font-weight: 500;
    text-transform: uppercase;
    padding: 5px 50px 5px 50px;
}
.box .btn {
    font-size: 1.5rem;
}

@media (max-width: 1025px) {
    .btn {
        padding: 5px 40px 5px 40px;
    }
}
@media (max-width: 250px) {
    .btn {
        padding: 5px 30px 5px 30px;
    }
}

/* START BUTTON */
.btn-warning {
    background: var(--btnbg);
    color: var(--btnfontcolor);
    fill: #ffffff;
    border: none;
    text-decoration: none;
    outline: 0;
    border-radius: 100px;
}
.btn-warning:hover {
    background: var(--btnbghover);
    color: var(--btnfontcolorhover);
}
.btn-check:focus + .btn-warning, .btn-warning:focus {
    background: var(--btnbghover);
    color: var(--btnfontcolorhover);
}
.btn-warning:active:focus {
    box-shadow: 0 0 0 0.25rem var(--btnactivefs);
}
.btn-warning:active {
    background: var(--btnbghover);
    color: var(--btnfontcolorhover);
}

/* END BUTTON */

.bg-success {
    font-size: 1rem;
    background-color: var(--btnbg)!important;
    color: var(--btnfontcolor)!important;
}
.bg-danger {
    font-size: 1rem;
}

.price-hp {
    font-size: 1rem;
    font-weight: 600;
    color: darkgray;
}
.amz-hp {
    font-size: .7rem;
    font-weight: 600;
    color: darkgray;
}

.fa-question-circle:before {
    color: darkgray;
}

.fa-heart:before {
    color:crimson;
}

.fa-chevron-circle-right:before {
    color: darkgray;
}

/* ===========================
   NEW: Vertical spacing between rows
   =========================== */
.row .col-12.col-sm-6.col-md-6.col-lg-3 {
    margin-bottom: 30px;
}

.row {
    row-gap: 0; 
    column-gap: 0; 
}
</style>

</style>
<script>
const searchToggle = document.querySelector('.search-toggle');
const navSearch = document.querySelector('.nav-search');

searchToggle.addEventListener('click', function(e) {
    e.preventDefault();
    navSearch.classList.toggle('active');  
});
</script>
<!-- end products -->
 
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

