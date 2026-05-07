<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

if ($username == "lewis" && $password == "lw12") {
    
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;

    header("Location: index.php");
    exit;

} else {

    header("Location: login.php?error=1");
    exit;

}
?>