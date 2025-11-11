   
<?php
// Start a session
session_start();
include 'database_connection.php';

// Retrieve user input from the form
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$other_name = $_POST['other_name'];
$gender = $_POST['gender'];
$date_of_birth = $_POST['date_of_birth'];
$phone_number = $_POST['phone_number'];
$physical_address = $_POST['physical_address'];
$city = $_POST['city'];
$province = $_POST['province'];
$password = $_POST['password'];
$verify_password = $_POST['verify_password'];

// Verify that the password and "Verify Password" match
if ($password != $verify_password) {
    // Display an error message if the passwords do not match
    echo  '<div class="unsuccess-notice">
            <p>Passwords did not match.</p>
            <a href="user_signup.php">Try again</a>
            </div>';
            exit();
}

// Hash the password for security
//$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert data into the PharmacyInfo table
$sqlInfo = "INSERT INTO Users (FirstName, LastName, OtherName, Gender, DateOfBirth, PhoneNumber, PhysicalAddress, City, Province, Passwords)
             VALUES ('$first_name', '$last_name', '$other_name', '$gender', '$date_of_birth', '$phone_number', '$physical_address', '$city', '$province','$password')";

if ($conn->query($sqlInfo) !== TRUE) {
    echo "Error: " . $sqlInfo . "<br>" . $conn->error;
    exit();
}

// Redirect to a success page or user dashboard
echo '<div class="success-notice">
        <p>Pharmacy Sign Up Success</p>
        <a href="user_login.php">Login Now</a>
        </div>';

// Close the database connection
$conn->close();
?>