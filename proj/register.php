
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
    <h1>Customer Register</h1>
    <form action="register.php" method="post">
        <label>Name</labe>
        <input type="text" id="Name" name="name">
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
    

    if(isset($_POST["register"])){
        if(!empty($_POST["name"]) && !empty($_POST["email"]) && !empty($_POST["password"])  && !empty($_POST["Cpassword"])){
            $name = filter_input(INPUT_POST, "name", FILTER_SANITIZE_SPECIAL_CHARS);
            $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
            if($_POST["password"] == $_POST["Cpassword"]){
                   $hash = password_hash($_POST["password"],PASSWORD_DEFAULT);
                   $regis = "INSERT INTO `custacc` (`FullName`, `CustPass`, `Email`) VALUES ('$name', '$hash', '$email')";
                   try{
                    mysqli_query($conn,$regis);
                   header("location:login.php");
                   }catch(Exception $e){
                        echo "<br>Error:".$e->getMessage();
                   }
            }else{
                echo "Passwords do not match.";
            }
    
        }
    }

?>