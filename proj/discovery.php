<?php
session_start();

include 'db_connect.php';

if(!isset($_SESSION["email"])){
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\discover.css">
    <title>Survey</title>
</head>
<body>
    <header></header>
    <nav> 
    <ul>
        <li><a href="Discovery.php">Home</a></li>
        <li><a href="account.php">Account</a></li>
        <li> <form action = "discovery.php" method="post">
            <input type="submit" name="logout" value = "Log-out">
        </form></nav></li>
    </ul>
       
<table style =" width : 100%">
        <thead>
            <th>Title</th>
            <th>Description</th>
            <th>end</th>
            <th>Action</th>
        </thead>
        <tbody>
            <?php
            $getsuvrveys = "SELECT * FROM `Surveys`";
            $results = mysqli_query($conn, $getsuvrveys);
            while($row = mysqli_fetch_assoc($results)){
                echo "<tr>";
                echo "<td>". $row["SurveyName"]. "</td>";
                echo "<td>". $row["Sdesc"]. "</td>";
                echo "<td>". $row["end_date"]. "</td>";
                echo "<td><a href='viewSurveys.php?SurveyID=" . urlencode($row['SurveyID']) . "'>Start Survey</a></td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
<?php

    if(isset($_POST['logout'])){
        session_destroy();
        header("location:index.php");

    }

    ?>