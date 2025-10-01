<?php
session_start();

$username = $_SESSION['username'];
$email = $_SESSION['email'];

echo $username;
echo "<br>";
echo $email;




?>