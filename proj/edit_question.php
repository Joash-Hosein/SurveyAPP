<?php
session_start();

// Get SurveyID and SurveyQID from GET parameters and set session variables
$SurveyID = $_GET['SurveyID'] ?? null;
$SurveyQID = $_GET['SurveyQID'] ?? null;

if ($SurveyID) {
    $_SESSION['SurveyID'] = $SurveyID;
}
if ($SurveyQID) {
    $_SESSION['SurveyQID'] = $SurveyQID;
}

$s = $_SESSION['SurveyID'];
// Get SurveyQID from session
$SQID = $_SESSION["SurveyQID"] ?? null;

if (!$SQID) {
    // Redirect or handle error if SurveyQID is not set
    echo "Error: SurveyQID is not set";
    exit();
}

// Connect to database
require_once 'db_connect.php';

// Initialize variables
$question = '';
$option1 = '';
$option2 = '';
$option3 = '';
$option4 = '';

// Query database to get question and options
$query = "SELECT * FROM `surveyquestions` WHERE `SurveyQID` = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $SQID);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $question = $row['question'];
    $option1 = $row['qchoice1'];
    $option2 = $row['qchoice2'];
    $option3 = $row['qchoice3'];
    $option4 = $row['qchoice4'];
} else {
    // Handle error if no results found
    echo "Error: No question found with SurveyQID = $SQID";
    exit();
}

// Handle form submission
if (isset($_POST["update"])) {
    $ques = $_POST["question"];
    $c1 = $_POST["option1"];
    $c2 = $_POST["option2"];
    $c3 = $_POST["option3"];
    $c4 = $_POST["option4"];

    if (!empty($ques) && !empty($c1) && !empty($c2) && !empty($c3) && !empty($c4)) {
        $updateQuery = "UPDATE `surveyquestions` SET `question` = ?, `qchoice1` = ?, `qchoice2` = ?, `qchoice3` = ?, `qchoice4` = ? WHERE `SurveyQID` = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("sssssi", $ques, $c1, $c2, $c3, $c4, $SQID);

        if ($stmt->execute()) {
            echo "Question updated successfully!";
            header("location: add_question.php?SurveyID=$s"); // Redirect to add_question.php

        } else {
            echo "Error: Could not update question. Please try again.";
        }
    } else {
        // Handle error: form inputs are empty
        echo "Error: Please fill in all fields";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://classless.de/classless.css">
    <title>Edit Question</title>
</head>
<body>
    <nav>
        <a href="Question.php"> <- Return</a>
    </nav>

    <form method="post" action="edit_question.php">
        <label>Edit Question:</label><br>
        <input type="text" name="question" value="<?php echo htmlspecialchars($question); ?>"><br><br>
        <label>Edit Option 1:</label><br>
        <input type="text" name="option1" value="<?php echo htmlspecialchars($option1); ?>"><br><br>
        <label>Edit Option 2:</label><br>
        <input type="text" name="option2" value="<?php echo htmlspecialchars($option2); ?>"><br><br>
        <label>Edit Option 3:</label><br>
        <input type="text" name="option3" value="<?php echo htmlspecialchars($option3); ?>"><br><br>
        <label>Edit Option 4:</label><br>
        <input type="text" name="option4" value="<?php echo htmlspecialchars($option4); ?>"><br><br>
        <input type="submit" name="update" value="Update Question">
    </form>
</body>
</html>
