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

// Handle form submission to update product data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the form data from POST request
    $productId = $_POST['productId'];
    $name = $_POST['name'];
    $price = $_POST['price'];

    // Prepare the SQL query to update the product data
    $update_query = "UPDATE Products SET name = ?, price = ? WHERE id = ?";

    // Prepare the statement
    if ($stmt = $con->prepare($update_query)) {
        // Bind parameters: s = string, d = double, i = integer
        $stmt->bind_param("sdi", $name, $price, $productId);

        // Execute the query
        if ($stmt->execute()) {
            echo "<script>alert('Product updated successfully!'); window.location='product_dashboard.php';</script>";
        } else {
            echo "<script>alert('Failed to update product. Please try again later.');</script>";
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
  
        <div id="Inquiries" class="tabcontent active">
        <h3>Add Products</h3>
        <div class="login-padding">
            <div class="container-fluid text-center body-cont"> 
                <div class="container">
      <form action="AddProducts.php" method="post" enctype="multipart/form-data">
        <h3>ADD PRODUCTS</h3><br>
        <div class="form-group">
        <input type="text" id="name" class="form-control" name="name" placeholder="Enter product name" value="<?php echo htmlspecialchars($fullName); ?>" required><br><br>
</div>
<div class="form-group">
        <input type="number" id="price" class="form-control" name="price" placeholder="Price" value="<?php echo htmlspecialchars($email); ?>" required><br><br>
</div>
        <div class="form-group">
        <label for="image_path">Image Path:</label>
        <
        <input type="file" id="image_path" name="image_path" accept="image/*" required><br><br>
</div>
        <input type="submit" value="Submit">
      </form>
        <div class="text-center">
            <input type="submit" class="btn btn-primary" value="Update Profile">
        </div>
    </form>
</body>
</html>
