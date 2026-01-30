<?php
session_start();
include 'db.php'; 
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
   <title>PC CENTRE</title>
   <!-- Bootstrap CSS -->
   <link rel="stylesheet" href="css/bootstrap.min.css">
   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/responsive.css">
   <!-- Font Awesome 6 -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
   <style>
      /* Accordion arrow rotate */
      .btn-link i {
         float: right;
         transition: transform 0.3s ease;
      }
      .collapse.show + .card-header .btn-link i {
         transform: rotate(180deg);
      }

      /* Search form */
      .nav-search .search-form { display: none; position: absolute; top: 130%; right: 0; padding: 5px 10px; border-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); z-index: 999; }
      .nav-search.active .search-form { display: block; }
      .search-input { width: 200px; padding: 5px 10px; border: 1px solid #ccc; border-radius: 4px; }
   </style>
</head>
<body class="main-layout inner_posituong computer_page">

<!-- Header Start -->
<header>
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
                  <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                  <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
                  <li class="nav-item"><a class="nav-link" href="product-detail.php">Product detail</a></li>
                  <li class="nav-item active"><a class="nav-link" href="contact.php">Contact Us</a></li>
                  <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                  <li class="nav-item"><a class="nav-link" href="FAQS.php">FAQ</a></li>
                  <?php if(isset($_SESSION['user_email'])): ?>
                     <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                  <?php else: ?>
                     <li class="nav-item d_none"><a class="nav-link" href="login.php">Login</a></li>
                     <li class="nav-item d_none"><a class="nav-link" href="Signup.php">Signup</a></li>
                     <li class="nav-item nav-search">
                        <a class="nav-link search-toggle" href="#"><i class="fa fa-search"></i></a>
                        <form action="search.php" method="GET" class="search-form">
                           <input type="text" name="search" class="search-input" placeholder="Search products...">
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
<!-- Header End -->

<!-- FAQ Section -->
<div class="main12">
  <div class="container">
    <div class="row">
      <h2>Frequently Asked Questions</h2>
      <div class="col-12">
        <div class="accordion" id="accordionExample">
          <?php
          $query = "SELECT * FROM faqs WHERE status = 1 ORDER BY id ASC";
          $result = mysqli_query($conn, $query);
          $i = 1;
          while($row = mysqli_fetch_assoc($result)):
          ?>
          <div class="card">
            <div class="card-header" id="heading<?= $i ?>">
              <h2 class="mb-0">
                <button class="btn btn-link btn-block text-left <?= ($i != 1) ? 'collapsed' : '' ?>"
                        type="button"
                        data-toggle="collapse"
                        data-target="#collapse<?= $i ?>"
                        aria-expanded="<?= ($i == 1) ? 'true' : 'false' ?>"
                        aria-controls="collapse<?= $i ?>">
                  <?= htmlspecialchars($row['question']) ?>
                  <i class="fa fa-chevron-down"></i>
                </button>
              </h2>
            </div>
            <div id="collapse<?= $i ?>"
                 class="collapse <?= ($i == 1) ? 'show' : '' ?>"
                 aria-labelledby="heading<?= $i ?>"
                 data-parent="#accordionExample">
              <div class="card-body">
                <?= nl2br(htmlspecialchars($row['answer'])) ?>
              </div>
            </div>
          </div>
          <?php $i++; endwhile; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Footer Start -->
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
<!-- Footer End -->

<!-- JS -->
<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery-3.0.0.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
<script src="js/custom.js"></script>
<script>
  AOS.init();
  // Search toggle
  const searchToggle = document.querySelector('.search-toggle');
  const navSearch = document.querySelector('.nav-search');
  if(searchToggle){
    searchToggle.addEventListener('click', function(e) {
      e.preventDefault();
      navSearch.classList.toggle('active');  
    });
  }
</script>
</body>
</html>
