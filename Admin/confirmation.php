<?php
session_start();  // Start the session
require_once "../connection/database_connection.php"; // Include database connection

// Redirect if session ID is not set
if (!isset($_SESSION['id'])) {
    header("location: ../login/user_login.php");
    exit();
}
?>

 <?php
require_once "../connection/database_connection.php";

// Ensure the user is logged in and has a valid session

if (!isset($_SESSION['id'])) {
    die("You must be logged in to view your order.");
}

// Get the logged-in user's ID from the session
$user_id = $_SESSION['id'];

// Fetch the user's name from the users table
$user_query = "SELECT FullName, email,address,shippingState FROM users WHERE id = ?";
$user_stmt = $con->prepare($user_query);

if (!$user_stmt) {
    die("Failed to prepare user query: " . $con->error);
}

$user_stmt->bind_param('i', $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();

// Fetch the user data
$user = $user_result->fetch_assoc();

// If no user found, show a message
if (!$user) {
    die("User not found.");
}

// Fetch the most recent order for the logged-in user
$order_query = "SELECT Oid, Id, orderDate, payment_method, orderStatus, amount
                FROM orders
                WHERE Id = ? ORDER BY orderDate DESC LIMIT 1";  // Get the latest order
$stmt = $con->prepare($order_query);

if (!$stmt) {
    die("Failed to prepare order query: " . $con->error);
}

$stmt->bind_param('i', $user_id);
$stmt->execute();
$order_result = $stmt->get_result();

// Fetch order data (there should be only one row for the latest order)
$order = $order_result->fetch_assoc();

// If no order found for the user, show a message
if (!$order) {
    die("No order found for this user.");
}

// Fetch corresponding items from the 'order_items' table
$order_items_query = "SELECT oi.product_id, oi.quantity, oi.price, p.name 
                      FROM order_items oi
                      JOIN products p ON oi.product_id = p.product_id
                      WHERE oi.order_id = ?";
$order_items_stmt = $con->prepare($order_items_query);

if (!$order_items_stmt) {
    die("Failed to prepare order items query: " . $con->error);
}

$order_items_stmt->bind_param('i', $order['Oid']);
$order_items_stmt->execute();
$order_items_result = $order_items_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="style.css">
    <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Body and container styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    color: #333;
    padding: 20px;
}

.confirmation {
    max-width: 900px;
    margin: 0 auto;
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

h1 {
    font-size: 28px;
    margin-bottom: 20px;
    color: #27ae60; /* Green for thank you message */
    text-align: center;
}

p {
    font-size: 16px;
    margin-bottom: 10px;
}

/* Table Styles */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th, table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

table th {
    background-color: #27ae60;
    color: #fff;
    font-weight: bold;
}

table td {
    background-color: #fafafa;
}

table tr:hover {
    background-color: #f1f1f1;
}

/* Styling for Buttons and Links */
a {
    color: #27ae60;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Footer and Contact */
footer {
    margin-top: 20px;
    text-align: center;
    font-size: 14px;
}

footer a {
    color: #27ae60;
}</style>
 
 <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
	    
	    <!-- Customizable CSS -->
	    <link rel="stylesheet" href="../assets/css/main.css">
	    <link rel="stylesheet" href="../assets/css/green.css">
	    <link rel="stylesheet" href="../assets/css/owl.carousel.css">
		<link rel="stylesheet" href="../assets/css/owl.transitions.css">
		<!--<link rel="stylesheet" href="assets/css/owl.theme.css">-->
		<link href="assets/css/lightbox.css" rel="stylesheet">
		<link rel="stylesheet" href="../assets/css/animate.min.css">
		<link rel="stylesheet" href="../assets/css/rateit.css">
		 
 
		
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/main.css">
     <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/icon.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />


</head>
<body>
<?php include('../common/common-header.php'); ?> 
 
             
            
            <div class="clearfix"></div>
        </div><!-- /.header-top-inner -->
    </div><!-- /.container -->
</div><!-- /.header-top -->
<br><br><br><br><br><br>
<div class="confirmation">
    <h1>ONLINE PHARMACY </h1>

    <p><b>Order ID: </b><strong><?php echo $order['Oid']; ?></strong></p>
    <p>User Name: <strong><?php echo htmlspecialchars($user['FullName']); ?></strong></p> <!-- Display user's name here -->
    <p>User Name: <strong><?php echo htmlspecialchars($user['email']); ?></strong></p> <!-- Display user's name here -->
    <p>address: <strong><?php echo htmlspecialchars($user['address']); ?></strong></p> 
    <p>shipping street: <strong><?php echo htmlspecialchars($user['shippingState']); ?></strong></p> 
    <p>Order Date: <strong><?php echo date("F j, Y, g:i a", strtotime($order['orderDate'])); ?></strong></p>
    <p>Status: <strong><?php echo $order['orderStatus']; ?></strong></p>
    <p>Payment Method: <strong><?php echo $order['payment_method']; ?></strong></p>
    <p>Total Amount: <strong>K<?php echo number_format($order['amount'], 2); ?></strong></p>
    
    <h3>Order Items:</h3>
    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($item = $order_items_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>K<?php echo number_format($item['price'], 2); ?></td>
                    <td>K<?php echo number_format($item['quantity'] * $item['price'], 2); ?></td>
                    
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <form method="POST" action="https://checkout.flutterwave.com/v3/hosted/pay">
  <div>
  <p>Total Amount: <strong>K<?php echo number_format($order['amount'], 2); ?></strong></p>
  </div>
  <input type="hidden" name="public_key" value="FLWPUBK_TEST-70f821a5d2f461c7ec702891096df352-X" />
  <input type="hidden" name="customer[email]" value="<?php echo htmlspecialchars($user['email']); ?>" />
  <input type="hidden" name="customer[name]" value="JOHN KAUTA" />
  <input type="hidden" name="tx_ref" value="txref-81123" />
  <input type="hidden" name="amount" value="<?php echo htmlspecialchars($order['amount']); ?>" />
  <input type="hidden" name="currency" value="NGN" />
  <input type="hidden" name="meta[source]" value="docs-html-test" />
  <br>
  <button type="submit" id="start-payment-button">Pay Now</button>
</form>
     
</div>
 
<script>
    function printOrderDetails() {
    var content = document.querySelector('.confirmation').innerHTML;  // Get the content of the confirmation div
    var printWindow = window.open('', '', 'width=800,height=600');  // Open a new window
    printWindow.document.write('<html><head><title>Print Order</title></head><body>');
    printWindow.document.write(content);  // Write the content to the print window
    printWindow.document.write('</body></html>');
    printWindow.document.close();  // Close the document stream
    printWindow.print();  // Open the print dialog
}

    </script>
</body>
</html>

<?php
// Close the database connections
$order_items_stmt->close();
$stmt->close();
$user_stmt->close();
?>

