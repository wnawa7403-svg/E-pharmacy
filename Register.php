
<!DOCTYPE html>
<html>
<head>
   
	<title>Register</title>
	
    
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
	    
	    <!-- Customizable CSS -->
	    <link rel="stylesheet" href="assets/css/main.css">
	    <link rel="stylesheet" href="assets/css/green.css">
	    <link rel="stylesheet" href="assets/css/owl.carousel.css">
		<link rel="stylesheet" href="assets/css/owl.transitions.css">
		<!--<link rel="stylesheet" href="assets/css/owl.theme.css">-->
		 

		<!-- Demo Purpose Only. Should be removed in production -->
		 <link rel="stylesheet" href="assets/css/config.css">

		<link href="assets/css/green.css" rel="alternate stylesheet" title="Green color">
		<link href="assets/css/blue.css" rel="alternate stylesheet" title="Blue color">
		<link href="assets/css/red.css" rel="alternate stylesheet" title="Red color">
		<link href="assets/css/orange.css" rel="alternate stylesheet" title="Orange color">
		<link href="assets/css/dark-green.css" rel="alternate stylesheet" title="Darkgreen color">
		<link rel="stylesheet" href="assets/css/font-awesome.min.css">
		<link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,700' rel='stylesheet' type='text/css'>
		
		<!-- Favicon -->
		<link rel="shortcut icon" href="assets/images/favicon.ico">
 </head>
<body class="login-background">
	<?php include('./common/header.php') ?>
    <br><br><br><br><br><br><br>
	
    <div class="login-div mt-3 rounded">
     <h1 class="text-center text-black">Sign Up</h1> 
    
	
	
       <div class="logo-div text-center">
          </div>

       <div class="login-padding">
  
<div class="container-fluid text-center body-cont"> 
    
	   
    <div class="container">

  
    <form action="Register.php" method="POST" autocomplete="off">
    <div class="form-group">
        <input type="text" class="form-control" name="fullName" placeholder="Full Name" required>
    </div>
    <div class="form-group">
        <input type="email" class="form-control" name="email" placeholder="Email" required>
    </div>
    <div class="form-group">
        <input type="text" class="form-control" name="phone_number" placeholder="Phone Number" required>
    </div>
    <div class="form-group">
        <input type="text" class="form-control" name="address" placeholder="Address" required>
    </div>
    <div class="form-group">
        <input type="text" class="form-control" name="shippingState" placeholder="Shipping State" required>
    </div>
    <div class="form-group">
        <input type="password" class="form-control" name="password" placeholder="Password" required>
    </div>
    <div class="form-group">
        <input type="password" class="form-control" name="verify_password" placeholder="Verify Password" required>
    </div>
    <div class="form-group">
        <a href="user_login.php">Already have an account?</a>
    </div>
    <div class="text-center">
        <input type="submit" name="register" class="btn btn-primary" value="Register">
    </div>
</form>


      
      </div>
    
	</form>
    
   
  </div>
  </div>
  
    </div>
    </div>
  </div>
  
    </div>

   </div>
    
   </div>
</body>
<script>
  function validateEmail(emailField){
        var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
        if (reg.test(emailField.value) == false) 
        {
            alert('Invalid Email Address');
            return false;
        }
        return true;
}
 

$('#pwd, #c_pwd').on('keyup', function () {
  if ($('#pwd').val() == $('#c_pwd').val()) {
    $('#message').html('Matching').css('color', 'green');
  } else 
    $('#message').html('Not Matching').css('color', 'red');
});
</script>
</html>
<?php
 

require_once "./connection/database_connection.php";

if (isset($_POST['register'])) {
    // Retrieve user input from the form
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $shippingState = $_POST['shippingState']; // Added new field
    $password = $_POST['password'];
    $verify_password = $_POST['verify_password'];

    // Verify that passwords match
    if ($password !== $verify_password) {
        echo "<script type='text/javascript'>alert('Passwords do not match');</script>";
        exit();
    }

    // Check if user already exists
    $checkQuery = "SELECT * FROM `users` WHERE email = ?";
    $stmt = mysqli_prepare($con, $checkQuery);

    if (!$stmt) {
        die("Query preparation failed: " . mysqli_error($con));
    }

    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo "<script type='text/javascript'>alert('User Already Exists');</script>";
    } else {
        // Insert the user into the database (ensure shippingState is added to the table structure)
        $insertUserSql = "INSERT INTO users (fullName, email, phone_number, address, shippingState, password) 
                          VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($con, $insertUserSql);

        if (!$stmt) {
            die("Query preparation failed: " . mysqli_error($con));
        }

        mysqli_stmt_bind_param($stmt, 'ssssss', $fullName, $email, $phone_number, $address, $shippingState, $password);

        if (mysqli_stmt_execute($stmt)) {
            echo "<script type='text/javascript'>alert('Success! Please login to enter.'); window.location.href = 'user_login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
    }

    mysqli_stmt_close($stmt);
}
?>
