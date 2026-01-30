<?php
session_start();
include 'db.php';        
include 'admin-header.php';  

$error = "";

// Login 
if(isset($_POST['login'])){
   $username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

    
    $sql = "SELECT * FROM admin_users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);
    
    if($result->num_rows > 0){
        $_SESSION['admin_user'] = $username;
        header("Location: admin-dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!-- Admin Login Form -->
<style>
    body {
        margin: 0;
        padding: 0;
        background: #4843a3;
        font-family: Arial, sans-serif;
    }

    .login-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 85vh;
    }

    .login-box {
        background: #fff;
        width: 420px;
        padding: 60px 50px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.35);
    }

    .login-box h2 {
        text-align: center;
        color: #4843a3;
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 35px;
        text-transform: uppercase;
    }

    .login-box input {
        width: 100%;
        padding: 18px;
        margin-bottom: 25px;
        font-size: 16px;
        border: 1px solid #ccc;
        color: #000;
        outline: none;
    }

    .login-box input::placeholder {
        color: #000;
        opacity: 0.7;
    }

    .login-box button {
        background: #4843a3;
        color: #fff;
        font-size: 20px;
        padding: 14px 0;
        width: 220px;
        border: none;
        cursor: pointer;
        display: block;
        margin: 20px auto 0 auto;
        transition: 0.3s ease;
    }

    .login-box button:hover {
        background: #000;
    }

    .error-msg {
        color: red;
        text-align: center;
        margin-bottom: 15px;
        font-weight: 500;
    }

    .login-box p {
        text-align: center;
        margin-top: 15px;
    }

    .login-box a {
        color: #4843a3;
        text-decoration: none;
    }
</style>
<div class="login-wrapper">
    <form method="POST" class="login-box" autocomplete="off">

        <h2>Admin Login</h2>

        <?php if ($error != "") { ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php } ?>

        <input type="text"
               name="username"
               placeholder="Enter Username"
               autocomplete="off"
               required>

        <input type="password"
               name="password"
               placeholder="Enter Password"
               autocomplete="new-password"
               required>

        <button type="submit" name="login">Login</button>

        <p><a href="#">Forgot Password?</a></p>

    </form>
</div>


<?php include 'admin-footer.php'; ?>
