<?php
    session_start();
?>
<!DOCTYPE html>
<?php
    include 'db_connect.php';
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://classless.de/classless.css">
    <title>Login</title>
</head>
<body>
<h1>Company Login</h1>
    <form action="Clogin.php" method="post">
        <label>EIN</label>
        <input type="text" id="EIN"  minlength="9" maxlength = "9" name="EIN">
        <label>password</label>
        <input type="password" id="password" name="password">
        <input type="submit" name="login" value="Log-in">
    </form>
    <b>Company Account:  </b><a href="Cregister.php">Register here</a>
    <b>Customer Account:  </b><a href="login.php">Customer Login</a>
    
</body>
</html>
<?php
  if (isset($_POST['login'])) {
    $EIN = $_POST['EIN'];
    $password = $_POST['password'];
  
    // Query the database to retrieve the user's password hash
    $query = "SELECT `CompPass` FROM `companyacc` WHERE `EIN` = '$EIN'";
    $result = mysqli_query($conn, $query);
  
    if (mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      $hash = $row['CompPass'];
  
      // Verify the password using password_verify
      if (password_verify($password, $hash)) {
        // Password is valid, log in the user
        $_SESSION['EIN'] = $EIN;
        header('Location: dashboard.php');
        exit;
      } else {
        echo "<h1 style= 'color: red;'> Invalid password </h1>";
      }
    } else {
      echo "<h1 style= 'color: red;'> Invalid EIN </h1>";
    }
  }
  
?>