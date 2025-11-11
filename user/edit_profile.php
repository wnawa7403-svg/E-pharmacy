<?php
// Start the session to use session variables
session_start();

// Ensure database connection is established
require_once "../connection/database_connection.php";

// Check if the user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: user_login.php");
    exit();
}

// Get the current user ID from the session
$userId = $_SESSION['id'];

// Initialize variables with session data if they exist
$fullName = isset($_SESSION['fullName']) ? $_SESSION['fullName'] : '';
$email = isset($_SESSION['email']) ? $_SESSION['email'] : '';
$phone_number = isset($_SESSION['phone_number']) ? $_SESSION['phone_number'] : '';
$address = isset($_SESSION['address']) ? $_SESSION['address'] : '';
$shippingState = isset($_SESSION['shippingState']) ? $_SESSION['shippingState'] : '';
$password = isset($_SESSION['password']) ? $_SESSION['password'] : '';

// Handle form submission to update profile data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the form data from POST request
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $shippingState = $_POST['shippingState'];
    $password = $_POST['password']; // If password is updated, it will be hashed

    // Prepare the SQL query to update the user data
    $update_query = "UPDATE Users SET FullName = ?, Email = ?, Phone_number = ?, Address = ?, ShippingState = ? WHERE id = ?";

    // Prepare the statement
    if ($stmt = $con->prepare($update_query)) {
        // Bind parameters: s = string, i = integer
        $stmt->bind_param("sssssi", $fullName, $email, $phone_number, $address, $shippingState, $userId);

        // Execute the query
        if ($stmt->execute()) {
            // Update session variables with the new data
            $_SESSION['fullName'] = $fullName;
            $_SESSION['email'] = $email;
            $_SESSION['phone_number'] = $phone_number;
            $_SESSION['address'] = $address;
            $_SESSION['shippingState'] = $shippingState;

            echo "<script>alert('Profile updated successfully!'); window.location='user_dashboard.php';</script>";
        } else {
            echo "<script>alert('Failed to update profile. Please try again later.');</script>";
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Error in SQL query: " . $con->error;
    }
}

// Close the database connection
$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
</head>
</head>
<body>
<body class="login-background">
	<?php include('../common/common-header.php') ?>
    <br><br><br><br><br><br><br>
	
    <div class="login-div mt-3 rounded">
     <h1 class="text-center text-black"> Update</h1> 
    
	
	
       <div class="logo-div text-center">
          </div>

       <div class="login-padding">
  
<div class="container-fluid text-center body-cont"> 
    
	   
    <div class="container">
    <form action="edit_profile.php" method="POST" autocomplete="off">
        <div class="form-group">
            <input type="text" class="form-control" name="fullName" placeholder="Full Name" value="<?php echo htmlspecialchars($fullName); ?>" required>
        </div>
        <div class="form-group">
            <input type="email" class="form-control" name="email" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required>
        </div>
        <div class="form-group">
            <input type="text" class="form-control" name="phone_number" placeholder="Phone Number" value="<?php echo htmlspecialchars($phone_number); ?>" required>
        </div>
        <div class="form-group">
            <input type="text" class="form-control" name="address" placeholder="Address" value="<?php echo htmlspecialchars($address); ?>" required>
        </div>
        <div class="form-group">
            <input type="text" class="form-control" name="shippingState" placeholder="Shipping State" value="<?php echo htmlspecialchars($shippingState); ?>" required>
        </div>
        <div class="form-group">
            <input type="password" class="form-control" name="password" placeholder="Password">
            <small class="form-text text-muted">Leave blank if you don't want to change the password.</small>
        </div>
        <div class="text-center">
            <input type="submit" class="btn btn-primary" value="Update Profile">
        </div>
    </form>
</body>
</html>
