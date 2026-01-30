<?php session_start();
include 'db.php';

$message_sent = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $phone = mysqli_real_escape_string($conn, $_POST['phone']);
  $msg = mysqli_real_escape_string($conn, $_POST['message']);

  if (!empty($name) && !empty($email) && !empty($phone) && !empty($msg)) {
    $query = "INSERT INTO contact (name, email, phone, message) VALUES ('$name','$email','$phone','$msg')";
    $result = mysqli_query($conn, $query);
    if ($result) {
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
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Tweaks for older IEs-->
  <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css"
    media="screen">
  <link rel="stylesheet" href="https://demodigital-html.com/la-design-expert/Madison/slick/slick.css">
  <link rel="stylesheet" href="https://demodigital-html.com/la-design-expert/Madison/css/slick-theme.css">

  <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
</head>
<!-- body -->


<style>
  .nav-search .search-form {
    display: none;
    position: absolute;
    top: 130%;
    right: 0;
    padding: 5px 10px;
    border-radius: 4px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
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

  .outer-wrapper {
    width: 100%;

  }

  .s-wrap {
    width: 100%;
    margin-bottom: 50px;
    padding-bottom: 55%;
    position: relative;
    background-color: #efefe8;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    overflow: hidden;
  }

  .s-wrap>input {
    display: none;
  }

  .s-wrap .s-content {
    margin: 0;
    padding: 0;
    position: absolute;
    top: 0;
    left: 0;
    width: 500%;
    height: 100%;
    font-size: 0;
    list-style: none;
    transition: transform 1s;
  }

  .s-wrap .s-item {
    display: inline-block;
    width: 20%;
    height: 100%;
    background-repeat: no-repeat;
    background-size: cover;
  }

  .s-wrap .s-item-1 {
    background-image: url("images/ccc.jpg");
  }

  .s-wrap .s-item-2 {
    background-image: url("images/pct.jpg");
  }

  .s-wrap .s-item-3 {
    background-image: url("images/ttt.jpg");
  }

  .s-wrap .s-item-4 {
    background-image: url("images/pct.jpg");
  }

  .s-wrap .s-item-5 {
    background-image: url("images/pct.jpg");
  }

  .s-type-1 .s-control {
    position: absolute;
    bottom: 18px;
    left: 50%;
    text-align: center;
    transform: translateX(-50%);
    transition-timing-function: ease-out;
  }

  .s-type-1 .s-control>label[class^=s-c-] {
    display: inline-block;
    width: 12px;
    height: 12px;
    margin-right: 10px;
    border-radius: 50%;
    border: 1px solid #999;
    background-color: #efefe8;
    cursor: pointer;
  }

  .s-type-1 .s-nav label {
    display: none;
    position: absolute;
    top: 50%;
    padding: 5px 10px;
    transform: translateY(-50%);
    cursor: pointer;
  }

  .s-type-1 .s-nav label::before,
  .s-type-1 .s-nav label::after {
    content: "";
    display: block;
    width: 8px;
    height: 24px;
    background-color: #fff;
  }

  .s-type-1 .s-nav label::before {
    margin-bottom: -12px;
  }

  .s-type-1 .s-nav label.left {
    left: 20px;
  }

  .s-type-1 .s-nav label.left::before {
    transform: rotate(45deg);
  }

  .s-type-1 .s-nav label.left::after {
    transform: rotate(-45deg);
  }

  .s-type-1 .s-nav label.right {
    right: 20px;
  }

  .s-type-1 .s-nav label.right::before {
    transform: rotate(-45deg);
  }

  .s-type-1 .s-nav label.right::after {
    transform: rotate(45deg);
  }

  .s-type-1 #s-1:checked~.s-content {
    transform: translateX(0%);
  }

  .s-type-1 #s-1:checked~.s-control .s-c-1 {
    background-color: #333;
  }

  .s-type-1 #s-1:checked~.s-nav .s-nav-1 {
    display: block;
  }

  .s-type-1 #s-2:checked~.s-content {
    transform: translateX(-20%);
  }

  .s-type-1 #s-2:checked~.s-control .s-c-2 {
    background-color: #333;
  }

  .s-type-1 #s-2:checked~.s-nav .s-nav-2 {
    display: block;
  }

  .s-type-1 #s-3:checked~.s-content {
    transform: translateX(-40%);
  }

  .s-type-1 #s-3:checked~.s-control .s-c-3 {
    background-color: #333;
  }

  .s-type-1 #s-3:checked~.s-nav .s-nav-3 {
    display: block;
  }

  .s-type-1 #s-4:checked~.s-content {
    transform: translateX(-60%);
  }

  .s-type-1 #s-4:checked~.s-control .s-c-4 {
    background-color: #333;
  }

  .s-type-1 #s-4:checked~.s-nav .s-nav-4 {
    display: block;
  }

  .s-type-1 #s-5:checked~.s-content {
    transform: translateX(-80%);
  }

  .s-type-1 #s-5:checked~.s-control .s-c-5 {
    background-color: #333;
  }

  .s-type-1 #s-5:checked~.s-nav .s-nav-5 {
    display: block;
  }

  .s-type-2 .s-content {
    animation: slider-animation 50s ease-in-out infinite;
  }

  .s-type-2 .s-content:hover {
    animation-play-state: paused;
  }

  @keyframes slider-animation {

    0%,
    7% {
      transform: translateX(0%);
    }

    12.5%,
    19.5% {
      transform: translateX(-20%);
    }

    25%,
    32% {
      transform: translateX(-40%);
    }

    37.5%,
    44.5% {
      transform: translateX(-60%);
    }

    50%,
    57% {
      transform: translateX(-80%);
    }

    62.5%,
    69.5% {
      transform: translateX(-60%);
    }

    75%,
    82% {
      transform: translateX(-40%);
    }

    87.5%,
    94.5% {
      transform: translateX(-20%);
    }
  }

  .s-type-3 .left-control,
  .s-type-3 .right-control {
    position: absolute;
    top: 0;
    left: 0;
    z-index: 10;
    height: 100%;
    width: 60px;
    background-color: rgba(0, 0, 0, 0.3);
    cursor: pointer;
  }

  .s-type-3 .right-control {
    left: auto;
    right: 0;
  }
