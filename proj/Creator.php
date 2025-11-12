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
	<link rel="stylesheet" href="https://classless.de/classless.css">

    <title>Document</title>
</head>
<body>
    <Nav> <a href="dashboard.php">Return to dash</a></Nav>
    <form action="Creator.php" method="post" >
				<div >
					<div>
						<div>
							<label >Title - enter the title for the survey</label>
							<input type="text" name="title" >
                        </div>
						<div >
							<label >Start date</label>
							<input type="date" name="start_date" >
						</div>
						<div>
							<label >End date</label>
							<input type="date" name="end_date" >
						</div>
					</div>
					<div >
						<div >
							<label>Description :</label>
							<textarea name="description" ></textarea>
						</div>
					</div>
				</div>
				<hr>
                <input type="submit" name="save" value="Save">
			</form>
</body>
</html>
<?php 
      if(isset($_POST["save"])){
        
        if(!empty($_POST["title"])  && !empty($_POST["start_date"]) && !empty($_POST["end_date"]) && !empty($_POST["description"])){
            $name = filter_input(INPUT_POST, "title", FILTER_SANITIZE_SPECIAL_CHARS);
            $start_date = $_POST["start_date"];
            $end_date = $_POST["end_date"];
            $description = filter_input(INPUT_POST, "description", FILTER_SANITIZE_SPECIAL_CHARS);
            $createdby = $_SESSION["EIN"];
            $newsurv = "INSERT INTO `Surveys` (`SurveyName`, `Sdesc`, `createdby`, `start_date`, `end_date`)values 
                        ('$name','$description','$createdby','$start_date','$end_date')";
            mysqli_query($conn,$newsurv);
            echo "Sucessfully saved";
            }
    
        }

?>
