

<!DOCTYPE html>
<html>
<head>
	<title>Register</title>
	<style>
 
	@import url(https://fonts.googleapis.com/css?family=Roboto:400,300,500);
*:focus {
  outline: none;
}


.login-background{
		
       /* background-image:  url("assets/img/pharmacy.jpg");*/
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
            background: rgb(4, 76, 88);
            width: 400px;
            margin: 0 auto;
            margin-top: 25px !important;
            border-radius: 100px 5px !important;
            padding-bottom: 10px;
            align-content: center;
            opacity: 0.9;
        }
        
        
        .login-padding{
            padding-top:  40px;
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

#login-box {
  position: relative;
  
  width: 400px;
  height: 1200px;
  background:  rgb(4, 76, 88);

  margin: 0 auto;
  margin-top: 25px !important;
 
  padding-bottom: 10px;
  align-content: center;
  opacity: 0.9;
  color: black;
  
}

.left {
  position: absolute;
  top: 0;
  left: 0;
  box-sizing: border-box;
  padding: 40px;
  width: 300px;
  height: 400px;
}

h1 {
  margin: 0 0 20px 0;
  font-weight: 300;
  font-size: 28px;
}

input[type="text"],
input[type="password"] {
  display: block;
  box-sizing: border-box;
  margin-bottom: 20px;
  padding: 10px;
  width: 250px;
  height: 32px;
  border: none;
  padding-left: 30px;
  font-family: 'Roboto', sans-serif;
  font-weight: 400;
  font-size: 15px;
  transition: 0.2s ease;
  
}

input[type="email"] {
  display: block;
  box-sizing: border-box;
  margin-bottom: 20px;
  
  width: 250px;
  height: 32px;
  border: none;
  padding-left: 30px;
  font-family: 'Roboto', sans-serif;
  font-weight: 400;
  font-size: 15px;
  transition: 0.2s ease;
  
}

input[type="text"]:focus,
input[type="password"]:focus {
  border-bottom: 2px solid #16a085;
  color: #16a085;
  transition: 0.2s ease;
}

input[type="submit"] {
  margin-top: 28px;
  width: 120px;
  height: 32px;
  background: #16a085;
  border: none;
  border-radius: 2px;
  color: #FFF;
  font-family: 'Roboto', sans-serif;
  font-weight: 500;
  text-transform: uppercase;
  transition: 0.1s ease;
  cursor: pointer;
  display: block;
        margin: 0 auto;
        
}
input[type="date"]{
  width:  250px !important;
}
h1{
  color: white !important;
  padding: 20px 20px;
}

select{
  width: 250px !important;
}
h5{
    color: white !important;
    
}
 
</style>
 </head>
<body class="login-background">
	<?php include('common/user-header.php') ?>
	 
 
  
<div class="container-fluid text-center body-cont">    
    <div class="container">

        <form class="well form-horizontal" action="" method="post">
    <fieldset>
 
	<div id="login-box">
  <h1>Sign Up</h1><br><br><br><br>
  <div class="left">
  <div class="login-padding">
  
    <form action="pharmacy_signup.php" method="POST" autocomplete="off">
                   
            <hr>
            <input type="text" name="admin_name" placeholder="Name" required>
            <input type="text" name="admin_nrc" placeholder='NRC Number (without "/")' required>
            <label for="gender">Select Gender</label>
            <select name="admin_gender">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select> <br><br>
           
            <input type="text" name="pharmacy_name" placeholder="Name of Pharmacy" required>
            <input type="email" name="pharmacy_email" placeholder="Email of Pharmacy" required>
            <input type="text" name="pharmacy_contact" placeholder="Contact Number of Pharmacy" required>
            <input type="text" name="pharmacy_license" placeholder="License Number" required>
            <input type="text" name="pharmacy_tpin" placeholder="TPIN" required>
            <input type="text" name="pharmacy_physical_address" placeholder="Physical Address" required>
            <input type="text" name="pharmacy_street_road" placeholder="Street/Road" required>
            <input type="text" name="pharmacy_city" placeholder="City" required>
            <label for="province">Select Province</label>
            <select name="province" id="" required>
                <option value="Central Province">Central Province</option>
                <option value="Copperbelt Province">Copperbelt Province</option>
                <option value="Eastern Province">Eastern Province</option>
                <option value="Luapula Province">Luapula Province</option>
                <option value="Lusaka Province">Lusaka Province</option>
                <option value="Muchinga Province">Muchinga Province</option>
                <option value="Northern Province">Northern Province</option>
                <option value="North-Western Province">North-Western Province</option>
                <option value="Southern Province">Southern Province</option>
                <option value="Western Province">Western Province</option>
            </select><br><br>
            <textarea name="location_description" placeholder="Brief location description (at least 10 words)" rows="4" required></textarea>
            <hr>
           
            <h3>Password:</h3>
            <hr>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="verify_password" placeholder="Verify Password" required>
    
          
        &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
        <input type="submit"  name= "register" >&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<span ></span>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</button>
         
      
      </div>
              
                
           </form>
   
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
// Require database connection
require_once "./connection/database_connection.php";
if (isset($_POST['register'])){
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

$password = $_POST['password'];
// ... (previous code remains the same)

if ($password != $password) {
  echo  '<div class="unsuccess-notice">
          <p>Passwords did not match.</p>
          <a href="pharmacy_signup.php">Try again</a>
          </div>';
  exit();
}

$checkQuery = "SELECT * FROM `PharmacyInfo` WHERE Email = '$email'";
$checkResult = mysqli_query($con, $checkQuery);

if(mysqli_num_rows($checkResult) > 0) {
  $message = 'User with this email already exists';
  echo "<script type='text/javascript'>alert('$message');</script>";
} else {
  $hashed_password = password_hash($password, PASSWORD_DEFAULT);

  $insertUserSql = "INSERT INTO PharmacyInfo (admin_name, admin_nrc, admin_gender, Email, PharmacyName, LicenseNumber, TPIN, PhysicalAddress, StreetRoad, City, LocationDescription, Province, PhoneNumber, password)
           VALUES ('$admin_name', '$admin_nrc', '$admin_gender', '$email', '$pharmacy_name', '$license_number', '$tpin', '$physical_address', '$street_road', '$city', '$location_description', '$province', '$phone_number', '$hashed_password')";

  $result = mysqli_query($con, $insertUserSql);

  if($result) {
      echo "<script type='text/javascript'>alert('Success! Please login to enter.'); window.location.href = './login/pharmacy_login.php';</script>";
  } else {
      echo "Error: " . mysqli_error($con);
  }
}
}

?>
