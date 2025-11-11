
   
    
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="bootstrap/style.css">
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <script src="bootstrap/js/jquery.min.js"></script>
  <script src="bootstrap/js/bootstrap.min.js"></script>
<?php ?>		 
<?php include('../common/common-header.php'); ?> 
 <style> body {
      font: 400 15px/1.8 comic sans Ms,serif;
      color: #777;
      font-weight:600px;
      background-color:#d2d2d2;
  }
  h4 {
      margin: 10px 0 30px 0;
      letter-spacing: 10px;      
      font-size: 20px;
      color: #111;
  }
  .person {
      border: 10px solid transparent;
      margin-bottom: 25px;
      width: 80%;
      height: 80%;
      opacity: 0.7;
  }
  .person:hover {
      border-color: #000;
  }
  .carousel-indicators{
    color: red;
  }
 .glyphicon-chevron-right{
  color: #000;
  font-size: 24px;
 }
  .glyphicon-chevron-left{
  color: #000;
  font-size: 24px;
 }
  .carousel-inner img {
      -webkit-filter: grayscale(90%);
      width: 100%;
      margin: auto;
  }
  .carousel-caption h3 {
      color: #000 !important;
  }
  @media (max-width: 600px) {
    .carousel-caption {
      display: none; 
    }
  }
  .bg-1 {
      background: #2d2d30;
      color: #bdbdbd;
  }
  .bg-1 h3 {color: #fff;}
  .bg-1 p {font-style: italic;}
  .list-group-item:first-child {
      border-top-right-radius: 0;
      border-top-left-radius: 0;
  }
  .list-group-item:last-child {
      border-bottom-right-radius: 0;
      border-bottom-left-radius: 0;
  }
  .thumbnail {
      padding: 0 0 15px 0;
      border: none;
      border-radius: 0;
  }
  .thumbnail p {
      margin-top: 15px;
      color: #555;
  }
  .btn {
      padding: 10px 20px;
      background-color: #000;
      color: #f1f1f1;
      border-radius: 0;
      transition: .2s;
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
      background-color: #2d2d30;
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
  </style></style>

</head>
<body>
    
<main>
      <br><br><br><br><br>
      
        <?php include('../admin/products.php'); ?> 
                



       
   
 
        <div id="tour" class="bg-1">
     <div class="container">
       <h3 class="text-center">ABOUT US</h3>
       <p class="text-center">e pharmacy .<br>
       is a shoping site that helps  cumstemers to buy and to sell product an esay way and <br>
        Remember How To Get Free Shiping!</p>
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
 
 
<!-- CSS to handle tab and popup appearance -->
 
 
</body>
</html>
 