<?php
session_start();

include 'db_connect.php';

if(!isset($_SESSION["email"])){
    header("Location: login.php");
    exit();
}

$surveyid = $_SESSION['SurveyID'];
$email = $_SESSION['email']; // Assume you have the user ID stored in session

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    // Begin a transaction to ensure atomicity
    mysqli_begin_transaction($conn);

    try {
        foreach($_POST as $key => $value){
            if(strpos($key, 'question') === 0){
                $questionid = intval(substr($key, 9)); // Extract the question ID
                $answer = $value;
                
                $stmt = $conn->prepare("INSERT INTO `SurveyResponses` (`SurveyID`, `SurveyQID`, `AccID`, `Answer`) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiis", $surveyid, $questionid, $email, $answer);
                $stmt->execute();
            }
        }

        // Commit the transaction
        mysqli_commit($conn);

        // Redirect to a thank you page or survey summary page
        header("Location: thx.php");
        exit();
    } catch (Exception $e) {
        // Rollback the transaction in case of error
        mysqli_rollback($conn);
        echo "Failed to submit survey: " . $e->getMessage();
    }
}
?>
