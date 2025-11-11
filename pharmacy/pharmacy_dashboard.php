<?php
 
 session_start();
 require_once "../connection/database_connection.php";
 
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     $name = mysqli_real_escape_string($con, $_POST['name']);
     $price = floatval($_POST['price']);
 
     // Handle file upload
     $targetDirectory = "uploads/"; // Directory to store uploaded images
     $targetFile = $targetDirectory . basename($_FILES['image_path']['name']);
     $uploadOk = 1;
     $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
 
     // Check if image file is a actual image or fake image
     $check = getimagesize($_FILES['image_path']['tmp_name']);
     if ($check === false) {
         echo "<script>alert('File is not an image.');</script>";
         $uploadOk = 0;
     }
 
     // Check file size (optional)
     if ($_FILES['image_path']['size'] > 500000) {
         echo "<script>alert('Sorry, your file is too large.');</script>";
         $uploadOk = 0;
     }
 
     // Allow certain file formats
     $allowedExtensions = array("jpg", "jpeg", "png", "gif");
     if (!in_array($imageFileType, $allowedExtensions)) {
         echo "<script>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.');</script>";
         $uploadOk = 0;
     }
 
     if ($uploadOk == 0) {
         echo "<script>alert('Sorry, your file was not uploaded.');</script>";
     } else {
         // If everything is ok, try to upload file
         if (move_uploaded_file($_FILES['image_path']['tmp_name'], $targetFile)) {
             // File uploaded successfully, insert into database
             $imagePath = mysqli_real_escape_string($con, $targetFile);
 
             $sql = "INSERT INTO products (name, price, image_path) VALUES ('$name', $price, '$imagePath')";
             $result = mysqli_query($con, $sql);
 
             if ($result) {
                 echo "<script>alert('Product added successfully!'); window.location.href = '../admin/AddProducts.php';</script>";
                 exit();
             } else {
                 echo "<script>alert('Error in insertion: " . mysqli_error($con) . "');</script>";
             }
         } else {
             echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
         }
     }
 }
?>
<?php
function displayCombinedData($con, $UserID) {
    $query = "SELECT 
                users.UserID, 
                users.FirstName, 
                users.LastName, 
                
                users.Gender, 
                users.DateOfBirth, 
                users.PhoneNumber, 
                users.PhysicalAddress, 
                users.City, 
                users.Province,
                cart.product_id,
                cart.quantity,
                cart.name,
                cart.price,
                cart.image_path
              FROM users
              JOIN cart ON users.UserID = cart.user_id
              WHERE users.UserID = $UserID";
    $result = $con->query($query);

    if (!$result) {
        return "Query failed: " . $con->error;
    }

    if ($result->num_rows == 0) {
        return "No items in the cart for the specified user.";
    }
 
    $totalAmountAllUsers = 0; // Initialize the total amount for all users

    echo "<button onclick='printReceipt()'>Print Receipt</button>";
    
    echo "<div id='printContainer'>"; // Start a container for the content to be printed
    
    while ($row = $result->fetch_assoc()) {
        $totalAmount = 0;
    
        echo "Product ID: {$row['product_id']}<br>
              Product Name: {$row['name']}<br>
              Quantity: {$row['quantity']}<br>
              Price: {$row['price']}<br>
              <!-- Add other details as needed -->";
    
        $itemTotal = $row['quantity'] * $row['price'];
        $totalAmount += $itemTotal;
    
        // Display total for each product
        echo "<strong>Total Amount for this product:</strong> k" . number_format($totalAmount, 2) . "<br><hr>";
    
        // Accumulate totalAmount for each user
        $totalAmountAllUsers += $totalAmount;
    }
    
    // Display total for all products for the current user
    echo "<strong>Total Amount for all products for the current user:</strong> k" . number_format($totalAmountAllUsers, 2) . "<br>";
    
    echo "</div>"; // End of the container
    
    // JavaScript function to trigger the print functionality
    echo "<script>
            function printReceipt() {
                var printContent = document.getElementById('printContainer').innerHTML;
                var originalContent = document.body.innerHTML;
                document.body.innerHTML = printContent;
                window.print();
                document.body.innerHTML = originalContent;
            }
          </script>";
        }
    

