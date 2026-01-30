<?php
session_start();
include 'db.php';        


if(isset($_SESSION['admin_user'])){
    unset($_SESSION['admin_user']);
}

session_destroy();


header("Location: admin-login.php");
exit;
?>






