<?php
session_start();
require 'db_connect.php'; // This file should contain your database connection settings

if (!isset($_SESSION['email'])) {
    die("You must be logged in to delete your account.");
}

$user_id = $_SESSION['email'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete'])) {

    // Prepare and bind the SQL statement
    $stmt = $conn->prepare("DELETE FROM `CustAcc` WHERE `Email` = ?");
    $stmt->bind_param("i", $user_id);

    // Execute the statement
    if ($stmt->execute()) {
        // Successfully deleted the account
        session_destroy();
        header("Location: index.php");
        exit();
    } else {
        echo "Error deleting account: " . $conn->error;
    }

    // Close the statement and connection
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Account</title>
</head>
<body>
    <h1>Delete Your Account</h1>
    <form method="POST" action="deleteaccount.php">
        <label>Are you sure you want to delete your account?</label><br>
        <input type="submit" name="delete" value="Delete Account">
    </form>
</body>
</html>