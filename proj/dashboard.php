<?php 
    session_start();

    if (!isset($_SESSION['EIN'])) {
        die("You must be logged in to edit your account.");
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<?php
    include 'db_connect.php' 
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://classless.de/classless.css">

    <title>Company</title>
</head>
<body>
    
    <div>
            <div>
            <a href="Creator.php">Survey creator</a>
            </div>
            <div>
            <a href="Question.php">Survey Editor and Dashboard</a>
            </div>
        <form action = "dashboard.php" method="post">
            <input type="submit" name="logout" value = "Log-out">
        </form>
    </div>
    



</body>
</html>
<?php

    if(isset($_POST['logout'])){
        session_destroy();
        header("location:index.php");

    }

    ?>