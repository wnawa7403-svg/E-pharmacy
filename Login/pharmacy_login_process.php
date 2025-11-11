
<?php
// Start a session
session_start();
include 'database_connection.php';

// Retrieve user input
$email = $_POST['email'];
$password = $_POST['password'];

// Perform SQL query (please use prepared statements in production code)
$sql = "SELECT * FROM PharmacyAdmin WHERE Email = '$email' AND Passwords = '$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    //Pharmacy found, set session variables and redirect to pharmacy dashboard
    $row = $result->fetch_assoc();
    $_SESSION['admin_ID'] = $row['AdminID'];
    $_SESSION['admin_name'] = $row['FullName'];
    $_SESSION['email'] = $row['Email'];
   
    
    header('Location: pharmacy_dashboard.php');
}

else {
    // Pharmacy not found, display an error message or redirect to an error page
  
    echo '<div style=" background-color: red; padding: 0.5em; width: 40%; text-align: center; color: darkred; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); margin: 20px auto">
    <strong><p>Pharmacy Sign Up Success</p></strong>
    <strong><a href="pharmacy_login.php">Try Again</a></strong>
    </div>';
}

$con->close();
?>
