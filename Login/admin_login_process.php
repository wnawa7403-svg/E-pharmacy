<?php
// Start a session
session_start();
include 'database_connection.php';


// Retrieve user input
$username = $_POST['username'];
$password = $_POST['password'];

// Perform SQL query (please use prepared statements in production code)
$sql = "SELECT * FROM Admin WHERE User = '$username' AND Password = '$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    // User found, set session variables and redirect to user dashboard
    $row = $result->fetch_assoc();
    $_SESSION['username'] = $row['User'];
    header('Location: admin_dashboard.php');
}
else {
    // User not found, display an error message or redirect to an error page
    echo "Invalid login credentials. <a href='user_login.php'>Try again</a>";
}
$conn->close();
?>
