<!DOCTYPE html>
<html lang="en">
<?php
    include 'db_connect.php';
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://classless.de/classless.css">
    <title>Login</title>
</head>
<body>
<h1>Company Register</h1>
    <form action="Cregister.php" method="post">
        <label>Company Name</labe>
        <input type="text" id="Name" name="Name">
        <label>EIN</labe>
        <input type="text" id="EIN" maxlength = "9" name="EIN">
        <label>Email</label>
        <input type="email" id="email" name="email">
        <label>password</label>
        <input type="password" id="password" name="password">
        <label> Confirm password</label>
        <input type="password" id="password" name="Cpassword">
        <input type="submit" name="register" value="register">
    </form>
    <b>Customer Account: </b><a href="login.php">Login here</a><br>
    <b>Company Account: </b><a href="CLogin.php">Company Login</a>
</body>
</html>
<?php
 if (isset($_POST["register"])) {
    $errors = [];
    
    if (empty($_POST["Name"])) {
        $errors[] = "Company Name is required.";
    }
    if (empty($_POST["EIN"])) {
        $errors[] = "EIN is required.";
    }
    if (empty($_POST["email"])) {
        $errors[] = "Email is required.";
    }
    if (empty($_POST["password"])) {
        $errors[] = "Password is required.";
    }
    if (empty($_POST["Cpassword"])) {
        $errors[] = "Confirm Password is required.";
    }
    if ($_POST["password"] !== $_POST["Cpassword"]) {
        $errors[] = "Passwords do not match.";
    }
    
    if (empty($errors)) {
        $name = filter_input(INPUT_POST, "Name", FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
        $EIN = filter_input(INPUT_POST, "EIN", FILTER_SANITIZE_NUMBER_INT);
        $hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

        $regis = "INSERT INTO `companyacc` (`EIN`, `CompanyName`, `CompPass`, `CorpoEmail`) VALUES ('$EIN', '$name', '$hash', '$email')";
        
        try{
        if (mysqli_query($conn, $regis)) {
            header("Location: CLogin.php");
            exit();
        } else {
            $errors[] = "Error: " . mysqli_error($conn);
        }
        }catch(Exception $e){
            echo "<br>Error:".$e->getMessage();
       }
    }
    
    if (!empty($errors)) {
        echo "<div class='error-messages'>";
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
        echo "</div>";
    }
}
?>