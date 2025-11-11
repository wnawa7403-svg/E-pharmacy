<?php

// Start a session
session_start();
require_once "../connection/database_connection.php";
if (isset($_POST["login"])) {
// Retrieve user input
$phone = $_POST['phone'];
$password = $_POST['password'];
// Perform SQL query (please use prepared statements in production code)
$sql = "SELECT * FROM pharmacyadmin WHERE PhoneNumber = '$phone' AND Passwords = '$password'";
$result = $con->query($sql);

if($result->num_rows == 1) {
    // User found, set session variables and redirect to user dashboard
    $row = $result->fetch_assoc();
    $_SESSION['Pharmacy_id'] = $row['PharmacyID'];
    $_SESSION['user_fistname'] = $row['FirstName'];
    $_SESSION['user_lastname'] = $row['LastName'];
    $_SESSION['user_phone'] = $row['PhoneNumber'];
    $_SESSION['user_address'] = $row['PhysicalAddress'];

   
    
    header('Location: ../pharmacy/pharmacy_dashboard.php');
}

else {
    // Pharmacy not found, display an error message or redirect to an error page
    $message = "Invalid Email or password."; // Set an appropriate message
            echo "<script type='text/javascript'>alert('$message');window.location.href='pharmacy_login.php';</script>";
}

$con->close();
}
?>

<!doctype html>
<html lang="en">
	<head>
		<title>Login</title>
<style>


.login-background{
		
    background-color: black;
		background-size: cover;
		width: 100%;
		background-position: center;
		background-repeat: no-repeat;
		background-attachment: fixed;
	}


  
	.overlay{
		background-color: #000000ab;
		width: 100%;
		background-attachment: fixed;
		height: 100%;
		top: 0;
		left: 0;
		z-index: 1;
	}

	.login-div{
		background: white ;
		width: 400px;
		margin: 0 auto;
		margin-top: 25px !important;
		border-radius: 100px 5px !important;
		padding-bottom: 10px;
		align-content: center;
        opacity: 0.9;
	}
	
	
	.login-padding{
		padding-top: 1opx;
		padding-left: 30px;
		padding-right: 30px;
		padding-bottom: 20px;
	}
	
	.logo-div{
		padding-top: 15px;
		padding-bottom: 10px;
		border-bottom: 1px solid rgba(182, 178, 178, 0.363);
	}
	.login-padding h2{
		margin-top: 5px;
		margin-bottom: 30px;
	}
	.login-padding label{
		color: white;
	}
	.button{ 
		margin-top: 5px;
		border: 1px solid black;
 
    background: green;
	}
	.button:hover{
		background: green;
		color: white;
	}

.button{
  background:  green;
  color: white;
  width: 300px;
  height: 40px;
}
.li.a{
    color: white;

}
.avatar{
    height: 50px;
    width: 50px;
    display: block;
            margin: 0 auto;
            width: 150px; /* Set the width and height to create a circular frame */
            height: 150px;
            border-radius: 50%; /* Create a circular shape */
            object-fit: cover; /* Maintain aspect ratio */
}
 

</style>

	</head>
	<body class="login-background">
		<?php include('../common/Common-header.php')?>
        <div class="login-div mt-3 rounded">
       
            <div class="logo-div text-center">
`            </div>
            <div class="login-padding">
                
                <img src="../assets/img/avatar.png" alt="login avatar" class="avatar">
                
                   <p class="text-center text-white">Provide credentials to login into pharmacy account</p>
                <form class="p-1" action="pharmacy_login.php" method="POST"   autocomplete="off">
                    <div class="form-group">
					<input type="text" name="phone" placeholder="Phone number" class="form-control border-bottom" required><br><br>
             
              
                    </div>
                    <div class="form-group">
                       
                        <input type="Password" name="password" placeholder="Enter Password" class="form-control border-bottom" required>
                        <!-- <?php echo $message; ?> -->
                    </div>
                    <div class="form-group text-center mb-3 mt-4">
                        
                        <input type="submit" name="login" value="LOGIN" class="button">
                      

                        
                        <div>

                        <li> <a href="register.php "> create new account  </a></li >
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </body>
</html>
