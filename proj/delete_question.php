<?php   
session_start();
require_once 'db_connect.php';

$SurveyID = $_GET['SurveyID'];
$SurveyQID = $_GET['SurveyQID'];

$del = "DELETE FROM `surveyquestions` WHERE `SurveyQID` = '$SurveyQID'";
mysqli_query($conn, $del);
header("location:add_question.php?SurveyID="."$SurveyID"."")
?>
