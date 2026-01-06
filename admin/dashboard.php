<?php 
session_start();
if(isset($__SESSION['user_id'])){
    if($_SESSION['role'] == "admin"){
        echo "You are logged in as admin.";
    }
    else{
        header("location: ../dashboard.php");
    }
}
else{
    header("location: ../login.php");
}
?>