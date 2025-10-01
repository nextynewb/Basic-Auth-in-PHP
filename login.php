<?php
session_start();
require 'conn.php';

if($_POST){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = loginUser($username, $password);
    
    if($result){
        echo "Login Successful";
        $_SESSION['username'] = $result['username'];
        $_SESSION['email'] = $result['email'];
        header("Location: index.php");
        exit(); // Terminate script execution after redirect
    }
    else{
        echo "Login Unsuccessful";
    }
}

?>

<html>
    <form method="POST">
        <input type="text" name="username" placeholder="Enter username"> <br>
        <input type="text" name="password" placeholder="Enter your password"> <br>
        <input type="submit" value="Login">
    </form>
</html>