?>
<!DOCTYPE html>
<html>
<head>
    <title>Pharmacy Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">

    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="assets/icon.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
.product {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
        }
        .cart {
            border: 1px solid #000;
            padding: 10px;
            margin-top: 20px;
        }
    /* CSS */
    input[type="submit"] {
        background-color: #4CAF50; /* Change this color to your desired button color */
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    input[type="submit"]:hover {
        background-color: #45a049; /* Change this color for button hover state */
    }
    /* CSS */
.products {
    display: flex;
    flex-wrap: wrap; /* Wrap items to the next line if they exceed container width */
    gap: 20px; /* Space between each product */
}

.product {
    flex: 0 0 calc(10% - 20px); 
}
</style>


</head>
<body>
    <?php

    // Check if the pharmacy is logged in
    if (!isset($_SESSION['Pharmacy_id'])) {
        header("Location:../login/pharmacy_login.php");
        exit();
    } 

    // Retrieve pharmacy information from the session
    
 
    
   

     // Retrieve pharmacy information from the database
     $sql = "SELECT  admin_name, PharmacyName,Email, PhysicalAddress, StreetRoad, City, LocationDescription, Province, PhoneNumber FROM PharmacyInfo";
     $result = $con->query($sql);
                    
                        
     if ($result->num_rows > 0) {
         $row = $result->fetch_assoc();
         
         $pharmacy_name = $row['PharmacyName'];
         $email = $row['Email'];
         $pharmacy_address = $row['PhysicalAddress'];
         $pharmacy_contact = $row['PhoneNumber'];
         $pharmacy_street = $row['StreetRoad'];
         $pharmacy_city = $row['City'];
         $pharmacy_province = $row['Province'];
         $pharmacy_locationDescription = $row['LocationDescription'];
        
     }
        
    ?>
    
    <nav>
        <span><img class="logo" src="../assets/img/logo.png" alt="logo"><p>Online Pharmacy Portal</p></span>
        <!-- <input class="search-tab" type="text" name="" placeholder="Find Pharmacy" id=""> -->
        <!-- <a class="btn-primary" href="help.php">Help</a> -->
    </nav>
                   
    <main>
    <section class="left-section">
        <div class="profile">
            <div class="title-bar">
                <h1>PHARMACY PROFILE</h1>
            </div>
            <div class="profile-section">
                <hr>
                <h3>Admin Information</h3>
                <hr>
                <!-- Display the outside image as the profile image -->
                <div clss="dp-wrap">
                    <img src="../assets/img/avatar.png" alt="Pharmacy Profile Image" width="150" class="dp"><br><br>
                </div>
            
            </div>

            <div class="info-section">
                <hr>
                <h3>Pharmacy Information</h3>
                <hr>
                <h2><strong>Pharmacy</strong><br><?php echo $pharmacy_name; ?></h2>
               <h2><strong>Email</strong><br><?php echo $email; ?></h2>
                <h2><strong>Physical Address</strong><br><?php echo $pharmacy_address; ?></h2>
                <h2><strong>City</strong><br><?php echo $pharmacy_city; ?></h2>
                <h2><strong>Province</strong><br><?php echo  $pharmacy_province; ?></h2>
                <h2><strong>Address Description</strong><br><?php echo $pharmacy_locationDescription; ?></h2>
            </div>

            <div class="profile-options">
                <a class="btn-primary" href="../admin/admin.php">notification</a>
                <a class="btn-primary" href="../admin/AddProducts.php">Add Medicine</a>
                <a class="btn-logout" href="../login/logout.php">Logout</a>
            </div>
        </div>
    </section>

    <section class="right-section">
        <div class="title-bar">
            <h1>DASHBOARD</h1>
        </div>
        <hr>
        <div class="pharmacy-tab">
            <button class="tablinks" onclick="openCity(event, 'Inquiries')">Orders</button>
            <button class="tablinks" onclick="openCity(event, 'Order-Requests')">Add Medicine</button>
            <button class="tablinks" onclick="openCity(event, 'History')">View Products</button>
        </div>

        <!-- Tab content -->
        <div id="Inquiries" class="tabcontent">
        <?php
$query = "SELECT DISTINCT UserID, FirstName, LastName, Gender, DateOfBirth, PhoneNumber, PhysicalAddress, City, Province FROM users";
$result = $con->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $user_id = $row['UserID'];
        $FirstName = $row['FirstName'];
        $LastName = $row['LastName'];
        $Gender = $row['Gender'];
        $DateOfBirth = $row['DateOfBirth'];
        $PhoneNumber = $row['PhoneNumber'];
        $PhysicalAddress = $row['PhysicalAddress'];
        $City = $row['City'];
        $Province = $row['Province'];

        echo "<h2>FULL NAME: $FirstName $LastName</h2>";
        echo "<h2>Gender: $Gender</h2>";
        echo "<h2>Date of Birth: $DateOfBirth</h2>";
        echo "<h2>Phone Number: $PhoneNumber</h2>";
        echo "<h2>Physical Address: $PhysicalAddress</h2>";
        echo "<h2>City: $City</h2>";
        echo "<h2>Province: $Province</h2>";
        echo displayCombinedData($con, $user_id);
        echo "<hr>";
    }
} else {
    echo "No users found.";
}
?>


 

      </div>

        <div id="Order-Requests" class="tabcontent">
        <H3>ADD PRODUCTS</H3><br>
        
        <div class="login-padding">
 <form action="pharmacy_dashboard.php" method="post" enctype="multipart/form-data">
 
    <input type="text" id="name"  class="form-control" name="name" placeholder="Enter product name"><br><br>

  
    <input type="text" id="price" class="form-control"  name="price" placeholder="price"><br><br>

    
    <input type="file" id="image_path" name="image_path"><br><br>

    <input type="submit" value="submit">
