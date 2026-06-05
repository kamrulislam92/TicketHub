<?php
include "config/database.php";

$name = "Admin";
$email = "admin@gmail.com";
$password = password_hash("admin@123", PASSWORD_DEFAULT);
$role = "admin";

mysqli_query($conn,"INSERT INTO users(name,email,password,role)
VALUES('$name','$email','$password','$role')");

echo "Admin created successfully";
?>