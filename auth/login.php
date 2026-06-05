<?php
include "../config/database.php";
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - TicketHub</title>

<style>
body{
    font-family:Arial;
    background:linear-gradient(120deg,#ff9a9e,#fad0c4);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:white;
    padding:30px;
    width:350px;
    border-radius:10px;
    box-shadow:0px 0px 20px rgba(0,0,0,0.2);
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
}

button{
    width:100%;
    padding:10px;
    background:#ff6b6b;
    border:none;
    color:white;
}
</style>

</head>

<body>

<div class="box">

<h2>Login</h2>

<?php

if(isset($_POST['login'])){

    // STEP 1: input collect
    $email = $_POST['email'];
    $password = $_POST['password'];

    // STEP 2: user find
    $result = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    $user = mysqli_fetch_assoc($result);

    // STEP 3: check user exists
    if($user){

        // STEP 4: password verify
        if(password_verify($password,$user['password'])){

            // STEP 5: session create
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // STEP 6: redirect
            header("Location: ../user/dashboard.php");
        }
        else{
            echo "Wrong password";
        }
    }
    else{
        echo "User not found";
    }
}

?>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

</div>

</body>
</html>