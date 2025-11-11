<?php
// Check if a session is already started
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // Start the session only if it's not already started

require_once "../connection/database_connection.php"; // Include database connection

if (!isset($_SESSION['id'])) {
    header("location: ../login/user_login.php");
    exit();
}
}
// Check if the product ID and quantity are set in the POST request
if (isset($_POST['product_id']) && isset($_POST['QTY'])) {
    $productId = $_POST['product_id'];
    $quantity = (int)$_POST['QTY']; // Convert to integer for safety

    $sql = "SELECT * FROM products WHERE product_id = ?";

    $stmt = $con->prepare($sql);
    if (!$stmt) {
        die("Error preparing product query: " . $con->error);
    }

    // Bind the product ID and execute the query
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $price = $row['price'];
        $image_path = $row['image_path'];

        // Retrieve user ID from the session
        $user_id = $_SESSION['id'];

        // Insert product details into the cart with the specified quantity
        $insert_query = "INSERT INTO cart (id, product_id, name, price, quantity, image_path) 
                         VALUES (?, ?, ?, ?, ?, ?)";
        $insert_stmt = $con->prepare($insert_query);

        if (!$insert_stmt) {
            die("Error preparing cart insertion query: " . $con->error);
        }

        $insert_stmt->bind_param('iisdss', $user_id, $productId, $name, $price, $quantity, $image_path);

        if ($insert_stmt->execute()) {
            $message = "Product added to cart successfully!";
            echo "<script type='text/javascript'>alert('$message');window.location.href = '../user/user_dashboard.php';</script>";
        } else {
            echo "Error executing cart insertion query: " . $insert_stmt->error;
        }
    } else {
        echo "No product found for the provided ID.";
        echo "<a href='../payment/process_payment.php'>BUY</a>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .product {
            padding: 10px;
            margin-bottom: 10px;
        }
        .cart {
            border: 1px solid #000;
            padding: 10px;
            margin-top: 20px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .products {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .product {
            flex: 0 0 calc(10% - 20px);
        }
    </style>
</head>
<body>

<?php
require_once('../connection/database_connection.php');

$sql = "SELECT * FROM products";
$result = $con->query($sql);

if ($result === false) {
    echo "Error in query: " . mysqli_error($con);
} elseif ($result->num_rows > 0) {
    echo '<div class="products">';

    while ($row = $result->fetch_assoc()) {
        echo '<div class="product">';
        
        // Construct image path
        $imagePath = '/Pharmacy/Admin/uploads/' . $row['image_path'];
        
        // Product display
        echo '<a href="../Admin/item-details.php?product_id=' . htmlspecialchars($row['product_id']) . '">';
        echo '<img src="' . htmlspecialchars($imagePath) . '" alt="' . htmlspecialchars($row['name']) . '" style="max-width: 200px; max-height: 300px;">';
        echo '</a>';
        
        echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
        echo '<p>Price: K' . htmlspecialchars($row['price']) . '</p>';

        // Form to add to cart
        echo '<form method="post" action="../Admin/products.php">';
        echo '<input type="hidden" name="product_id" value="' . htmlspecialchars($row['product_id']) . '">';
        echo '<input type="hidden" name="name" value="' . htmlspecialchars($row['name']) . '">';
        echo '<input type="hidden" name="price" value="' . htmlspecialchars($row['price']) . '">';
        echo '<input type="hidden" name="image_path" value="' . htmlspecialchars($row['image_path']) . '">';
        echo '<h5>QTY</h5>';
        echo '<input type="number" class="form-control" name="QTY" value="1" min="1">';
        echo '<br><br>';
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
</body>
</html>
