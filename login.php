<?php

$conn = mysqli_connect("localhost","root","","sqli");

if(!$conn){
    die("Connection failed");
}

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE username='$username' AND password='$password'";

$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) > 0){
    echo "Login Successful";
}else{
    echo "Invalid Username or Password";
}

?>