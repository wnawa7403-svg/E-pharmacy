<!DOCTYPE html>
<html>
<head>
    <title>Pharmacy Portal</title>
 
	
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
	    
	    <!-- Customizable CSS -->
	    <link rel="stylesheet" href="assets/css/main.css">
	    <link rel="stylesheet" href="assets/css/green.css">
	    <link rel="stylesheet" href="assets/css/owl.carousel.css">
		<link rel="stylesheet" href="assets/css/owl.transitions.css">
		<!--<link rel="stylesheet" href="assets/css/owl.theme.css">-->
		<link href="assets/css/lightbox.css" rel="stylesheet">
		<link rel="stylesheet" href="assets/css/animate.min.css">
		<link rel="stylesheet" href="assets/css/rateit.css">
		<link rel="stylesheet" href="assets/css/bootstrap-select.min.css">

		<!-- Demo Purpose Only. Should be removed in production -->
		<link rel="stylesheet" href="assets/css/config.css">

		
		<link rel="stylesheet" href="assets/css/font-awesome.min.css">
		<link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,700' rel='stylesheet' type='text/css'>
    
		
		<!-- Favicon -->
		<link rel="shortcut icon" href="assets/images/favicon.ico">
        <style>
          
 
</style>
        <link rel="stylesheet" href="css/index.css">
</head>
<body>

<?php include('common/header.php')


?>


			


 
</head>
<body>

 
            <img src="images/4.jpg" alt="Image 1"  width="1800" height="1900" style="min-height:577px;max-height:577px;">
         

        

 
 
 
   
 
   <div id="tour" class="bg-1">
     <div class="container">
       <h3 class="text-center">ABOUT US</h3>
       <p class="text-center">e pharmacy .<br>
       Welcome to  E-Pharmacy , your trusted partner in health and wellness. We are an online pharmacy dedicated to making healthcare accessible, affordable, and convenient for everyone.

At  E-Pharmacy , we prioritize your well-being by providing a wide range of prescription medications, over-the-counter products, and health essentials—all delivered directly to your doorstep. Our platform is designed with simplicity and security in mind, ensuring a seamless experience from browsing to checkout.<br>
<h3 class="text-center">Our Mission :</h3>
Making Medicines affordable and accessible to millions across Zambia by use of technology.</p>
<h3 class="text-center">Remember How To Get Free Shiping!</h3>
        </p>
       <ul class="list-group">
         <li class="list-group-item">Free Shiping <span class="label label-danger">Subscrib And Get Free shiping</span></li>  <br>
         <form accept="" method="post">
           <input class="form-control" required="" placeholder="email" type="email" name="email" style="max-width: 30%;">
             <input  type="submit" class="btn btn-success" name="email" value="Subscrib" style="border-radius: 5px;">
         </form>     
       </ul>
       
     </div>
     </div>
   
    
   <!-- Container (Contact Section) -->
   <div id="contact" class="container">
     <h3 class="text-center">Contact Us</h3>
     <p class="text-center"><em></em></p>
   
     <div class="row">
       <div class="col-md-4">
         <p>Contact us for more .</p>
         <p><span class="glyphicon glyphicon-map-marker"></span>e pharmacy , Ndola</p>
         <p><span class="glyphicon glyphicon-phone"></span>Phone: +260 0970000000</p>
         <p><span class="glyphicon glyphicon-envelope"></span>Email: contact@ephamrcy.com</p>
       </div>
       <div class="col-md-8">
         <div class="row">
           <div class="col-sm-6 form-group">
             <input class="form-control" id="name" name="name" placeholder="Name" type="text" required>
           </div>
           <div class="col-sm-6 form-group">
             <input class="form-control" id="email" name="email" placeholder="Email" type="email" required>
           </div>
         </div>
         <textarea class="form-control" id="comments" name="comments" placeholder="Comment" rows="5"></textarea>
         <br>
         <div class="row">
           <div class="col-md-12 form-group">
             <button class="btn pull-right" type="submit" style="background-color:#000;color:#ffffff;width:100%;height:50px;border-radius:5px;">Send</button>
           </div>
         </div>
       </div>
     </div>
     <br>
     </div>
    
   <!-- Footer -->
   <footer class="text-center">
     <a class="up-arrow" href="#myPage" data-toggle="tooltip" title="TO TOP">
       <span class="glyphicon glyphicon-chevron-up"></span>
     </a><br><br>
     <p>
   
    © 2024 AllRight Reserved ephamrcy.com
   </p> 
   </footer>
   
   <script>
   $(document).ready(function(){
     // Initialize Tooltip
     $('[data-toggle="tooltip"]').tooltip(); 
     
     // Add smooth scrolling to all links in navbar + footer link
     $(".navbar a, footer a[href='#myPage']").on('click', function(event) {
   
       // Make sure this.hash has a value before overriding default behavior
       if (this.hash !== "") {
   
         // Prevent default anchor click behavior
         event.preventDefault();
   
         // Store hash
         var hash = this.hash;
   
         // Using jQuery's animate() method to add smooth page scroll
         // The optional number (900) specifies the number of milliseconds it takes to scroll to the specified area
         $('html, body').animate({
           scrollTop: $(hash).offset().top
         }, 900, function(){
      
           // Add hash (#) to URL when done scrolling (default click behavior)
           window.location.hash = hash;
         });
       } // End if
     });
   })
   </script>>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
