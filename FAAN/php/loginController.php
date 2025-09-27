<?php
include("connect.php");
if (isset($_POST["email"])) {
    
    $email = $_POST["email"];
    $password = $_POST["password"];
    $sqlQuery="SELECT * FROM `user_profile` WHERE `email_address`='$email' AND `password`='$password'";
    $result = $conn->query($sqlQuery);
    if ($result->num_rows > 0)
    {
        header('location: index1.php');
    }else{
        echo("<script>alert('failed')</script>");
    }
}
?>