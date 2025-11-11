<?php
session_start();
require_once "../connection/database_connection.php";

if (isset($_SESSION['UserID']) && isset($_POST['productId']) && isset($_POST['action'])) {
    $user_id = $_SESSION['UserID'];
    $productId = $_POST['productId'];
    $action = $_POST['action'];

    // Remove or delete the product from the cart based on the action
    $remove_query = ($action === 'remove') ? "UPDATE cart SET quantity = quantity - 1 WHERE user_id = ? AND product_id = ?" :
                                            "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
    $remove_stmt = $con->prepare($remove_query);

    if ($remove_stmt) {
        $remove_stmt->bind_param('ii', $user_id, $productId);
        if ($remove_stmt->execute()) {
            echo "Product " . ucfirst($action) . "d successfully!";
        } else {
            echo "Error " . $action . "ing product: " . $remove_stmt->error;
        }
    } else {
        echo "Error preparing " . $action . "ment statement: " . $con->error;
    }
} else {
    echo "User ID, Product ID, or Action not found.";
}
?>
