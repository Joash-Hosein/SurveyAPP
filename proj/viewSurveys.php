<?php
session_start();

include 'db_connect.php';

if(!isset($_SESSION["email"])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['SurveyID'])){
    header("Location: index.php"); // Redirect to a default page if no survey ID is provided
    exit();
}
$_SESSION['SurveyID'] = $_GET['SurveyID'];

$surveyid = intval($_GET['SurveyID']); // Ensure the surveyid is an integer

// Fetch the survey questions
$getQuestions = "SELECT * FROM `surveyquestions` WHERE `Sid` = ?";
$stmt = $conn->prepare($getQuestions);
$stmt->bind_param("i", $surveyid);
$stmt->execute();
$results = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://classless.de/classless.css">
    <title>Start Survey</title>
</head>
<body>
    <h1>Complete the surveys</h1>
    <form action="submit_survey.php" method="post">
        <input type="hidden" name="surveyid" value="<?php echo $surveyid; ?>">
        <?php
        if($results->num_rows > 0){
            while($row = $results->fetch_assoc()){
                echo "<div>";
                echo "<p>" . htmlspecialchars($row['question']) . "</p>";
                echo "<input type='radio' name='question_" . htmlspecialchars($row['SurveyQID']) . "' value='option1'>" . htmlspecialchars($row['qchoice1']) . "<br>";
                echo "<input type='radio' name='question_" . htmlspecialchars($row['SurveyQID']) . "' value='option2'>" . htmlspecialchars($row['qchoice2']) . "<br>";
                echo "<input type='radio' name='question_" . htmlspecialchars($row['SurveyQID']) . "' value='option3'>" . htmlspecialchars($row['qchoice3']) . "<br>";
                echo "<input type='radio' name='question_" . htmlspecialchars($row['SurveyQID']) . "' value='option4'>" . htmlspecialchars($row['qchoice4']) . "<br>";
                echo "</div>";
            }
        } else {
            echo "<p>No questions available for this survey.</p>";
        }
        $stmt->close();
        ?>
        <button type="submit">Submit Survey</button>
    </form>
</body>
</html>


