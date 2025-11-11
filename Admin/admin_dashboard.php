<?php
 
// Database connection
require_once "../connection/database_connection.php";

// Check if form is submitted for adding a product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $price = floatval($_POST['price']);

    // Handle file upload
    $targetDirectory = "../uploads/"; // Directory to store uploaded images
    $fileName = basename($_FILES['image_path']['name']); // Only the filename
    $targetFile = $targetDirectory . $fileName; // Full path for uploading
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is a valid image
    $check = getimagesize($_FILES['image_path']['tmp_name']);
    if ($check === false) {
        $uploadOk = 0;
        $error_message = 'File is not an image.';
    }

    // Check file size (optional)
    if ($_FILES['image_path']['size'] > 500000) {
        $uploadOk = 0;
        $error_message = 'Sorry, your file is too large.';
    }

    // Allow certain file formats
    $allowedExtensions = array("jpg", "jpeg", "png", "gif");
    if (!in_array($imageFileType, $allowedExtensions)) {
        $uploadOk = 0;
        $error_message = 'Sorry, only JPG, JPEG, PNG & GIF files are allowed.';
    }

    if ($uploadOk === 0) {
        // Output the error message
        echo "<script>alert('$error_message');</script>";
    } else {
        // If everything is ok, try to upload file
        if (move_uploaded_file($_FILES['image_path']['tmp_name'], $targetFile)) {
            // File uploaded successfully, insert only the filename into the database
            $imagePath = mysqli_real_escape_string($con, $fileName);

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


<!DOCTYPE html>
<html lang="en">
<head>
  
     
 
 
  <link rel="stylesheet" href="assets/css/main.css">

 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Tabs</title>
    <style>
       
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color:#f6f9ff;
        }

        
        .pharmacy-tab{
            margin-left:30%;
        }
        form{
            margin-left:10%;
        }
        .pharmacy-tab {
          
           
            
            justify-content: center;
        }

        .tablinks {
            background-color: inherit;
            border: none;
            outline: none;
            padding: 14px 16px;
            text-align: center;
            font-size: 17px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .tablinks:hover {
            background-color: #ddd;
        }

        .tablinks.active {
            background-color: #ccc;
        }

        .tabcontent {
            display: none;
            padding: 20px;
            border: 1px solid #ddd;
            margin-top: 10px;
        }

        .tabcontent.active {
            display: block;
        }
    </style>
</head>
<body>
<?php include('../common/admin-sidebar.php'); ?>
<br><br><br><br><br>
    <div class="pharmacy-tab">
        <button class="tablinks active" onclick="openCity(event, 'Inquiries')">Add Products</button>
        <button class="tablinks" onclick="openCity(event, 'Order-Requests')">Users</button>
        <button class="tablinks" onclick="openCity(event, 'History')">View Products</button>
        <button class="tablinks" onclick="openCity(event, 'Notifications')">Notifications</button>
    </div>

    <div id="Inquiries" class="tabcontent active">
        <h3>Add Products</h3>
        <div class="login-padding">
            <div class="container-fluid text-center body-cont"> 
                <div class="container">
      <form action="AddProducts.php" method="post" enctype="multipart/form-data">
        <h3>ADD PRODUCTS</h3><br>
        <input type="text" id="name" class="form-control" name="name" placeholder="Enter product name" required><br><br>
        <input type="number" id="price" class="form-control" name="price" placeholder="Price" required><br><br>
        <label for="image_path">Image Path:</label>
        <input type="file" id="image_path" name="image_path" accept="image/*" required><br><br>
        <input type="submit" value="Submit">
      </form>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    <div id="Order-Requests" class="tabcontent">
        <h3>Users</h3>
          
        <table  >
        <thead>
          <tr>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Option</th>
          </tr>
        </thead>
        <tbody>
          <?php
            // Assuming you're using $con as your connection variable
              
           require_once "../connection/database_connection.php";
        
            $query = "SELECT * FROM Users ORDER BY id ASC";
            $result = mysqli_query($con, $query);
      
            // Check if the query was successful
            if (!$result) {
                die("Query failed: " . mysqli_error($con));  // Use $con here for consistency
            }
      
            // Fetch and display the data
            while ($res = mysqli_fetch_array($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($res['FullName']) . "</td>";
                echo "<td>" . htmlspecialchars($res['email']) . "</td>";
                echo "<td>" . htmlspecialchars($res['Phone_number']) . "</td>";
                echo "<td><a href=\"delete_function.php?id={$res['id']}\" onClick=\"return confirm('Are you sure you want to delete?')\">Delete</a></td>";
                echo "</tr>";
            }
          ?>
        </tbody>
      </table>
      
    </div>

    <div id="History" class="tabcontent">
        <h3>View Products</h3>
        <h3>Product</h3>
        <table >
        <thead>
          <tr>
            <th>Product Name</th>
           
            <th>price</th>
            <th>Option</th>
          </tr>
        </thead>
        <tbody>
          <?php
            // Assuming you're using $con as your connection variable
              
           require_once "../connection/database_connection.php";
        
            $query = "SELECT * FROM products ORDER BY product_id ASC";
            $result = mysqli_query($con, $query);
      
            // Check if the query was successful
            if (!$result) {
                die("Query failed: " . mysqli_error($con));  // Use $con here for consistency
            }
      
            // Fetch and display the data
            while ($res = mysqli_fetch_array($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($res['name']) . "</td>";
                echo "<td>" . htmlspecialchars($res['price']) . "</td>";
                
                echo "<td><a href=\"delete.php?product_id={$res['product_id']}\" onClick=\"return confirm('Are you sure you want to delete?')\">Delete</a></td>";
                echo "<td><a href=\"update_product.php?product_id={$res['product_id']}\" )\">Update</a></td>";
                echo "</tr>";
            }
          ?>
        </tbody>
      </table>
        </div>

    </div>
        </div>
        <div id="Notifications" class="tabcontent">
 
    <?php include('transaction.php'); ?>


    </div>

    <script>
        function openCity(evt, cityName) {
            // Hide all tabcontent elements
            const tabcontent = document.getElementsByClassName("tabcontent");
            for (let i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
                tabcontent[i].classList.remove("active");
            }

            // Remove active class from all tablinks
            const tablinks = document.getElementsByClassName("tablinks");
            for (let i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }

            // Show the current tab and add active class
            const selectedTab = document.getElementById(cityName);
            if (selectedTab) {
                selectedTab.style.display = "block";
                selectedTab.classList.add("active");
            }

            evt.currentTarget.className += " active";
        }
    </script>
</body>
</html>

 