<?php
session_start();
require_once ('./connection/database_connection.php');
if(isset($_SESSION['username'])){

header("location:../login/admin_login.php");
exit();
}
?>
<!DOCTYPE html>
<html>
<head>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
// Assuming the database connection is established and stored in $con
$sql = "SELECT * FROM products";
$result = $con->query($sql);

if ($result && $result->num_rows > 0) {
    echo "<h1>Products</h1>";
    echo '<div class="products" style="display: flex; flex-wrap: wrap;">';

    while ($row = $result->fetch_assoc()) {
        echo '<div class="product" style="border: 1px solid #ddd; padding: 10px; margin: 10px; width: 200px;">';
        
        // Retrieve and validate the image path
        $imagePath = htmlspecialchars($row['image_path']);
        if (!empty($imagePath) && file_exists($imagePath)) {
            echo '<img src="' . $imagePath . '" alt="' . htmlspecialchars($row['name']) . ' Image" style="max-width: 100px; max-height: 100px;">';
        } else {
            echo '<p>Image not available</p>';
        }

        // Display product details
        echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
        echo '<p>Price: K' . htmlspecialchars($row['price']) . '</p>';
        
       
        // Add to Cart form
        echo '<form method="post" action="../admin/Cart.php">';
        echo '<input type="hidden" name="id" value="' . htmlspecialchars($row['id']) . '">';
        echo '<input type="hidden" name="name" value="' . htmlspecialchars($row['name']) . '">';
        echo '<input type="hidden" name="price" value="' . htmlspecialchars($row['price']) . '">';
        echo '<input type="hidden" name="image_path" value="' . $imagePath . '">';
        echo '<input type="submit" value="Add to Cart">';
        echo '</form>';
        
        echo '</div>';
    }

    echo '</div>';
} else {
    echo "<p>No products found.</p>";
}

// Close the database connection
$con->close();
?>



</div>
</body>
</html>
</body>
</html>
<!-- addToCart.php -->
