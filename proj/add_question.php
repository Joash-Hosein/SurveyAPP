<?php
session_start();
if (isset($_GET['SurveyID'])) {
    $_SESSION['SurveyID'] = $_GET['SurveyID'];
}
// Include database connection file
require_once 'db_connect.php';


// Create a function to add a question to the survey
function addQuestion($conn, $SurveyID, $question, $opt1, $opt2, $opt3, $opt4) {
    $query = "INSERT INTO `surveyquestions` (`question`, `qchoice1`, `qchoice2`, `qchoice3`, `qchoice4`, `Sid`) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'sssssi', $question, $opt1, $opt2, $opt3, $opt4, $SurveyID);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Check if form is submitted
if (isset($_POST["addq"])) {
    $SurveyID = $_SESSION['SurveyID'];
    // Validate form inputs
    $question = filter_input(INPUT_POST, "question", FILTER_SANITIZE_SPECIAL_CHARS);
    $opt1 = filter_input(INPUT_POST, "option1", FILTER_SANITIZE_SPECIAL_CHARS);
    $opt2 = filter_input(INPUT_POST, "option2", FILTER_SANITIZE_SPECIAL_CHARS);
    $opt3 = filter_input(INPUT_POST, "option3", FILTER_SANITIZE_SPECIAL_CHARS);
    $opt4 = filter_input(INPUT_POST, "option4", FILTER_SANITIZE_SPECIAL_CHARS);

    if (!empty($question) && !empty($opt1) && !empty($opt2) && !empty($opt3) && !empty($opt4)) {
        // Add question to survey
        addQuestion($conn, $SurveyID, $question, $opt1, $opt2, $opt3, $opt4);
        echo "Successfully saved";
    } else {
        // Handle error: form inputs are empty
        echo "Error: Please fill in all fields";
    }
}

// HTML form
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://classless.de/classless.css">

    <title>Add questions to survey</title>
</head>
<body>
    <nav>
        <a href="dashboard.php"> <- Return</a>
    </nav>

    <form method="post" action="add_question.php">
        <label>Add question</label><br>
        <input type="text" name="question" value="Add question here"><br><br>
        <label>Add option</label><br>
        <input type="text" name="option1" >
        <br><br>
        <label>Add option</label><br>
        <input type="text" name="option2" ><br><br>
        <label>Add option</label><br>
        <input type="text" name="option3" ><br><br>
        <label>Add option</label><br>
        <input type="text" name="option4" ><br><br>
        <input type="submit" name="addq" value="Save Question">
    </form>

    <div>
        <table>
            <tr>
                <th>Question</th>
                <th>Option 1</th>
                <th>Option 2</th>
                <th>Option 3</th>
                <th>Option 4</th>
                <th>Edit</th>
                <th>delete</th>
            </tr>
        <?php 
            $SvID = $_SESSION['SurveyID'];
            $ques = mysqli_query($conn, "SELECT * FROM `surveyquestions` where `Sid` = '$SvID'");
            while($row=mysqli_fetch_array($ques)){
                echo "<tr>";
                echo "<td>".$row['question']."</td>";
                echo "<td>".$row['qchoice1']."</td>";
                echo "<td>".$row["qchoice2"]."</td>";
                echo "<td>".$row["qchoice3"]."</td>";
                echo "<td>".$row["qchoice4"]."</td>";
                echo "<td><a href='edit_question.php?SurveyQID=".$row['SurveyQID']."&?SurveyID=".$row["Sid"]."'>Edit</a></td>";
                echo "<td><a href='delete_question.php?SurveyQID=".$row['SurveyQID']."&?&SurveyID=".$row["Sid"]."'>Delete</a></td>";
                echo "</tr>";
            }
        
        ?>

        </table>
    </div>
</body>
</html>