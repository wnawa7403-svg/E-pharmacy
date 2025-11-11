<?php
require_once "../connection/database_connection.php";
session_start(); 

// Ensure the user is logged in and $id is set
if (!isset($_SESSION['id'])) {
    die("User ID is not set or invalid");
}

$id = $_SESSION['id'];  // User ID from the session

// Check if form is submitted to place the order
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get payment details from the form
    $payment_method = $_POST['payment_method']; // Assume payment method comes from a form
    $total_amount = $_POST['amount']; // Assume total amount comes from a form
    $orderStatus = "in process"; // Default order status

    // Insert the order into the 'orders' table
    $order_query = "INSERT INTO orders (Id, amount, payment_method, orderStatus, orderDate) 
                    VALUES (?, ?, ?, ?, NOW())";  // Insert the order with current date
    $stmt = $con->prepare($order_query);
    
    if (!$stmt) {
        die("Failed to prepare order query: " . $con->error);
    }

    $stmt->bind_param('isss', $id, $total_amount, $payment_method, $orderStatus);
    $stmt->execute();
    $order_id = $stmt->insert_id;  // Get the last inserted order ID
    $stmt->close();

    // Now, get all cart items for the user
    $cart_query = "SELECT product_id, quantity, price FROM cart WHERE id = ?";  // Get cart items for the user
    $stmt = $con->prepare($cart_query);
    
    if (!$stmt) {
        // Handle cart query preparation error
        die("Failed to prepare cart query: " . $con->error);
    }

    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Prepare the values to insert all cart items at once
    $values = [];
    while ($res = $result->fetch_assoc()) {
        $product_id = $res['product_id'];
        $quantity = $res['quantity'];
        $price = $res['price'];

        // Add the values for insertion
        $values[] = "($order_id, $product_id, $quantity, $price)";
    }

    // If we have values to insert
    if (!empty($values)) {
        // Construct the SQL query for the order_items table
        $order_item_query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                             VALUES " . implode(",", $values);

        // Execute the insert query for all items
        if ($con->query($order_item_query)) {
            // Successfully inserted all items
        } else {
            die("Failed to insert order items: " . $con->error);
        }
    }

    // After inserting all cart items into the order_items table, clear the cart for this user
    $delete_cart_query = "DELETE FROM cart WHERE id = ?";
    $delete_stmt = $con->prepare($delete_cart_query);
    
    if (!$delete_stmt) {
        // Handle cart deletion query preparation error
        die("Failed to prepare cart delete query: " . $con->error);
    }
    
    $delete_stmt->bind_param('i', $id);
    $delete_stmt->execute();
    $delete_stmt->close();

    // Redirect to confirmation page or display success message
    $message = "Your order has been placed successfully!";
    echo "<script type='text/javascript'>alert('$message'); window.location.href = 'confirmation.php';</script>";
    exit;
}
?>
