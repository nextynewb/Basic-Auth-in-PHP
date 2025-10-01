<?php
require 'conn.php';

if($_POST){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    registerUser($username, $email, $password);
}


?>

<html>
    <form method="GET">
        <input type="text" name="username" placeholder="Enter your username"> <br>
        <input type="text" name="email" placeholder="Enter your email"> <br>
        <input type="text" name="password" placeholder="Enter your password"> <br>
        <input type="submit" value="Register">
    </form>
</html>
