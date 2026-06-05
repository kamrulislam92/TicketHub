<?php

// session start safe mode
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// login check
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

// admin check function
function checkAdmin(){

    if($_SESSION['role'] != 'admin'){
        header("Location: ../user/dashboard.php");
        exit();
    }
}
?>