<?php 
session_start();
include 'db.php'; 

$message_sent = "";

if($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    if(!empty($name) && !empty($email) && !empty($phone) && !empty($msg)) {
        $query = "INSERT INTO contact (name, email, phone, message) VALUES ('$name','$email','$phone','$msg')";
        $result = mysqli_query($conn, $query);
        if($result) {
            $message_sent = "Your message has been sent successfully!";
        } else {
            $message_sent = "Error sending message. Please try again.";
        }
    } else {
        $message_sent = "Please fill all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>PC CENTRE</title>
   <link rel="stylesheet" href="css/bootstrap.min.css">
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/responsive.css">
   <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
   <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
</head>

<body class="main-layout inner_posituong contact_page" style="margin:0; padding:0;">

<!-- Header -->
<header style="margin-bottom:0; padding-bottom:0;">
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
            <nav class="navigation navbar navbar-expand-md navbar-dark" style="margin-bottom:0;">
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
                     <?php endif; ?>
                  </ul>
               </div>
            </nav>
         </div>
      </div>
   </div>
</div>
</header>
<!-- End Header -->

<!-- Contact Section -->


<div class="contact" style="padding-top:0; margin-top:0;">
  <div class="container">
     <div class="row">
        <div class="col-md-12">
           <div class="titlepage">
              <h2>Contact Now</h2>
           </div>
        </div>
     </div>

     <!-- Message -->
     <?php if($message_sent != ""): ?>
        <p style="text-align:center; color:white; font-size:22px; font-weight:500; margin:15px 0; padding:0;">
            <?php echo $message_sent; ?>
        </p>
     <?php endif; ?>

     <div class="row">
        <div class="col-md-10 offset-md-1">
           <form id="request" class="main_form" method="POST">
              <div class="row">
                 <div class="col-md-12">
                    <input class="contactus" placeholder="Name" type="text" name="name">
                 </div>
                 <div class="col-md-12">
                    <input class="contactus" placeholder="Email" type="email" name="email">
                 </div>
                 <div class="col-md-12">
                    <input class="contactus" placeholder="Phone Number" type="text" name="phone">
                 </div>
                 <div class="col-md-12">
                    <textarea class="textarea" placeholder="Message" name="message"></textarea>
                 </div>
                 <div class="col-md-12">
                    <button type="submit" class="send_btn">Send</button>
                 </div>
              </div>
           </form>
        </div>
     </div>
  </div>
</div>

<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14477.734512442457!2d67.05003770781249!3d24.8831864!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33eebda6d8f15%3A0x6cce4163c5951089!2sComputer%20Central!5e0!3m2!1sen!2s!4v1666012978536!5m2!1sen!2s" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>

<!-- Footer -->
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

<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery-3.0.0.min.js"></script>
<script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
<script src="js/custom.js"></script>
</body>
</html>
