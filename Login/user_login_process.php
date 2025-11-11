<?php
// Start a session
session_start();
require_once "../connection/database_connection.php";


// Retrieve user input
$PhoneNumber = $_POST['PhoneNumber'];
$password = $_POST['password'];

// Perform SQL query (please use prepared statements in production code)
$sql = "SELECT * FROM Users WHERE PhoneNumber = '$PhoneNumber' AND Password = '$password'";
$result = $con->query($sql);

if($result->num_rows == 1) {
    // User found, set session variables and redirect to user dashboard
    $row = $result->fetch_assoc();
    $_SESSION['user_id'] = $row['UserID'];
    $_SESSION['user_firstname'] = $row['FirstName'];
    $_SESSION['user_lastname'] = $row['LastName'];
    $_SESSION['user_phone'] = $row['PhoneNumber'];
    $_SESSION['user_address'] = $row['PhysicalAddress'];

    header('Location:../user_dashboard.php');

}

else{
    // User not found, display an error message or redirect to an error page
     $message = "Invalid username or password."; // Set an appropriate message
            echo "<script type='text/javascript'>alert('$message');window.location.href = 'user_login.php';</script>";
}

$con->close();
?>
