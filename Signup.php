<?php
session_start();
include 'db.php'; 

$msg = "";

if(isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if($name == "" || $email == "" || $password == "") {
        $msg = "All fields are required!";
    } else {
        // Email duplicate check
        $check = "SELECT * FROM users WHERE email='$email'";
        $res = mysqli_query($conn, $check);

        if(mysqli_num_rows($res) > 0) {
            $msg = "Email already registered!";
        } else {
            // Password hashing
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert into users table
            $insert = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hash')";
            if(mysqli_query($conn, $insert)) {
                // Redirect to login page after signup
                header("Location: login.php?signup=success");
                exit();
            } else {
                $msg = "Something went wrong!";
            }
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
   <!-- end header inner -->
   <!-- end header -->

      <div class="contact">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="titlepage">
          <h2 style="text-align:center; color:white;">Signup Now</h2>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 offset-md-3">
        <?php if($msg != "") { ?>
          <p style="color:white; text-align:center;"><?php echo $msg; ?></p>
        <?php } ?>
        <form id="register" class="main_form" action="" method="post">
          <div class="row">

            <div class="col-md-12">
              <input class="contactus" placeholder="Name" type="text" name="name" required>
            </div>

            <div class="col-md-12">
              <input class="contactus" placeholder="Email" type="email" name="email" required>
            </div>

            <div class="col-md-12">
              <input class="contactus" placeholder="Password" type="password" name="password" required>
            </div>

            <div class="col-md-12">
              <button class="send_btn" type="submit" name="register">Signup</button>
            </div>

          </div>
        </form>
      </div>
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
.header {
  margin-bottom: 0 !important;
  padding-bottom: 0 !important;
}
.contact {
       padding-top: 1px !important;
  margin-top: 0 !important;    
  display: flex;
    flex-direction: column;
    min-height: 80vh;           
    padding: 20px;

}
.contact .container {
    display: flex;
    flex-direction: column;
    flex-grow: 1;              
    justify-content: center;   
}
.contact .row:last-child {
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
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

