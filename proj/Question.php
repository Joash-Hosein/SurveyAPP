<?php 
    session_start();

?>

<!DOCTYPE html>
<html lang="en">
<?php
    include 'db_connect.php' 
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\company.css">
    <link rel="stylesheet" href="css\tables.css">
    <title>Document</title>
</head>
<body>
<Nav> <a href="dashboard.php">Return to dash</a></Nav>
    <div>
    <table style =" width : 100%">
        <thead>
            <th>Id</th>
            <th>Title</th>
            <th>Description</th>
            <th>start</th>
            <th>end</th>
            <th>Action</th>
            <th>Result</th>
        </thead>
        <tbody>
            <?php
            $comp = $_SESSION["EIN"];
            $getsuvrveys = "SELECT * FROM `Surveys` WHERE   `createdby` = '$comp'";
            $results = mysqli_query($conn, $getsuvrveys);
            while($row = mysqli_fetch_assoc($results)){
                echo "<tr>";
                echo "<td>". $row["SurveyID"]. "</td>";
                echo "<td>". $row["SurveyName"]. "</td>";
                echo "<td>". $row["Sdesc"]. "</td>";
                echo "<td>". $row["start_date"]. "</td>";
                echo "<td>". $row["end_date"]. "</td>";
                echo "<td><a href='add_question.php?SurveyID=".$row["SurveyID"]."'>Add Question</a></td>";
                echo "<td><a href='results.php?SurveyID=".$row["SurveyID"]."'>View Results</a></td>";

                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
    </div>

</body>
</html>