<?php
session_start();  // Start the session
require_once "../connection/database_connection.php"; // Include database connection

// Redirect if session ID is not set
if (!isset($_SESSION['id'])) {
    header("location: ../login/user_login.php");
    exit();
}
?>

 
   
    
<!DOCTYPE html>
<html>
<head>
    
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
	    
	   
		<!--<link rel="stylesheet" href="assets/css/owl.theme.css">-->
		<link href="assets/css/lightbox.css" rel="stylesheet">
		<link rel="stylesheet" href="assets/css/animate.min.css">
		<link rel="stylesheet" href="assets/css/rateit.css">
		<link rel="stylesheet" href="assets/css/bootstrap-select.min.css">

		<!-- Demo Purpose Only. Should be removed in production -->
		<link rel="stylesheet" href="assets/css/config.css">

		<link href="assets/css/green.css" rel="alternate stylesheet" title="Green color">
		<link href="assets/css/blue.css" rel="alternate stylesheet" title="Blue color">
		<link href="assets/css/red.css" rel="alternate stylesheet" title="Red color">
		<link href="assets/css/orange.css" rel="alternate stylesheet" title="Orange color">
		<link href="assets/css/dark-green.css" rel="alternate stylesheet" title="Darkgreen color">
		<link rel="stylesheet" href="assets/css/font-awesome.min.css">
		<link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,700' rel='stylesheet' type='text/css'>
	    <!-- Customizable CSS -->
	    <link rel="stylesheet" href="../assets/css/main.css">
	    <link rel="stylesheet" href="../assets/css/green.css">
	    <link rel="stylesheet" href="../assets/css/owl.carousel.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

	 
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
           <style> body {
      font: 400 15px/1.8 comic sans Ms,serif;
      color: #777;
      font-weight:600px;
      background-color:#d2d2d2;
    }
.profile-section {
  position: absolute;
  top: 15px;
  right: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.welcome-text {
  color:rgba(245, 249, 250, 0.69);
  font-size: 16px;
  font-weight: bold;
}

.profile-img {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  border: 2px solid #ffffff;
  object-fit: cover;
  cursor: pointer;
}

.dropdown-menu {
  position: absolute;
  top: 60px;
  right: 0;
  background:rgb(68, 65, 65);
  border-radius: 5px;
  font-weight: bolder;
  display: none;
}

.profile-section:hover .dropdown-menu {
  display: block;
}
.btn:hover, .btn:focus {
      border: 1px solid #333;
      background-color: #fff;
      color: #000;
  }
  .modal-header, h4, .close {
      background-color: #333;
      color: #fff !important;
      text-align: center;
      font-size: 30px;
  }
  .modal-header, .modal-body {
      padding: 40px 50px;
  }
  .nav-tabs li a {
      color: #777;
  }
  .navbar {
      font-family:comic sans Ms,serif;
      height: 90px;
      margin-bottom: 0;
      background-color:rgb(61, 61, 63);
      border: 0;
      font-size: 14px !important;
      letter-spacing: 3px;
      opacity: 0.9;
  }
  .navbar li a, .navbar .navbar-brand { 
    margin-top: 27px;
      color: #d5d5d5 !important;
  }
  .navbar-nav li a:hover {
      color: #fff !important;
  }
  .navbar-nav li.active a {
      color: #fff !important;
      background-color: #29292c !important;
  }
  .navbar-default .navbar-toggle {
      border-color: transparent;
  }
  .open .dropdown-toggle {
      color: #fff;
      background-color: #555 !important;
  }
  .dropdown-menu li a {
      color: #000 !important;
      background: no-repeat;
  }
  .dropdown-menu li a:hover {
      background-color: #d1d1d1 !important;
  }
  footer {
      background-color: #2d2d30;
      color: #f5f5f5;
      padding: 32px;
  }
  footer a {
      color: #f5f5f5;
  }
  footer a:hover {
      color: #777;
      text-decoration: none;
  }  
  .form-control {
      border-radius: 0;
  }
  textarea {
      resize: none;
  }
 
 
.cart-section {
    display: inline-block;
    position: relative;
}

.cart-section .fa-shopping-cart {
    transition: transform 0.3s ease, opacity 0.3s ease;
}

.cart-section .fa-shopping-cart:hover {
    transform: scale(1.1);
    opacity: 0.8;
}

.cart-section span {
    position: absolute;
    top: 10px;
    right: -10px;
    background-color: red;
    color: white;
    font-size: 12px;
    font-weight: bold;
    padding: 2px 6px;
    border-radius: 50%;
}
</style>

</style>

    </style>
</head>
<body>
     
<main>
<body id="myPage" data-spy="scroll" data-target=".navbar" data-offset="50">

<nav class="navbar navbar-default navbar-fixed-top">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>                        
      </button>
      <a class="navbar-brand" href="#myPage">e Pharmacy</a>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav navbar-left">
        <li><a href="../user/user_dashboard.php">HOME</a></li>
        <li><a href="../admin/confirmation.php">VIEW ORDERS</a></li>
            
        <li><a href="#tour">ABOUT US</a></li>
        <li><a href="#contact">CONTACT US</a></li>
        <li class="cart-section">
  <a href="../admin/cart.php" style="position: relative;">
    <i class="fa fa-shopping-cart" style="font-size:48px;color:red;"></i>
     
      
    </span>
  </a>
</li>


      </ul>
      
      <?php if (isset($_SESSION['id'])) { ?>
        
        <div class="profile-section">
          <span class="welcome-text">welcome, <?php echo $_SESSION['fullName']; ?></span>
           
          <div clss="dp-wrap">
                        <img src="../assets/img/avatar.png" alt="Pharmacy Profile Image" width="200" class="profile-img"><br><br>
                    </div>
          <ul class="dropdown-menu">
            
           <li> <a  href="edit_profile.php?id=' . $row['id'] . '">Edit</a></li>
            <li><a href="../Login/logout.php">Logout</a></li>
          </ul>
        </div>
      <?php } ?>
    </div>
  </div>
</nav>

       
   
 
 
<!-- CSS to handle tab and popup appearance -->
 
 
</body>
</html>
 