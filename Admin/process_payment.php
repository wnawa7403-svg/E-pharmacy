<?php
session_start();
require_once ('../connection/database_connection.php');
if(isset($_SESSION['username'])){
$id=$_SESSION['admin_id'];
$user=$_SESSION['username'];
}else{
header("location:../login/login.php");
exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<style>
</style>

</head>
<body>

<?php include('../common/inside-header.php')?> 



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
    <!-- Buy Now Button -->
<form action="process_payment.php" method="post">
    <!-- Include required payment information -->
    <input type="hidden" name="product_id" value="123">
    <input type="hidden" name="amount" value="50.00">
    <input type="hidden" name="currency" value="USD">
    <!-- Other details as needed -->
    <button type="submit">Buy Now</button>
</form>

</div>
</body>
</html>
</body>
</html>
