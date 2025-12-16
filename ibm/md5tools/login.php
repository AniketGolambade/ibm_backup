<?php
require $_SERVER['DOCUMENT_ROOT']."/md5tools/connection.php";

if(isset($_POST['submit']))
{
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $sql = $loginObject->login($email, $password);
}else{
    echo("Something went wrong please try again later!!");
    exit;
}