<?php
// Start the session to track login status
session_start();

// Include the connection file
require_once "../connection/database_connection.php";

// Check if the user is logged in
if (!isset($_SESSION['id'])) {
    // If the user is not logged in, redirect to the login page
    header('Location: login.php');
    exit();
}

// If the user is logged in, proceed with the deletion
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // Ensure that the cart item belongs to the logged-in user
    $id = $_SESSION['id'];  // Assuming user_id is stored in the session

    // Delete the product from the cart for the logged-in user
    $query1 = "DELETE FROM cart WHERE product_id='$product_id' AND id='$id'";
    $run1 = mysqli_query($con, $query1);

    if ($run1) {
        // Successfully deleted, redirect to the cart page
        header('Location: cart.php');
        exit();  // Make sure to exit after header to prevent further execution
    } else {
        // Failed to delete, inform the user and refresh
        echo "Product could not be removed. Redirecting back...";
        header('Refresh: 5; url=cart.php');
        exit();  // Prevent further code execution
    }
}
?>