</form>
 </div>
 
        <?php

            $orderSql = "SELECT * FROM order WHERE OrderID = 1";
            $orderResults = $con->query($orderSql);
      
                if ($orderResults> 0) {
                        while ($row = $orderResults->fetch_assoc()) {
                            echo "<ul class='tab'>";
                            echo "<p>Client: " . $row["UserName"] . "</p>";
                            echo "<p>Subject:" . $row["Prescription"] . "</p>";
                            echo "<button class='btn-primary' id='open-view-details'>View Deatils</button>";
                            echo "<button class='btn-primary' id='open-make-inquiry'>Reply</button>";
                            echo "</ul><br>";
                        }
                  
                }
                else{
                   echo "<hr><p>No Order Requests Made</p>";
                }
        ?>
        </div>

        <div id="History" class="tabcontent">
        <h3>Product</h3>
        <?phP


require_once ('../connection/database_connection.php');

// Fetch products from the database
$sql = "SELECT * FROM products";
$result = $con->query($sql);

if ($result->num_rows > 0) {
    
    echo '<div class="products">';

    while ($row = $result->fetch_assoc()) {
        echo '<div class="product">';
      
        echo '<img src="' . $row['image_path'] . '" alt="' . $row['name'] . ' Image" style="max-width: 100px; max-height: 100px;">'; 
        echo '<h3>' . $row['name'] . '</h3>';
        echo '<p>Price: K' . $row['price'] . '</p>';
        echo '<form method="post" action="../pharmacy/pharmacy_dashboard.php">';
        echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
        echo' <input type="hidden" name="name" placeholder="Product Name">';
        echo' <input type="hidden" name="price" placeholder="Product Price">';
       echo' <input type="hidden" name="image_path" placeholder="image ">';
       

   echo '<input type="submit" value="Add to Cart">';
        echo '</form>';
        echo '</div>';
    }

    echo '</div>';
} else {
    echo "No products found.";
}
$con->close();
?>
        <hr>
        </div>

    </section>
    </main>


    <script>
        function openCity(evt, cityName) {
        // Declare all variables
        var i, tabcontent, tablinks;

        // Get all elements with class="tabcontent" and hide them
        tabcontent = document.getElementsByClassName("tabcontent");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }

        // Get all elements with class="tablinks" and remove the class "active"
        tablinks = document.getElementsByClassName("tablinks");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active", "");
        }

        // Show the current tab, and add an "active" class to the button that opened the tab
        document.getElementById(cityName).style.display = "block";
        evt.currentTarget.className += " active";
        }
    </script>
   
</body>
</html>
