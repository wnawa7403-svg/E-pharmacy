


    
</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <STYle>
        <style>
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
    flex: 0 0 calc(10% - 20px); /* Adjust the width of each product, here set to 25% */
    /* Add additional styling for product container if needed */
    /* (e.g., padding, border, etc.) */
}

</style>


    
</head>
<body>
<?php include('../common/inside-header.php')?> 

<?phP


require_once ('../connection/database_connection.php');

// Fetch products from the database
$sql = "SELECT * FROM products";
$result = $con->query($sql);

if ($result->num_rows > 0) {
    echo "<h1>Products</h1>";
    echo '<div class="products">';

    while ($row = $result->fetch_assoc()) {
        echo '<div class="product">';
      
        echo '<img src="' . $row['image_path'] . '" alt="' . $row['name'] . ' Image" style="max-width: 100px; max-height: 100px;">'; 
        echo '<h3>' . $row['name'] . '</h3>';
        echo '<p>Price: K' . $row['price'] . '</p>';
        echo '<form method="post" action="../admin/addToCart.php">';
        echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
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
<div class="cart">
    <h2>Shopping Cart</h2>
    <?php
    if (!empty($_SESSION['cart'])) {
        $total = 0; // Initialize total price

        echo '<ul>';
        foreach ($_SESSION['cart'] as $item) {
            echo '<li>' . $item['name'] . ' K' . $item['price'] . '</li>';
            $total += $item['price']; // Add item price to total
        }
        echo '</ul>';

        echo '<p><strong>Total: K' . number_format($total, 2) . '</strong></p>'; // Display total
    } else {
        echo 'Your cart is empty.';
    }
    ?>
</div>
</body>
</html>