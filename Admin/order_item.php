<?php
require_once "../connection/database_connection.php";
session_start(); 

// Ensure the user is logged in
if (!isset($_SESSION['id'])) {
    die("User ID is not set or invalid");
}

$user_id = $_SESSION['id'];  // User ID from the session

// Fetch the orders and order items for the user
$order_query = "
    SELECT oi.order_id, oi.product_id, oi.quantity, oi.price, p.name, p.description
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id IN (SELECT id FROM orders WHERE id = ?)
";

// Prepare the query
$stmt = $con->prepare($order_query);
if (!$stmt) {
    die("Failed to prepare order query: " . $con->error);
}

// Bind the user ID (to filter by orders placed by the specific user)
$stmt->bind_param('i', $user_id);
$stmt->execute();

// Get the result set
$order_items_result = $stmt->get_result();

// Check if there are any results
if ($order_items_result->num_rows === 0) {
    echo "No orders found for this user.";
} else {
    // Display the order items
    echo "<h1>Order Items for User #$user_id</h1>";
    echo "<table border='1'>";
    echo "<tr><th>Order ID</th><th>Product Name</th><th>Description</th><th>Quantity</th><th>Price</th><th>Total</th></tr>";

    // Loop through the order items and display them
    while ($row = $order_items_result->fetch_assoc()) {
        $order_id = $row['order_id'];
        $product_name = htmlspecialchars($row['name']);
        $description = htmlspecialchars($row['description']);
        $quantity = $row['quantity'];
        $price = $row['price'];
        $total_price = $quantity * $price;

        echo "<tr>
                <td>$order_id</td>
                <td>$product_name</td>
                <td>$description</td>
                <td>$quantity</td>
                <td>$" . number_format($price, 2) . "</td>
                <td>$" . number_format($total_price, 2) . "</td>
              </tr>";
    }

    echo "</table>";
}

// Close the statement
$stmt->close();
?>
