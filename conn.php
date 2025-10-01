<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "cbs_4";
// Create connection using mysqli
$conn = new mysqli($servername, $username, $password, $dbname);


function registerUser($username, $email, $password){
    global $conn;
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    return $conn->query($sql);
}

function loginUser($username, $password){
    global $conn;
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}










?>