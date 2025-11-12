<?php
session_start();

include 'db_connect.php';

if(!isset($_SESSION["email"])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://classless.de/classless.css">
    <title>Document</title>
</head>
<body>
  <h1>Account settings</h1>
  <div>
    <a href="deleteaccount.php">Delete Account</a>
  </div>  
  <div>
    <a href="edit_account.php">Edit Account</a>
  </div>  
</body>
</html>