</style>


<body class="main-layout">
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

                  <?php if (isset($_SESSION['user_email'])): ?>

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
                          placeholder="Search products...">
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
  <!-- banner -->

  <div class="outer-wrapper">

    <div class="s-wrap s-type-1" role="slider">
      <input type="radio" id="s-1" name="slider-control" checked="checked">
      <input type="radio" id="s-2" name="slider-control">
      <input type="radio" id="s-3" name="slider-control">
      <input type="radio" id="s-4" name="slider-control">
      <input type="radio" id="s-5" name="slider-control">
      <ul class="s-content">
        <li class="s-item s-item-1"></li>
        <li class="s-item s-item-2"></li>
        <li class="s-item s-item-3"></li>

      </ul>
      <div class="s-control">
        <label class="s-c-1" for="s-1"></label>
        <label class="s-c-2" for="s-2"></label>
        <label class="s-c-3" for="s-3"></label>

      </div>
      <div class="s-nav">
        <label class="s-nav-1 right" for="s-2"></label>
        <label class="s-nav-2 left" for="s-1"></label>
        <label class="s-nav-2 right" for="s-3"></label>
        <label class="s-nav-3 left" for="s-2"></label>
        <label class="s-nav-3 right" for="s-4"></label>
        <label class="s-nav-4 left" for="s-3"></label>
        <label class="s-nav-4 right" for="s-5"></label>
        <label class="s-nav-5 left" for="s-4"></label>
      </div>
    </div>



  </div>
  <script>
    let sliderUL = document.querySelector(".s-type-3 > .s-content");
    let sliderLength = sliderUL.childElementCount;
    let leftControl = document.querySelector(".s-type-3 .left-control");
    let rightControl = document.querySelector(".s-type-3 .right-control");
    let getCurrentIndex = () => Number(sliderUL.getAttribute("data-index"));
    let setCurrentIndex = (index) => {
      console.log(index);
      sliderUL.setAttribute("data-index", index);
      sliderUL.style = `transform: translateX(-${
    (index - 1) * (100 / sliderLength)
  }%)`;
    };
    let onControlClick = (direction) => {
      let index = getCurrentIndex();
      index =
        direction === "left" ?
        index === 1 ?
        sliderLength :
        index - 1 :
        index === sliderLength ?
        1 :
        index + 1;
      setCurrentIndex(index);
    };

    leftControl.addEventListener("click", () => onControlClick("left"));

    rightControl.addEventListener("click", () => onControlClick("right"));
  </script>
  <!-- end banner -->
  <!-- products -->
  <section class="products1">
    <div class="container">
      <div class="twelve">
        <h1>Products</h1>
      </div>

      <div class="row">
        <!-- Product 1 -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 col-xxl-4">
          <div class="card1 animate">
            <div class="imgBox">
              <img src="images/mouse.png" alt="mouse corsair" class="mouse">
            </div>
          </div>
        </div>

        <!-- Product 2 -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 col-xxl-4">
          <div class="card1 animate">
            <div class="imgBox">
              <img src="images/laptop23.png" alt="laptop" class="mouse">
            </div>
          </div>
        </div>

        <!-- Product 3 -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 col-xxl-4">
          <div class="card1 animate">
            <div class="imgBox">
              <img src="images/priner12.png" alt="printer" class="mouse">
            </div>
          </div>
        </div>

        <!-- Product 4 -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 col-xxl-4">
          <div class="card1 animate">
            <div class="imgBox">
              <img src="images/scanner12.png" alt="scanner" class="mouse">
            </div>
          </div>
        </div>

        <!-- Product 5 -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 col-xxl-4">
          <div class="card1 animate">
            <div class="imgBox">
              <img src="images/sound.png" alt="sound" class="mouse">
            </div>
          </div>
        </div>

        <!-- Product 6 -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 col-xxl-4">
          <div class="card1 animate">
            <div class="imgBox">
              <img src="images/keyboard.png" alt="keyboard" class="mouse">
            </div>
          </div>
        </div>

        <!-- Product 7 -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 col-xxl-4">
          <div class="card1 animate">
            <div class="imgBox">
              <img src="images/motherboard1.png" alt="motherboard" class="mouse">
            </div>
          </div>
        </div>

        <!-- Product 8 -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 col-xxl-4">
          <div class="card1 animate">
            <div class="imgBox">
              <img src="images/ups.png" alt="ups" class="mouse">
            </div>
          </div>
        </div>

        <!-- Product 9 -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 col-xxl-4">
          <div class="card1 animate">
            <div class="imgBox">
              <img src="images/notebook.png" alt="notebook" class="mouse">
            </div>
          </div>
        </div>

        <!-- Product 10 -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 col-xxl-4">
          <div class="card1 animate">
            <div class="imgBox">
              <img src="images/ps2-memory-card-removebg-preview.png" alt="ps2 memory" class="mouse">
            </div>
          </div>
        </div>

        <!-- Product 11 -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 col-xxl-4">
          <div class="card1 animate">
            <div class="imgBox">
              <img src="images/usb.png" alt="usb" class="mouse">
            </div>
          </div>
        </div>

        <!-- Product 12 -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 col-xxl-4">
          <div class="card1 animate">
            <div class="imgBox">
              <img src="images/notebook.png" alt="notebook" class="mouse">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <style>
    /* Continuous fade + pulse animation */
    @keyframes fadePulseLoop {
      0% {
        opacity: 0.6;
        transform: scale(0.97);
      }

      50% {
        opacity: 1;
        transform: scale(1.03);
      }

      100% {
        opacity: 0.6;
        transform: scale(0.97);
      }
    }

    .animate {
      animation: fadePulseLoop 3s ease-in-out infinite;
      transition: transform 0.3s ease-in-out;
    }

    .animate:hover {
      transform: scale(1.05);
    }
  </style>



  <br>

  <!-- Contact Section -->

  <div class="contact" id="contact-section" style="padding-top:0; margin-top:0;">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="titlepage">
            <h2 style="margin-top: 30px;">Contact Now</h2>
          </div>
        </div>
      </div>

      <!-- Message -->
      <?php if ($message_sent != ""): ?>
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
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <!-- sidebar -->
  <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
  <script src="js/custom.js"></script>
  <script src="https://demodigital-html.com/la-design-expert/Madison/slick/slick.js"></script>
  <script>
    $('.multiple-items').slick({
      infinite: true,
      slidesToShow: 3,
      slidesToScroll: 2
    });
  </script>

  <script>
    AOS.init();
  </script>

  <script>
    const searchToggle = document.querySelector('.search-toggle');
    const navSearch = document.querySelector('.nav-search');

    searchToggle.addEventListener('click', function(e) {
      e.preventDefault();
      navSearch.classList.toggle('active'); // show/hide search bar
    });

    searchToggle.addEventListener('click', function(e) {
      e.preventDefault();
      if (searchBox.style.display === 'none') {
        searchBox.style.display = 'block';
      } else {
        searchBox.style.display = 'none';
      }
    });
  </script>

  <script>
    window.onload = function() {
      
      var message = "<?php echo $message_sent; ?>";
      if (message !== "") {
      
        document.getElementById("contact-section").scrollIntoView({
          behavior: 'smooth'
        });
      }
    };
  </script>
  
  <script>
  const slides = ['s-1', 's-2', 's-3']; 
  let currentSlide = 0;

  setInterval(() => {
    currentSlide = (currentSlide + 1) % slides.length;
    document.getElementById(slides[currentSlide]).checked = true;
  }, 4000); 
</script>
</body>

</html>