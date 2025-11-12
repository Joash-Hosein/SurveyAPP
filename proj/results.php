<?php
session_start();

include 'db_connect.php';

if(!isset($_SESSION["EIN"])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['SurveyID'])){
    header("Location: dashboard.php"); // Redirect to dashboard if no survey ID is provided
    exit();
}

$surveyid = intval($_GET['SurveyID']); // Ensure the surveyid is an integer

// Fetch the survey title
$surveyQuery = "SELECT SurveyName FROM Surveys WHERE SurveyID = ?";
$stmt = $conn->prepare($surveyQuery);
$stmt->bind_param("i", $surveyid);
$stmt->execute();
$surveyResult = $stmt->get_result();
$survey = $surveyResult->fetch_assoc();
$surveyTitle = $survey['SurveyName'];

$stmt->close();

// Fetch the survey questions and their responses
$questionsQuery = "
    SELECT q.SurveyQID, q.question, q.qchoice1, q.qchoice2, q.qchoice3, q.qchoice4, 
    COUNT(r.answer) AS total_responses,
    SUM(CASE WHEN r.Answer = 'option1' THEN 1 ELSE 0 END) AS qchoice1_count,
    SUM(CASE WHEN r.Answer = 'option2' THEN 1 ELSE 0 END) AS qchoice2_count,
    SUM(CASE WHEN r.Answer = 'option3' THEN 1 ELSE 0 END) AS qchoice3_count,
    SUM(CASE WHEN r.Answer = 'option4' THEN 1 ELSE 0 END) AS qchoice4_count
    FROM SurveyQuestions q
    LEFT JOIN SurveyResponses r ON q.SurveyQID = r.SurveyQID
    WHERE q.Sid = ?
    GROUP BY q.SurveyQID";
    
$stmt = $conn->prepare($questionsQuery);
$stmt->bind_param("i", $surveyid);
$stmt->execute();
$questionsResult = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\company.css">
    <link rel="stylesheet" href="css\tables.css">
    <title>Survey Results</title>
</head>
<body>
    <nav> <a href="dashboard.php">Return to Dashboard</a></nav>
    <div>
        <h1>Results for Survey: <?php echo htmlspecialchars($surveyTitle); ?></h1>
        <table style="width: 100%">
            <thead>
                <tr>
                    <th>Question</th>
                    <th>Option 1</th>
                    <th>Option 2</th>
                    <th>Option 3</th>
                    <th>Option 4</th>
                </tr>
            </thead>
            <tbody>
                <?php
                  if($questionsResult->num_rows > 0){
                    while($row = $questionsResult->fetch_assoc()){
                        $total_responses = $row['total_responses'];
                        
                        $option1_percent = $total_responses > 0 ? ($row['qchoice1_count'] / $total_responses) * 100 : 0;
                        $option2_percent = $total_responses > 0 ? ($row['qchoice2_count'] / $total_responses) * 100 : 0;
                        $option3_percent = $total_responses > 0 ? ($row['qchoice3_count'] / $total_responses) * 100 : 0;
                        $option4_percent = $total_responses > 0 ? ($row['qchoice4_count'] / $total_responses) * 100 : 0;
                        
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['question']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['qchoice1']) . " - " . number_format($option1_percent, 2) . "%</td>";
                        echo "<td>" . htmlspecialchars($row['qchoice2']) . " - " . number_format($option2_percent, 2) . "%</td>";
                        echo "<td>" . htmlspecialchars($row['qchoice3']) . " - " . number_format($option3_percent, 2) . "%</td>";
                        echo "<td>" . htmlspecialchars($row['qchoice4']) . " - " . number_format($option4_percent, 2) . "%</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No questions found for this survey.</td></tr>";
                }
                $stmt->close();
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
