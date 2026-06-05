<?php include "../config/database.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - TicketHub</title>

    <style>
        body{
            font-family: Arial;
            background: linear-gradient(120deg,#4facfe,#00f2fe);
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
            background:#4facfe;
            border:none;
            color:white;
            cursor:pointer;
        }
    </style>
</head>

<body>

<div class="box">

<h2>Register</h2>

<?php

// FORM SUBMIT CHECK
if(isset($_POST['register'])){

    // STEP 1: input collect
    $name = $_POST['name']; // user name
    $email = $_POST['email']; // user email
    $password = $_POST['password']; // password

    // STEP 2: password encrypt
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // STEP 3: email check
    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        echo "Email already exists";
    }
    else{

        // STEP 4: insert user
        $sql = "INSERT INTO users(name,email,password)
                VALUES('$name','$email','$hash')";

        if(mysqli_query($conn,$sql)){
            echo "Registration successful";
        }else{
            echo "Error";
        }
    }
}
?>

<form method="POST">

<input type="text" name="name" placeholder="Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="register">Register</button>

</form>

</div>

</body>
</html>