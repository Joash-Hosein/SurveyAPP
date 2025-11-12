<?php
session_start();
require 'db_connect.php'; 
if (!isset($_SESSION['email'])) {
    die("You must be logged in to edit your account.");
}

$user_id = $_SESSION['email'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    

    $stmt = $conn->prepare("UPDATE `CustAcc` SET `FullName` = ?, `Email` = ?, `CustPass` = ? WHERE `Email` = ?");
    $stmt->bind_param("sssi", $name, $email, $password, $user_id);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Account details updated successfully.";
    } else {
        echo "Error updating account: " . $conn->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Account</title>
</head>
<body>
    <h1>Edit Your Account</h1>
    <form method="POST" action="edit_account.php">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br>

        <input type="submit" name="edit" value="Save Changes">
    </form>
</body>
</html>
