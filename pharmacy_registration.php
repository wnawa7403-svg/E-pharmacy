<?php
// Start a session
session_start();
include 'database_connection.php';

// Retrieve user input from the form
$admin_name = $_POST['admin_name'];
$admin_nrc = $_POST['admin_nrc'];
$admin_gender = $_POST['admin_gender'];
$pharmacy_name = $_POST['pharmacy_name'];
$email = $_POST['pharmacy_email'];
$phone_number = $_POST['pharmacy_contact'];
$license_number = $_POST['pharmacy_license'];
$tpin = $_POST['pharmacy_tpin'];
$physical_address = $_POST['pharmacy_physical_address'];
$street_road = $_POST['pharmacy_street_road'];
$city = $_POST['pharmacy_city'];
$location_description = $_POST['location_description'];
$province = $_POST['province'];
$outside_image = $_FILES["outside_image"]["name"];
$inside_image = $_FILES["inside_image"]["name"];
$password = $_POST['password'];
$verify_password = $_POST['verify_password'];

// Check if the user exists based on email or other unique identifier
// You can add this check to avoid duplicate entries

// Verify that the password and "Verify Password" match
if ($password != $verify_password) {
    // Display an error message if the passwords do not match
    echo  '<div class="unsuccess-notice">
            <p>Passwords did not match.</p>
            <a href="pharmacy_signup.php">Try again</a>
            </div>';
    exit();
}

// Hash the password for security
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert data into the PharmacyAdmin table
$sqlAdmin = "INSERT INTO PharmacyAdmin (FullName, Gender, NRCNumber, Email, Password) 
             VALUES ('$admin_name', '$admin_gender', '$admin_nrc', '$email','$hashed_password')";

if ($conn->query($sqlAdmin) !== TRUE) {
    echo "Error: " . $sqlAdmin . "<br>" . $conn->error;
    exit();
}

// Get the AdminID of the inserted record
$adminID = $conn->insert_id;

// Insert data into the PharmacyInfo table
$sqlInfo = "INSERT INTO PharmacyInfo (AdminID, PharmacyName, LicenseNumber,TPIN, PhysicalAddress, StreetRoad, City, LocationDescription, Province, PhoneNumber, OutsideImage, InsideImage)
             VALUES ('$adminID','$pharmacy_name','$license_number', '$tpin', '$physical_address','$street_road', '$city', '$location_description', '$province', '$phone_number', '$outside_image','$inside_image')";

if ($conn->query($sqlInfo) !== TRUE) {
    echo "Error: " . $sqlInfo . "<br>" . $conn->error;
    exit();
}

// Redirect to a success page or user dashboard
echo '<div class="success-notice">
        <p>Pharmacy Sign Up Success</p>
        <a href="pharmacy_login.php">Login Now</a>
        </div>';

// Close the database connection
$conn->close();

?>
