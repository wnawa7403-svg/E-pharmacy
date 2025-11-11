<?php
session_start();
require_once "../connection/database_connection.php";
if(isset($_SESSION['userID'])){
header("location: ../login/user_login.php");
exit();
}

// Check if the necessary user information exists in the session
if (isset($_SESSION['user_firstname'])) {
 $user_firstname = $_SESSION['user_firstname'];
}

if (isset($_SESSION['FullName'])) {
 $user_lastname = $_SESSION['FullName'];
}

if (isset($_SESSION['user_phone'])) {
 $user_phone = $_SESSION['user_phone'];
}

if (isset($_SESSION['user_address'])) {
 $user_address = $_SESSION['user_address'];
}
if (isset($_SESSION['name'])) {
    $name = $_SESSION['name'];
   }
   if (isset($_SESSION['price'])) {
    $price = $_SESSION['price'];
   }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airtel Mobile Money Payment</title>
    <style>
    .container {
        font-family: Arial, sans-serif;
        max-width: 600px;
        margin: 0 auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: #f9f9f9;
    }

    h1 {
        color: #333;
        text-align: center;
    }

    #paymentForm {
        margin-top: 20px;
    }

    label {
        font-weight: bold;
    }

    ul {
        list-style: none;
        padding: 0;
    }

    li {
        margin-bottom: 5px;
    }

    p {
        font-weight: bold;
    }
    .logo{
    width: 90px; /* Adjust width as needed */
    height: 70px;
    position: absolute;
    left: 50%;
    top: 7%;
    transform: translate(-50%, -50%);
   
}
h1{
   padding-top: 50px;
   
}
</style>




</head>
<body >

    <div class="container">
       
        <img src="../assets/img/logo.png" alt="cart" class="logo"> 

    <h1>ONLINE PHARMACY STORES</h1>
    <h3>------------------------------------------------------------------------------------------------</h3>
        
        <form id="paymentForm">
  <?php

         echo "full name: ". "        $user_firstname "."<BR>";
         echo "Contact:                                      "."$user_phone"."<BR>";
         echo "Location:  " ." $user_address" ."<BR>" ;
         echo "--------------------------"."<br>";
         echo "ITEMS"."<br>";
         echo "--------------------------"."<br>";
         ?>
            
            <?php
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $totalPrice = 0;
        
            // Fetch product details from the cart table for the current user
            $sql = "SELECT name, price FROM cart WHERE user_id = $user_id";
            $result = $con->query($sql);
        
            if ($result && $result->num_rows > 0) {
                // Output data of each row
                while ($row = $result->fetch_assoc()) {
                    echo "" . $row["name"] . " --- " .'K'. $row["price"] . "<br>";
                    $totalPrice += $row["price"];  
                }
                 
                echo '<p><strong> Your Mtn mobile money account has been debited with: K' . number_format($totalPrice) . '</strong></p>'; 
            } else {
                echo "No products in the cart for this user.";
            }
        } else {
            
            echo "User not logged in!";
        }
        
        $con->close();
        ?>
    
            
<body>
    <script>
        // Function to display the uploaded image
        function displayImage(event) {
            const image = document.getElementById('uploadedImage');
            const file = event.target.files[0];
            const reader = new FileReader();

            reader.onload = function () {
                image.src = reader.result;
                image.style.display = 'block';
            }

            if (file) {
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>

                    
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <title>Print Document </title>
                    </head>
                    <body>
                
                        <!-- Button to trigger the print function -->
                        <button onclick="printDocument()">Print Document</button>
                    
                        <script>
                            function printDocument() {
                                window.print();
                            }
                        </script>
                         
                          <p id="clock"></p>
                      
                          <script>
                              function updateClock() {
                                  const now = new Date();
                                  const hours = now.getHours().toString().padStart(2, '0');
                                  const minutes = now.getMinutes().toString().padStart(2, '0');
                                  const seconds = now.getSeconds().toString().padStart(2, '0');
                                  const timeString = `${hours}:${minutes}:${seconds}`;
                                  document.getElementById('clock').textContent = timeString;
                              }
                      
                              // Call the updateClock function every second to keep the time updated
                              setInterval(updateClock, 1000);
                      
                              // Initial call to update the clock immediately
                              updateClock();
                          </script
                    
                    </body>
                    </html>
                    
        </form>
    </div>
</body>

</html>
