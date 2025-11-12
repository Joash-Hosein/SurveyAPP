<?php
    session_start();
?>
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
<h1>Customer Login</h1>
    <form action="login.php" method="post">
        <label>Email</label>
        <input type="email" id="email" name="email">
        <label>password</label>
        <input type="password" id="password" name="password">
        <input type="submit" name="login" value="Log-in">
    </form>
    <b>Customer Account:  </b><a href="register.php">Register here</a>
    <b>Company Account:  </b><a href="CLogin.php">Company Login</a>
    
</body>
</html>
<?php
  if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
  
    // Query the database to retrieve the user's password hash
    $query = "SELECT `CustPass` FROM `custacc` WHERE `Email` = '$email'";
    $uid =  "SELECT `AccID` FROM `custacc` WHERE `Email` = '$email'";
    $result = mysqli_query($conn, $query);
    $u_id = mysqli_query($conn, $uid);
    if (mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      $hash = $row['CustPass'];
  
      // Verify the password using password_verify
      if (password_verify($password, $hash)) {
        // Password is valid, log in the user
        $_SESSION['email'] = $email;
        $_SESSION['AccID'] = $row['AccID'];
        header('Location: discovery.php');
        exit;
      } else {
        echo "<h1 style= 'color: red;'> Inavlid password </h1>";
      }
    } else {
      echo "<h1 style= 'color: red;'> Invalid Email </h1>";
    }
  }
  
?>